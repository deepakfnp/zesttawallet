<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('require_token')) {
    /**
     * Middleware to check JWT token in request
     */
    function require_token() {
        $CI = &get_instance();
        $CI->load->library('security_lib');
        
        $token_check = $CI->security_lib->verifyToken();
        
        if (!$token_check['valid']) {
            $CI->output->set_status_header(401);
            echo json_encode([
                'success' => FALSE,
                'error' => $token_check['error']
            ]);
            exit;
        }
        
        return $token_check;
    }
}

if (!function_exists('require_role')) {
    /**
     * Middleware to check user role
     */
    function require_role($required_roles = []) {
        $token_data = require_token();
        
        $CI = &get_instance();
        $CI->load->library('security_lib');
        
        if (!$CI->security_lib->checkPermission($token_data['role'], $required_roles)) {
            $CI->output->set_status_header(403);
            echo json_encode([
                'success' => FALSE,
                'error' => 'Insufficient permissions'
            ]);
            exit;
        }
        
        return $token_data;
    }
}
?>