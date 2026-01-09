<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Company_model extends CI_Model {
    
    private $table = 'companies';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get company by ID
     */
    public function getById($id) {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }
    
    /**
     * Get company by UUID
     */
    public function getByUUID($uuid) {
        return $this->db->where('uuid', $uuid)->get($this->table)->row_array();
    }
    
    /**
     * Create company
     */
    public function create($data) {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }
    
    /**
     * Update company
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Get all companies
     */
    public function getAll($limit = NULL, $offset = NULL) {
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Count companies
     */
    public function count() {
        return $this->db->count_all_results($this->table);
    }
    
    /**
     * Get companies by creator
     */
    public function getByCreator($user_id, $limit = NULL, $offset = NULL) {
        $this->db->where('created_by', $user_id);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
}
?>