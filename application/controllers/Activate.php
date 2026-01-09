<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activate extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
    }
    
    /**
     * Account activation page
     * GET /activate/{user_id}/{token}
     */
    public function index($user_id = NULL, $token = NULL) {
        if (!$user_id || !$token) {
            show_error('Invalid activation link', 400);
        }
        
        // Get user
        $user = $this->user_model->getById($user_id);
        
        if (!$user) {
            show_error('User not found', 404);
        }
        
        // Verify token (token = md5(uuid))
        $expected_token = md5($user['uuid']);
        
        if ($token !== $expected_token) {
            show_error('Invalid activation token', 400);
        }
        
        // Check if already active
        if ($user['status'] === 'active') {
            $this->session->set_flashdata('info', 'Account already activated. Please login.');
            redirect('auth');
            return;
        }
        
        $data = [
            'user' => $user,
            'token' => $token
        ];
        
        $this->load->view('auth/activate', $data);
    }
    
    /**
     * Process password setup and activation
     * POST /activate/confirm
     */
    public function confirm() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('auth');
        }
        
        $user_id = $this->input->post('user_id', TRUE);
        $token = $this->input->post('token', TRUE);
        $password = $this->input->post('password', TRUE);
        $password_confirm = $this->input->post('password_confirm', TRUE);
        
        if (!$user_id || !$token) {
            show_error('Invalid activation link', 400);
        }
        
        // Get user
        $user = $this->user_model->getById($user_id);
        
        if (!$user) {
            show_error('User not found', 404);
        }
        
        // Verify token
        $expected_token = md5($user['uuid']);
        if ($token !== $expected_token) {
            show_error('Invalid activation token', 400);
        }
        
        // Validate password
        if (empty($password) || empty($password_confirm)) {
            $this->session->set_flashdata('error', 'Password is required');
            redirect('activate/' . $user_id . '/' . $token);
            return;
        }
        
        if ($password !== $password_confirm) {
            $this->session->set_flashdata('error', 'Passwords do not match');
            redirect('activate/' . $user_id . '/' . $token);
            return;
        }
        
        if (strlen($password) < 8) {
            $this->session->set_flashdata('error', 'Password must be at least 8 characters');
            redirect('activate/' . $user_id . '/' . $token);
            return;
        }
        
        // Hash password
        $password_hash = password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 1
        ]);
        
        // Update user - set password and status to active
        $update_data = [
            'password_hash' => $password_hash,
            'status' => 'active',
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->db->where('id', $user_id)->update('users', $update_data)) {
            $this->session->set_flashdata('success', 'Account activated successfully! You can now login.');
            redirect('auth');
        } else {
            show_error('Failed to activate account', 500);
        }
    }
}
?>