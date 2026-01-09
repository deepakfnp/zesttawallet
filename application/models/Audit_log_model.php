<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_log_model extends CI_Model {
    
    private $table = 'audit_logs';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Log user action
     */
    public function log($user_id, $action, $description = '', $ip_address = '', $device_info = '') {
        return $this->db->insert($this->table, [
            'user_id' => $user_id,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ip_address,
            'device_info' => $device_info,
            'status' => 'success',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get user audit logs
     */
    public function getUserLogs($user_id, $limit = 50, $offset = 0) {
        return $this->db
            ->where('user_id', $user_id)
            ->order_by('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }
    
    /**
     * Get all logs
     */
    public function getAllLogs($limit = 100, $offset = 0) {
        return $this->db
            ->order_by('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }
}
?>