<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_admin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Load libraries and models
        $this->load->library('security_lib');
        $this->load->library('email_lib');
        $this->load->model('user_model');
        $this->load->model('wallet_model');
        $this->load->model('transaction_model');
        $this->load->model('company_model');
        $this->load->model('audit_log_model');
    }
    
    /**
     * Check authentication
     */
    private function checkAuth() {
        $user_id = $this->session->userdata('user_id');
        
        if (!$user_id) {
            redirect('auth');
        }
        
        $user = $this->user_model->getById($user_id);
        
        if (!$user) {
            redirect('auth/logout');
        }
        
        // Check if user is admin
        if ($user['role'] !== ROLE_ZESTTA_ADMIN) {
            show_error('You do not have permission to access this page', 403);
        }
        
        return $user;
    }
    
    /**
     * Admin Dashboard Main Page
     * GET /dashboard_admin
     */
    public function index() {
        // Check auth and get user
        $user = $this->checkAuth();
        
        // Get statistics
        $total_companies = $this->db->count_all('companies');
        
        $this->db->reset_query();
        $total_users_query = $this->db->get('users');
        $total_users = $total_users_query->num_rows();
        
        $this->db->reset_query();
        $company_admins_query = $this->db->where('role', ROLE_COMPANY_ADMIN)->get('users');
        $total_company_admins = $company_admins_query->num_rows();
        
        $this->db->reset_query();
        $employees_query = $this->db->where('role', ROLE_EMPLOYEE)->get('users');
        $total_employees = $employees_query->num_rows();
        
        // Get admin wallet
        $admin_wallet = $this->wallet_model->getByUserId($user['id']);
        
        // Get recent transactions
        $this->db->reset_query();
        $recent_transactions = $this->db->order_by('created_at', 'DESC')
                                        ->limit(10)
                                        ->get('wallet_transactions')
                                        ->result_array();
        
        // Prepare data
        $data = [
            'user' => $user,
            'user_role' => $user['role'],
            'user_name' => $user['first_name'] . ' ' . $user['last_name'],
            'page_title' => 'Admin Dashboard',
            'page_subtitle' => 'Welcome to Zestta Admin Panel',
            'total_companies' => $total_companies,
            'total_users' => $total_users,
            'total_company_admins' => $total_company_admins,
            'total_employees' => $total_employees,
            'admin_wallet' => $admin_wallet,
            'recent_transactions' => $recent_transactions
        ];
        
        // Load views
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('dashboard/admin', $data);
        $this->load->view('layout/footer', $data);
    }
}
?>