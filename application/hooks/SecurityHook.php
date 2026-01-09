<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SecurityHook {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
    }
    
    /**
     * Check JWT token on protected routes
     * Run before controller is loaded
     */
    public function validateToken() {
        // Get current controller and method
        $router = $this->CI->router;
        $controller = strtolower($router->class);
        $method = strtolower($router->method);
        
        // Public routes that don't need authentication
        $public_routes = [
            'auth/index',
            'auth/login',
            'auth/verifyotp',
            'auth/verify-otp',
            'auth/refresh',
            'migrate/latest',
            'migrate/rollback',
            'pages/not_found'
        ];
        
        $current_route = $controller . '/' . $method;
        
        // Allow public routes
        if (in_array($current_route, $public_routes)) {
            return;
        }
        
        // Check session first
        $user_id = $this->CI->session->userdata('user_id');
        
        if ($user_id) {
            // Session exists, load user and verify
            $this->CI->load->model('user_model');
            $user = $this->CI->user_model->getById($user_id);
            
            if (!$user) {
                $this->CI->session->sess_destroy();
                redirect('auth');
            }
            
            // User is valid, allow access
            return;
        }
        
        // No session, check JWT token from header
        $token = $this->getTokenFromHeader();
        
        if (!$token) {
            // No token and no session
            redirect('auth');
        }
        
        // Validate JWT token
        $this->CI->load->library('jwt_lib');
        $payload = $this->CI->jwt_lib->decode($token);
        
        if (!$payload) {
            // Invalid or expired token
            redirect('auth');
        }
        
        // Token is valid, set session data
        $this->CI->load->model('user_model');
        $user = $this->CI->user_model->getById($payload['user_id']);
        
        if (!$user) {
            redirect('auth');
        }
        
        // Set session from token
        $this->CI->session->set_userdata([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'uuid' => $user['uuid'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name']
        ]);
    }
    
    /**
     * Extract token from Authorization header
     */
    private function getTokenFromHeader() {
        $headers = $this->CI->input->request_headers();
        
        if (isset($headers['Authorization'])) {
            $auth_header = $headers['Authorization'];
            
            if (strpos($auth_header, 'Bearer ') === 0) {
                return substr($auth_header, 7);
            }
        }
        
        return NULL;
    }
}
?>