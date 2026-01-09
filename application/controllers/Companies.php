<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Companies extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('company_model');
        $this->load->model('user_model');
        $this->load->library('security_lib');
        $this->checkAuth();
    }
    
    private function checkAuth() {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        
        $user = $this->user_model->getById($user_id);
        if (!$user) {
            redirect('auth/logout');
        }
        
        if ($user['role'] !== ROLE_ZESTTA_ADMIN) {
            show_error('You do not have permission', 403);
        }
        
        $this->user = $user;
    }
    
    /**
     * List all companies
     */
    public function index() {
        $page = (int)($this->input->get('page') ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        // Get companies
        $companies = $this->db->order_by('created_at', 'DESC')
                              ->limit($limit, $offset)
                              ->get('companies')
                              ->result_array();
        
        // Get admin for each company and count users
        foreach ($companies as &$company) {
            $admin = $this->user_model->getById($company['created_by']);
            $company['admin_name'] = $admin ? $admin['first_name'] . ' ' . $admin['last_name'] : 'N/A';
            
            // Count users in company
            $company['user_count'] = $this->db->where('company_id', $company['id'])
                                              ->count_all_results('users');
        }
        
        $total_companies = $this->db->count_all('companies');
        $total_pages = ceil($total_companies / $limit);
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Companies',
            'page_subtitle' => 'Manage all registered companies',
            'companies' => $companies,
            'total_companies' => $total_companies,
            'current_page' => $page,
            'total_pages' => $total_pages
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('companies/index', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * View single company details
     */
    public function view($company_id = NULL) {
        if (!$company_id) {
            redirect('companies');
        }
        
        $company = $this->db->where('id', $company_id)
                            ->get('companies')
                            ->row_array();
        
        if (!$company) {
            show_error('Company not found', 404);
        }
        
        // Get company admin
        $company_admin = $this->user_model->getById($company['created_by']);
        
        // Get company admins
        $company_admins = $this->db->where('company_id', $company_id)
                                   ->where('role', ROLE_COMPANY_ADMIN)
                                   ->get('users')
                                   ->result_array();
        
        // Get subadmins
        $subadmins = $this->db->reset_query()
                              ->where('company_id', $company_id)
                              ->where('role', ROLE_SUBADMIN)
                              ->get('users')
                              ->result_array();
        
        // Get employees
        $employees = $this->db->reset_query()
                              ->where('company_id', $company_id)
                              ->where('role', ROLE_EMPLOYEE)
                              ->get('users')
                              ->result_array();
        
        $total_users = count($company_admins) + count($subadmins) + count($employees);
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Company Details: ' . $company['name'],
            'page_subtitle' => 'View and manage company information',
            'company' => $company,
            'company_admin' => $company_admin,
            'company_admins' => $company_admins,
            'subadmins' => $subadmins,
            'employees' => $employees,
            'total_users' => $total_users
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('companies/view', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Create company form
     */
    public function create() {
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Create Company',
            'page_subtitle' => 'Register a new company'
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('companies/create', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Store company in database
     */
    public function store() {
       
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('companies/create');
        }
        
        // Validate input
        $name = $this->input->post('name', TRUE);
        $email = $this->input->post('email', TRUE);
        $phone = $this->input->post('phone', TRUE);
        $address = $this->input->post('address', TRUE);
        
        if (empty($name) || empty($email) || empty($phone) || empty($address)) {
            $this->session->set_flashdata('error', 'All required fields must be filled');
            redirect('companies/create');
            return;
        }
        
        // Check if company name already exists
        $existing = $this->db->where('name', $name)->get('companies')->row_array();
        if ($existing) {
            $this->session->set_flashdata('error', 'Company name already exists');
            redirect('companies/create');
            return;
        }
        
        // Prepare data
        $company_data = [
            'uuid' => $this->generateUUID(),
            'name' => $name,
            'registration_number' => $this->input->post('registration_number', TRUE),
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $this->input->post('city', TRUE),
            'state' => $this->input->post('state', TRUE),
            'country' => $this->input->post('country', TRUE),
            'zip_code' => $this->input->post('zip_code', TRUE),
            'status' => 'active',
            'created_by' => $this->user['id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Insert company
        if ($this->db->insert('companies', $company_data)) {
            $company_id = $this->db->insert_id();
            $this->session->set_flashdata('success', 'Company created successfully');
            redirect('companies/view/' . $company_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to create company');
            redirect('companies/create');
        }
    }
    
    /**
     * Edit company form
     */
    public function edit($company_id = NULL) {
        if (!$company_id) {
            redirect('companies');
        }
        
        $company = $this->db->where('id', $company_id)
                            ->get('companies')
                            ->row_array();
        
        if (!$company) {
            show_error('Company not found', 404);
        }
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Edit Company: ' . $company['name'],
            'page_subtitle' => 'Update company information',
            'company' => $company
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('companies/edit', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Update company
     */
    public function update($company_id = NULL) {
        if (!$company_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('companies');
        }
        
        $company = $this->db->where('id', $company_id)
                            ->get('companies')
                            ->row_array();
        
        if (!$company) {
            show_error('Company not found', 404);
        }
        
        // Prepare update data
        $update_data = [
            'email' => $this->input->post('email', TRUE),
            'phone' => $this->input->post('phone', TRUE),
            'address' => $this->input->post('address', TRUE),
            'city' => $this->input->post('city', TRUE),
            'state' => $this->input->post('state', TRUE),
            'country' => $this->input->post('country', TRUE),
            'zip_code' => $this->input->post('zip_code', TRUE),
            'status' => $this->input->post('status', TRUE),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Update company
        if ($this->db->where('id', $company_id)->update('companies', $update_data)) {
            $this->session->set_flashdata('success', 'Company updated successfully');
            redirect('companies/view/' . $company_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to update company');
            redirect('companies/edit/' . $company_id);
        }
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
}
?>



