<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_detail_model extends CI_Model {
    
    private $table = 'employee_details';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get employee details by user ID
     */
    public function getByUserId($user_id) {
        return $this->db->where('user_id', $user_id)->get($this->table)->row_array();
    }
    
    /**
     * Create employee details
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Update employee details
     */
    public function update($user_id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('user_id', $user_id)->update($this->table, $data);
    }
    
    /**
     * Delete employee details
     */
    public function delete($user_id) {
        return $this->db->where('user_id', $user_id)->delete($this->table);
    }
}
?>