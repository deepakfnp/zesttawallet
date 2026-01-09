<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_lib {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('user_model');
        $this->CI->load->model('wallet_model');
        $this->CI->load->library('jwt_lib');
        $this->CI->load->library('security_lib');
    }
    
    /**
     * Hash Password using Argon2id
     */
    public function hashPassword($password) {
        return password_hash(
            $password,
            PASSWORD_ARGON2ID,
            [
                'memory_cost' => ARGON2_MEMORY_COST,
                'time_cost' => ARGON2_TIME_COST,
                'threads' => ARGON2_PARALLELISM
            ]
        );
    }
    
    /**
     * Verify Password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Register New User (for Zestta Admin use)
     */
    public function register($data) {
        $validation_errors = $this->validateRegistration($data);
        
        if (!empty($validation_errors)) {
            return [
                'success' => FALSE,
                'errors' => $validation_errors
            ];
        }
        
        // Check if email already exists
        if ($this->CI->user_model->getByEmail($data['email'])) {
            return [
                'success' => FALSE,
                'error' => 'Email already registered'
            ];
        }
        
        // Create user
        $user_data = [
            'uuid' => $this->generateUUID(),
            'email' => $data['email'],
            'phone' => $data['phone'] ?? NULL,
            'password_hash' => $this->hashPassword($data['password']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'role' => $data['role'],
            'company_id' => $data['company_id'] ?? NULL,
            'created_by' => $data['created_by'] ?? NULL,
            'status' => STATUS_PENDING
        ];
        
        $user_id = $this->CI->user_model->create($user_data);
        
        if (!$user_id) {
            return [
                'success' => FALSE,
                'error' => 'Failed to create user'
            ];
        }
        
        // Create wallet for non-employees
        if ($data['role'] !== ROLE_EMPLOYEE) {
            $this->CI->wallet_model->create([
                'uuid' => $this->generateUUID(),
                'user_id' => $user_id,
                'balance' => 0
            ]);
        }
        
        return [
            'success' => TRUE,
            'user_id' => $user_id,
            'message' => 'User registered successfully'
        ];
    }
    
    /**
     * Login with Email & Password
     */
    public function login($email, $password, $ip_address = '', $device_info = '') {
        // Check rate limiting
        $rate_limit = $this->CI->security_lib->checkLoginAttempts($email, $ip_address);
        
        if ($rate_limit['blocked']) {
            return [
                'success' => FALSE,
                'error' => 'Too many login attempts. Try again after ' . $rate_limit['unlock_in'] . ' seconds'
            ];
        }
        
        // Get user
        $user = $this->CI->user_model->getByEmail($email);
        
        if (!$user || !$this->verifyPassword($password, $user['password_hash'])) {
            $this->CI->security_lib->recordLoginAttempt($email, $ip_address, FALSE);
            return [
                'success' => FALSE,
                'error' => 'Invalid email or password'
            ];
        }
        
        // Check if user is active
        if ($user['status'] === STATUS_PENDING) {
            return [
                'success' => FALSE,
                'error' => 'Account not activated yet'
            ];
        }
        
        if ($user['is_frozen']) {
            return [
                'success' => FALSE,
                'error' => 'Account is frozen'
            ];
        }
        
        // Clear failed attempts
        $this->CI->security_lib->clearLoginAttempts($email, $ip_address);
        
        // Generate OTP
        $otp = $this->generateOTP();
        $this->CI->user_model->createOTP($user['id'], $otp);
        
        // Send OTP via email
        $this->CI->email_lib->sendOTP($user['email'], $otp);
        
        return [
            'success' => TRUE,
            'message' => 'OTP sent to your email',
            'user_id' => $user['id'],
            'requires_otp' => TRUE
        ];
    }
    
    /**
     * Verify OTP
     */
    public function verifyOTP($user_id, $otp_code, $ip_address = '', $device_info = '') {
        $otp_record = $this->CI->user_model->getOTP($user_id, $otp_code);
        
        if (!$otp_record) {
            return [
                'success' => FALSE,
                'error' => 'Invalid OTP'
            ];
        }
        
        // Check if OTP expired
        if (strtotime($otp_record['expires_at']) < time()) {
            $this->CI->user_model->markOTPAsUsed($otp_record['id']);
            return [
                'success' => FALSE,
                'error' => 'OTP expired'
            ];
        }
        
        if ($otp_record['attempts'] >= OTP_MAX_ATTEMPTS) {
            $this->CI->user_model->markOTPAsUsed($otp_record['id']);
            return [
                'success' => FALSE,
                'error' => 'Maximum OTP attempts exceeded'
            ];
        }
        
        // Mark OTP as used
        $this->CI->user_model->markOTPAsUsed($otp_record['id']);
        
        // Get user
        $user = $this->CI->user_model->getById($user_id);
        
        // Update last login
        $this->CI->user_model->updateLastLogin($user_id);
        
        // Log audit
        $this->CI->audit_log_model->log($user_id, 'LOGIN_SUCCESS', 'User logged in', $ip_address, $device_info);
        
        // Generate JWT tokens
        $tokens = $this->generateTokens($user);
        
        return [
            'success' => TRUE,
            'message' => 'Login successful',
            'tokens' => $tokens,
            'user' => [
                'id' => $user['id'],
                'uuid' => $user['uuid'],
                'email' => $user['email'],
                'role' => $user['role'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name']
            ]
        ];
    }
    
    /**
     * Generate JWT Tokens (Access + Refresh)
     */
    public function generateTokens($user) {
        $access_payload = [
            'user_id' => $user['id'],
            'uuid' => $user['uuid'],
            'email' => $user['email'],
            'role' => $user['role'],
            'type' => 'access'
        ];
        
        $refresh_payload = [
            'user_id' => $user['id'],
            'uuid' => $user['uuid'],
            'type' => 'refresh'
        ];
        
        return [
            'access_token' => $this->CI->jwt_lib->encode($access_payload, JWT_EXPIRY),
            'refresh_token' => $this->CI->jwt_lib->encode($refresh_payload, JWT_REFRESH_EXPIRY),
            'expires_in' => JWT_EXPIRY
        ];
    }
    
    /**
     * Refresh Access Token
     */
    public function refreshToken($refresh_token) {
        $payload = $this->CI->jwt_lib->decode($refresh_token);
        
        if (!$payload || $payload['type'] !== 'refresh') {
            return [
                'success' => FALSE,
                'error' => 'Invalid refresh token'
            ];
        }
        
        $user = $this->CI->user_model->getById($payload['user_id']);
        
        if (!$user) {
            return [
                'success' => FALSE,
                'error' => 'User not found'
            ];
        }
        
        $tokens = $this->generateTokens($user);
        
        return [
            'success' => TRUE,
            'tokens' => $tokens
        ];
    }
    
    /**
     * Helper: Generate UUID
     */
    private function generateUUID() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
    
    /**
     * Helper: Generate OTP
     */
    private function generateOTP() {
        return str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Validate Registration Data
     */
    private function validateRegistration($data) {
        $errors = [];
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Valid email required';
        }
        
        if (empty($data['password']) || strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }
        
        if (empty($data['first_name'])) {
            $errors['first_name'] = 'First name required';
        }
        
        if (empty($data['last_name'])) {
            $errors['last_name'] = 'Last name required';
        }
        
        return $errors;
    }
}
?>