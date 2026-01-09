<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('check_api_auth')) {
    /**
     * Check API authentication (for API endpoints)
     */
    function check_api_auth($required_role = NULL) {
        $CI = &get_instance();
        $CI->load->library('jwt_lib');
        
        // Get token from header
        $headers = $CI->input->request_headers();
        $token = NULL;
        
        if (isset($headers['Authorization'])) {
            if (strpos($headers['Authorization'], 'Bearer ') === 0) {
                $token = substr($headers['Authorization'], 7);
            }
        }
        
        if (!$token) {
            $CI->output->set_status_header(401);
            $CI->output->set_content_type('application/json');
            echo json_encode([
                'success' => FALSE,
                'error' => 'Authorization header missing'
            ]);
            exit;
        }
        
        // Validate token
        $payload = $CI->jwt_lib->decode($token);
        
        if (!$payload) {
            $CI->output->set_status_header(401);
            $CI->output->set_content_type('application/json');
            echo json_encode([
                'success' => FALSE,
                'error' => 'Invalid or expired token'
            ]);
            exit;
        }
        
        // Check role if specified
        if ($required_role && $payload['role'] !== $required_role) {
            $CI->output->set_status_header(403);
            $CI->output->set_content_type('application/json');
            echo json_encode([
                'success' => FALSE,
                'error' => 'Insufficient permissions'
            ]);
            exit;
        }
        
        return $payload;
    }
}

?>