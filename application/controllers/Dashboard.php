<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    protected $user = NULL;
    protected $data = array();
    
    public function __construct() {
        parent::__construct();
        $this->load->library('security_lib');
        $this->load->model('user_model');
        
        // Check authentication
        $this->checkAuth();
    }
    
    /**
     * Check if user is authenticated
     */
    protected function checkAuth() {
        // Check session
        $user_id = $this->session->userdata('user_id');
        
        if (!$user_id) {
            // Try JWT token from header
            $token_check = $this->security_lib->verifyToken();
            
            if (!$token_check['valid']) {
                redirect('auth');
            }
            
            $this->user = $this->user_model->getById($token_check['user_id']);
        } else {
            $this->user = $this->user_model->getById($user_id);
        }
        
        if (!$this->user) {
            redirect('auth/logout');
        }
        
        // Set user data in view
        $this->data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name']
        ];
    }
    
    /**
     * Check user role - restrict access
     */
    protected function requireRole($roles = []) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        if (!in_array($this->user['role'], $roles)) {
            show_error('You do not have permission to access this page', 403);
        }
    }
    
    /**
     * Load role-specific layout with header, sidebar, content, footer
     */
    protected function load_dashboard_view($view, $data = []) {
        // Merge user data
        $data = array_merge($this->data, $data);
        
        // Load header
        $this->load->view('layout/header', $data);
        
        // Load sidebar
        $this->load->view('layout/sidebar', $data);
        
        // Load main content view
        $this->load->view($view, $data);
        
        // Load footer
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Main dashboard - routes to role-specific dashboard
     */
    public function index() {
        switch ($this->user['role']) {
            case ROLE_ZESTTA_ADMIN:
                redirect('dashboard_admin');
                break;
            case ROLE_COMPANY_ADMIN:
                redirect('dashboard_company');
                break;
            case ROLE_SUBADMIN:
                redirect('dashboard_subadmin');
                break;
            case ROLE_EMPLOYEE:
                redirect('dashboard_employee');
                break;
            default:
                show_error('Unknown user role', 403);
        }
    }
}
?>