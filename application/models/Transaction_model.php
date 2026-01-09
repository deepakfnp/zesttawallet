<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model {
    
    private $table = 'wallet_transactions';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Create transaction (immutable)
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get transaction by ID
     */
    public function getByTransactionId($transaction_id) {
        return $this->db->where('transaction_id', $transaction_id)->get($this->table)->row_array();
    }
    
    /**
     * Get wallet transactions
     */
    public function getWalletTransactions($wallet_id, $limit = NULL, $offset = NULL) {
        $this->db->where('wallet_id', $wallet_id);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get user transactions (as sender or receiver)
     */
    public function getUserTransactions($user_id, $limit = NULL, $offset = NULL) {
        $this->db->where('from_user_id', $user_id);
        $this->db->or_where('to_user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get transactions by type
     */
    public function getByType($transaction_type, $wallet_id = NULL, $limit = NULL, $offset = NULL) {
        $this->db->where('transaction_type', $transaction_type);
        
        if ($wallet_id) {
            $this->db->where('wallet_id', $wallet_id);
        }
        
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get all transactions (for admin)
     */
    public function getAllTransactions($limit = NULL, $offset = NULL) {
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Count wallet transactions
     */
    public function countWalletTransactions($wallet_id) {
        return $this->db->where('wallet_id', $wallet_id)->count_all_results($this->table);
    }
    
    /**
     * Get daily transaction summary
     */
    public function getDailySummary($wallet_id, $days = 7) {
        $date_from = date('Y-m-d', strtotime("-{$days} days"));
        
        $this->db->select("DATE(created_at) as date, transaction_type, COUNT(*) as count, SUM(amount) as total");
        $this->db->where('wallet_id', $wallet_id);
        $this->db->where("created_at >= '{$date_from}'");
        $this->db->group_by("DATE(created_at), transaction_type");
        $this->db->order_by('created_at', 'DESC');
        
        return $this->db->get($this->table)->result_array();
    }
}
?>