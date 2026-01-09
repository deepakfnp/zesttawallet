<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Security_lib {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
    }
    
    /**
     * Check Login Attempts - Rate Limiting
     */
    public function checkLoginAttempts($email, $ip_address) {
        $this->CI->db->where('email', $email);
        $this->CI->db->where('ip_address', $ip_address);
        $attempt = $this->CI->db->get('login_attempts')->row_array();
        
        if (!$attempt) {
            return ['blocked' => FALSE];
        }
        
        // Check if locked
        if ($attempt['locked_until'] && strtotime($attempt['locked_until']) > time()) {
            $unlock_in = strtotime($attempt['locked_until']) - time();
            return [
                'blocked' => TRUE,
                'unlock_in' => $unlock_in
            ];
        }
        
        return ['blocked' => FALSE];
    }
    
    /**
     * Record Failed Login Attempt
     */
    public function recordLoginAttempt($email, $ip_address, $success = FALSE) {
        if ($success) {
            $this->clearLoginAttempts($email, $ip_address);
            return;
        }
        
        $this->CI->db->where('email', $email);
        $this->CI->db->where('ip_address', $ip_address);
        $existing = $this->CI->db->get('login_attempts')->row_array();
        
        if ($existing) {
            $new_attempts = $existing['attempts'] + 1;
            $locked_until = NULL;
            
            if ($new_attempts >= LOGIN_MAX_ATTEMPTS) {
                $locked_until = date('Y-m-d H:i:s', time() + LOGIN_LOCK_DURATION);
            }
            
            $this->CI->db->where('id', $existing['id']);
            $this->CI->db->update('login_attempts', [
                'attempts' => $new_attempts,
                'locked_until' => $locked_until,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            $this->CI->db->insert('login_attempts', [
                'email' => $email,
                'ip_address' => $ip_address,
                'attempts' => 1,
                'locked_until' => NULL,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    /**
     * Clear Login Attempts
     */
    public function clearLoginAttempts($email, $ip_address) {
        $this->CI->db->where('email', $email);
        $this->CI->db->where('ip_address', $ip_address);
        $this->CI->db->delete('login_attempts');
    }
    
    /**
     * Get Client IP Address
     */
    public function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        // Validate IP
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
        return '0.0.0.0';
    }
    
    /**
     * Get Device Info
     */
    public function getDeviceInfo() {
        return substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 255);
    }
    
    /**
     * Check if IP is Blocked (Fraud detection)
     */
    public function isIPBlocked($ip_address) {
        // You can implement IP blocking logic here
        // For now, returning FALSE
        return FALSE;
    }
    
    /**
     * Block IP Address
     */
    public function blockIP($ip_address, $reason = '') {
        // Implement IP blocking in a separate table if needed
        $this->CI->audit_log_model->log(
            NULL,
            'IP_BLOCKED',
            'IP blocked: ' . $reason,
            $ip_address,
            NULL
        );
    }
    
    /**
     * Verify JWT Token from Request Header
     */
    public function verifyToken() {
        $auth_header = $this->CI->input->request_headers('Authorization', TRUE);
        
        if (!$auth_header) {
            return [
                'valid' => FALSE,
                'error' => 'Authorization header missing'
            ];
        }
        
        if (strpos($auth_header, 'Bearer ') !== 0) {
            return [
                'valid' => FALSE,
                'error' => 'Invalid authorization header format'
            ];
        }
        
        $token = substr($auth_header, 7);
        
        $this->CI->load->library('jwt_lib');
        $payload = $this->CI->jwt_lib->decode($token);
        
        if (!$payload) {
            return [
                'valid' => FALSE,
                'error' => 'Invalid or expired token'
            ];
        }
        
        return [
            'valid' => TRUE,
            'user_id' => $payload['user_id'],
            'role' => $payload['role'],
            'email' => $payload['email'],
            'payload' => $payload
        ];
    }
    
    /**
     * Check User Permission
     */
    public function checkPermission($user_role, $required_roles = []) {
        if (empty($required_roles)) {
            return TRUE;
        }
        
        if (!is_array($required_roles)) {
            $required_roles = [$required_roles];
        }
        
        return in_array($user_role, $required_roles);
    }
    
    /**
     * Check if user owns a wallet
     */
    public function userOwnsWallet($user_id, $wallet_id) {
        $this->CI->db->where('id', $wallet_id);
        $this->CI->db->where('user_id', $user_id);
        return $this->CI->db->get('wallets')->num_rows() > 0;
    }
    
    /**
     * Check if user can manage another user (hierarchy check)
     */
    public function canManageUser($manager_id, $target_user_id) {
        $this->CI->load->model('user_model');
        
        $manager = $this->CI->user_model->getById($manager_id);
        $target = $this->CI->user_model->getById($target_user_id);
        
        if (!$manager || !$target) {
            return FALSE;
        }
        
        // Zestta Admin can manage everyone
        if ($manager['role'] === ROLE_ZESTTA_ADMIN) {
            return TRUE;
        }
        
        // Company Admin can manage Subadmins & Employees in same company
        if ($manager['role'] === ROLE_COMPANY_ADMIN) {
            return $manager['company_id'] === $target['company_id'] &&
                   in_array($target['role'], [ROLE_SUBADMIN, ROLE_EMPLOYEE]);
        }
        
        // Subadmin can manage Employees they created
        if ($manager['role'] === ROLE_SUBADMIN) {
            return $target['created_by'] === $manager_id && 
                   $target['role'] === ROLE_EMPLOYEE;
        }
        
        return FALSE;
    }
    
    /**
     * Sanitize and Validate Input
     */
    public function validateInput($data, $rules) {
        $this->CI->load->library('form_validation');
        $this->CI->form_validation->set_data($data);
        $this->CI->form_validation->set_rules($rules);
        
        if ($this->CI->form_validation->run() === FALSE) {
            return [
                'valid' => FALSE,
                'errors' => $this->CI->form_validation->error_array()
            ];
        }
        
        return ['valid' => TRUE];
    }
    
    /**
     * Generate CSRF Token (for forms)
     */
    public function generateCSRFToken() {
        return bin2hex(random_bytes(32));
    }
    
    /**
     * Verify CSRF Token
     */
    public function verifyCSRFToken($token) {
        return hash_equals($this->CI->session->userdata('csrf_token'), $token);
    }
}
?>