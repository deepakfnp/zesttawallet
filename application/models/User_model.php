<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    private $table = 'users';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }
    
    /**
     * Get user by UUID
     */
    public function getByUUID($uuid) {
        return $this->db->where('uuid', $uuid)->get($this->table)->row_array();
    }
    
    /**
     * Get user by Email
     */
    public function getByEmail($email) {
        return $this->db->where('email', $email)->get($this->table)->row_array();
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Get all users by role
     */
    public function getUsersByRole($role, $limit = NULL, $offset = NULL) {
        $this->db->where('role', $role);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get all users in a company
     */
    public function getCompanyUsers($company_id, $limit = NULL, $offset = NULL) {
        $this->db->where('company_id', $company_id);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get subadmins created by a company admin
     */
    public function getSubadminsByAdmin($admin_id, $limit = NULL, $offset = NULL) {
        $this->db->where('created_by', $admin_id);
        $this->db->where('role', ROLE_SUBADMIN);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get employees created by a subadmin
     */
    public function getEmployeesBySubadmin($subadmin_id, $limit = NULL, $offset = NULL) {
        $this->db->where('created_by', $subadmin_id);
        $this->db->where('role', ROLE_EMPLOYEE);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Update last login
     */
    public function updateLastLogin($user_id) {
        return $this->db->where('id', $user_id)->update($this->table, [
            'last_login' => date('Y-m-d H:i:s'),
            'status' => STATUS_ACTIVE
        ]);
    }
    
    /**
     * Freeze/Unfreeze user wallet
     */
    public function toggleFreeze($user_id, $freeze = TRUE) {
        return $this->db->where('id', $user_id)->update($this->table, [
            'is_frozen' => $freeze ? 1 : 0
        ]);
    }
    
    /**
     * Create OTP
     */
    public function createOTP($user_id, $otp_code) {
        return $this->db->insert('otps', [
            'user_id' => $user_id,
            'otp_code' => $otp_code,
            'expires_at' => date('Y-m-d H:i:s', time() + OTP_EXPIRY),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get OTP
     */
    public function getOTP($user_id, $otp_code) {
        return $this->db
            ->where('user_id', $user_id)
            ->where('otp_code', $otp_code)
            ->where('is_used', 0)
            ->get('otps')
            ->row_array();
    }
    
    /**
     * Mark OTP as used
     */
    public function markOTPAsUsed($otp_id) {
        return $this->db->where('id', $otp_id)->update('otps', [
            'is_used' => 1
        ]);
    }
    
    /**
     * Count users by role
     */
    public function countByRole($role) {
        return $this->db->where('role', $role)->count_all_results($this->table);
    }
    
    /**
     * Count company users
     */
    public function countCompanyUsers($company_id) {
        return $this->db->where('company_id', $company_id)->count_all_results($this->table);
    }
}
?>