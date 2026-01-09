<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('auth_lib');
        $this->load->library('security_lib');
        $this->load->library('email_lib');
        $this->load->library('jwt_lib');
        $this->load->model('user_model');
        $this->load->model('audit_log_model');
    }
    
    /**
     * Show Login Page
     */
    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard_admin');
        }
        
        $this->load->view('auth/login');
    }
    
    /**
     * Login API Endpoint
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->output->set_status_header(405);
            $this->output->set_content_type('application/json');
            echo json_encode(['success' => FALSE, 'error' => 'Method not allowed']);
            return;
        }
        
        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);
        
        if (!$email || !$password) {
            $this->output->set_status_header(400);
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => FALSE,
                'error' => 'Email and password required'
            ]);
            return;
        }
        
        $ip_address = $this->security_lib->getClientIP();
        $device_info = $this->security_lib->getDeviceInfo();
        
        $result = $this->auth_lib->login($email, $password, $ip_address, $device_info);
        
        $status = $result['success'] ? 200 : 401;
        $this->output->set_status_header($status);
        $this->output->set_content_type('application/json');
        echo json_encode($result);
    }
    
    /**
     * Verify OTP
     */
    public function verifyOTP() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->output->set_status_header(405);
            $this->output->set_content_type('application/json');
            echo json_encode(['success' => FALSE, 'error' => 'Method not allowed']);
            return;
        }
        
        $user_id = $this->input->post('user_id', TRUE);
        $otp_code = $this->input->post('otp', TRUE);
        
        if (!$user_id || !$otp_code) {
            $this->output->set_status_header(400);
            $this->output->set_content_type('application/json');
            echo json_encode([
                'success' => FALSE,
                'error' => 'User ID and OTP required'
            ]);
            return;
        }
        
        $ip_address = $this->security_lib->getClientIP();
        $device_info = $this->security_lib->getDeviceInfo();
        
        $result = $this->auth_lib->verifyOTP($user_id, $otp_code, $ip_address, $device_info);
        
        if ($result['success']) {
            // Store in session
            $this->session->set_userdata([
                'user_id' => $result['user']['id'],
                'email' => $result['user']['email'],
                'role' => $result['user']['role'],
                'uuid' => $result['user']['uuid'],
                'first_name' => $result['user']['first_name'],
                'last_name' => $result['user']['last_name']
            ]);
            
            $status = 200;
        } else {
            $status = 401;
        }
        
        $this->output->set_status_header($status);
        $this->output->set_content_type('application/json');
        echo json_encode($result);
    }
    
    /**
     * Refresh Token
     */
    public function refresh() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->output->set_status_header(405);
            $this->output->set_content_type('application/json');
            echo json_encode(['success' => FALSE, 'error' => 'Method not allowed']);
            return;
        }
        
        $refresh_token = $this->input->post('refresh_token', TRUE);
        
        if (!$refresh_token) {
            $this->output->set_status_header(400);
            $this->output->set_content_type('application/json');
            echo json_encode(['success' => FALSE, 'error' => 'Refresh token required']);
            return;
        }
        
        $result = $this->auth_lib->refreshToken($refresh_token);
        
        $status = $result['success'] ? 200 : 401;
        $this->output->set_status_header($status);
        $this->output->set_content_type('application/json');
        echo json_encode($result);
    }
    
    /**
     * Logout
     */
    public function logout() {
        $user_id = $this->session->userdata('user_id');
        
        if ($user_id) {
            $this->audit_log_model->log(
                $user_id,
                'LOGOUT',
                'User logged out',
                $this->security_lib->getClientIP(),
                $this->security_lib->getDeviceInfo()
            );
        }
        
        $this->session->sess_destroy();
        redirect('auth');
    }
}
?>