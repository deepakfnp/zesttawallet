<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('company_model');
        $this->load->model('employee_detail_model');
        $this->load->model('wallet_model');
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
     * List all users with filtering
     */
    public function index() {
        $page = (int)($this->input->get('page') ?? 1);
        $role = $this->input->get('role', TRUE);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        // Get users
        $query = $this->db->order_by('created_at', 'DESC');
        
        if ($role && in_array($role, [ROLE_ZESTTA_ADMIN, ROLE_COMPANY_ADMIN, ROLE_SUBADMIN, ROLE_EMPLOYEE])) {
            $query->where('role', $role);
        }
        
        $users = $query->limit($limit, $offset)->get('users')->result_array();
        
        // Add company name and wallet balance
        foreach ($users as &$user) {
            if ($user['company_id']) {
                $company = $this->company_model->getById($user['company_id']);
                $user['company_name'] = $company ? $company['name'] : 'N/A';
            } else {
                $user['company_name'] = 'Zestta';
            }
            
            // Get wallet balance if exists
            $wallet = $this->wallet_model->getByUserId($user['id']);
            $user['wallet_balance'] = $wallet ? $wallet['balance'] : 0;
        }
        
        // Count total users
        $total_query = $this->db->reset_query();
        if ($role) {
            $total_query->where('role', $role);
        }
        $total_users = $total_query->count_all_results('users');
        $total_pages = ceil($total_users / $limit);
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Users Management',
            'page_subtitle' => 'Manage all users in the system',
            'users' => $users,
            'total_users' => $total_users,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'selected_role' => $role
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('users/index', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * View user details
     */
    public function view($user_id = NULL) {
        if (!$user_id) {
            redirect('users');
        }
        
        $user = $this->user_model->getById($user_id);
        
        if (!$user) {
            show_error('User not found', 404);
        }
        
        // Get company
        $company = $user['company_id'] ? $this->company_model->getById($user['company_id']) : NULL;
        
        // Get employee details if employee
        $employee_details = NULL;
        if ($user['role'] === ROLE_EMPLOYEE) {
            $employee_details = $this->db->where('user_id', $user_id)->get('employee_details')->row_array();
        }
        
        // Get wallet
        $wallet = $this->wallet_model->getByUserId($user_id);
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'User Details: ' . $user['first_name'] . ' ' . $user['last_name'],
            'page_subtitle' => 'View and manage user information',
            'view_user' => $user,
            'company' => $company,
            'employee_details' => $employee_details,
            'wallet' => $wallet
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('users/view', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Create user form
     */
    public function create() {
        $companies = $this->db->where('status', 'active')->get('companies')->result_array();
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Create User',
            'page_subtitle' => 'Register a new user',
            'companies' => $companies
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('users/create', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Store user in database
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('users/create');
        }
        
        // Validate input
        $email = $this->input->post('email', TRUE);
        $first_name = $this->input->post('first_name', TRUE);
        $last_name = $this->input->post('last_name', TRUE);
        $role = $this->input->post('role', TRUE);
        $company_id = $this->input->post('company_id', TRUE);
        $phone = $this->input->post('phone', TRUE);
        
        if (!$email || !$first_name || !$last_name || !$role) {
            $this->session->set_flashdata('error', 'All required fields must be filled');
            redirect('users/create');
            return;
        }
        
        // Check if email already exists
        $existing = $this->db->where('email', $email)->get('users')->row_array();
        if ($existing) {
            $this->session->set_flashdata('error', 'Email already registered');
            redirect('users/create');
            return;
        }
        
        // Validate role
        $valid_roles = [ROLE_ZESTTA_ADMIN, ROLE_COMPANY_ADMIN, ROLE_SUBADMIN, ROLE_EMPLOYEE];
        if (!in_array($role, $valid_roles)) {
            $this->session->set_flashdata('error', 'Invalid role selected');
            redirect('users/create');
            return;
        }
        
        // Generate temporary password
        $temp_password = $this->generateTempPassword();
        $password_hash = password_hash($temp_password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 1
        ]);
        
        // Prepare user data
        $user_data = [
            'uuid' => $this->generateUUID(),
            'role' => $role,
            'email' => $email,
            'phone' => $phone,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'company_id' => $company_id ?: NULL,
            'created_by' => $this->user['id'],
            'password_hash' => $password_hash,
            'status' => 'pending',
            'is_frozen' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Insert user
        if (!$this->db->insert('users', $user_data)) {
            $this->session->set_flashdata('error', 'Failed to create user');
            redirect('users/create');
            return;
        }
        
        $user_id = $this->db->insert_id();
        
        // If employee, create employee details
        if ($role === ROLE_EMPLOYEE) {
            $employee_id = $this->input->post('employee_id', TRUE);
            $gender = $this->input->post('gender', TRUE);
            $employment_type = $this->input->post('employment_type', TRUE);
            $department = $this->input->post('department', TRUE);
            $designation = $this->input->post('designation', TRUE);
            $address = $this->input->post('address', TRUE);
            
            $employee_details = [
                'user_id' => $user_id,
                'employee_id' => $employee_id,
                'gender' => $gender,
                'employment_type' => $employment_type,
                'department' => $department,
                'designation' => $designation,
                'address' => $address,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('employee_details', $employee_details);
        }
        
        // Create wallet if not employee
        if ($role !== ROLE_EMPLOYEE) {
            $wallet_data = [
                'uuid' => $this->generateUUID(),
                'user_id' => $user_id,
                'balance' => 0,
                'is_frozen' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('wallets', $wallet_data);
        }
        
        // Send activation email
        $this->load->library('email_lib');
        $activation_link = base_url('users/activate/' . $user_id . '/' . md5($user_data['uuid']));
        $this->email_lib->sendAccountActivation($email, $first_name . ' ' . $last_name, $activation_link);
        
        $this->session->set_flashdata('success', 'User created successfully. Activation email sent.');
        redirect('users/view/' . $user_id);
    }
    
    /**
     * Edit user
     */
    public function edit($user_id = NULL) {
        if (!$user_id) {
            redirect('users');
        }
        
        $view_user = $this->user_model->getById($user_id);
        
        if (!$view_user) {
            show_error('User not found', 404);
        }
        
        $companies = $this->db->where('status', 'active')->get('companies')->result_array();
        $employee_details = NULL;
        
        if ($view_user['role'] === ROLE_EMPLOYEE) {
            $employee_details = $this->db->where('user_id', $user_id)->get('employee_details')->row_array();
        }
        
        $data = [
            'user' => $this->user,
            'user_role' => $this->user['role'],
            'user_name' => $this->user['first_name'] . ' ' . $this->user['last_name'],
            'page_title' => 'Edit User: ' . $view_user['first_name'],
            'page_subtitle' => 'Update user information',
            'view_user' => $view_user,
            'companies' => $companies,
            'employee_details' => $employee_details
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('users/edit', $data);
        $this->load->view('layout/footer', $data);
    }
    
    /**
     * Update user
     */
    public function update($user_id = NULL) {
        if (!$user_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('users');
        }
        
        $view_user = $this->user_model->getById($user_id);
        
        if (!$view_user) {
            show_error('User not found', 404);
        }
        
        // Prepare update data
        $update_data = [
            'phone' => $this->input->post('phone', TRUE),
            'first_name' => $this->input->post('first_name', TRUE),
            'last_name' => $this->input->post('last_name', TRUE),
            'status' => $this->input->post('status', TRUE),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Update user
        if (!$this->db->where('id', $user_id)->update('users', $update_data)) {
            $this->session->set_flashdata('error', 'Failed to update user');
            redirect('users/edit/' . $user_id);
            return;
        }
        
        // Update employee details if employee
        if ($view_user['role'] === ROLE_EMPLOYEE) {
            $employee_update = [
                'gender' => $this->input->post('gender', TRUE),
                'employment_type' => $this->input->post('employment_type', TRUE),
                'department' => $this->input->post('department', TRUE),
                'designation' => $this->input->post('designation', TRUE),
                'address' => $this->input->post('address', TRUE),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->where('user_id', $user_id)->update('employee_details', $employee_update);
        }
        
        $this->session->set_flashdata('success', 'User updated successfully');
        redirect('users/view/' . $user_id);
    }
    
    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus($user_id = NULL) {
        if (!$user_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('users');
        }
        
        $view_user = $this->user_model->getById($user_id);
        
        if (!$view_user) {
            show_error('User not found', 404);
        }
        
        $new_status = $view_user['status'] === 'active' ? 'inactive' : 'active';
        
        if ($this->db->where('id', $user_id)->update('users', ['status' => $new_status])) {
            $this->session->set_flashdata('success', 'User status updated to: ' . ucfirst($new_status));
        } else {
            $this->session->set_flashdata('error', 'Failed to update user status');
        }
        
        redirect('users/view/' . $user_id);
    }
    
    /**
     * Freeze/Unfreeze wallet
     */
    public function toggleFreeze($user_id = NULL) {
        if (!$user_id) {
            redirect('users');
        }
        
        $view_user = $this->user_model->getById($user_id);
        
        if (!$view_user) {
            show_error('User not found', 404);
        }
        
        $wallet = $this->wallet_model->getByUserId($user_id);
        
        if (!$wallet) {
            $this->session->set_flashdata('error', 'User does not have a wallet');
            redirect('users/view/' . $user_id);
            return;
        }
        
        $new_frozen_state = !$wallet['is_frozen'];
        
        if ($this->db->where('id', $wallet['id'])->update('wallets', ['is_frozen' => $new_frozen_state ? 1 : 0])) {
            $status = $new_frozen_state ? 'Frozen' : 'Unfrozen';
            $this->session->set_flashdata('success', 'Wallet ' . $status);
        } else {
            $this->session->set_flashdata('error', 'Failed to update wallet');
        }
        
        redirect('users/view/' . $user_id);
    }
    
    /**
     * Delete user
     */
    public function delete($user_id = NULL) {
        if (!$user_id) {
            redirect('users');
        }
        
        $view_user = $this->user_model->getById($user_id);
        
        if (!$view_user) {
            show_error('User not found', 404);
        }
        
        // Delete related data
        $this->db->where('user_id', $user_id)->delete('wallets');
        $this->db->where('user_id', $user_id)->delete('employee_details');
        $this->db->where('user_id', $user_id)->delete('user_services');
        $this->db->where('id', $user_id)->delete('users');
        
        $this->session->set_flashdata('success', 'User deleted successfully');
        redirect('users');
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
     * Helper: Generate temporary password
     */
    private function generateTempPassword() {
        return substr(bin2hex(random_bytes(4)), 0, 8);
    }
}
?>