<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wallet_model extends CI_Model {
    
    private $table = 'wallets';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get wallet by ID
     */
    public function getById($id) {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }
    
    /**
     * Get wallet by user ID
     */
    public function getByUserId($user_id) {
        return $this->db->where('user_id', $user_id)->get($this->table)->row_array();
    }
    
    /**
     * Create wallet
     */
    public function create($data) {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }
    
    /**
     * Update wallet balance (with row-level lock)
     */
    public function updateBalance($wallet_id, $new_balance) {
        // Use transaction to prevent race conditions
        $this->db->trans_start();

        // Get current balance with FOR UPDATE lock to prevent race conditions
        // This locks the row until the transaction is committed or rolled back
        $query = $this->db->query(
            "SELECT balance FROM {$this->table} WHERE id = ? FOR UPDATE",
            array($wallet_id)
        );
        $wallet = $query->row_array();

        if (!$wallet) {
            $this->db->trans_rollback();
            return FALSE;
        }

        // Update balance
        $update_result = $this->db->where('id', $wallet_id)->update($this->table, [
            'balance' => $new_balance,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if ($this->db->trans_complete() === FALSE) {
            return FALSE;
        }

        return $update_result;
    }
    
    /**
     * Get wallet balance
     */
    public function getBalance($wallet_id) {
        $result = $this->db->select('balance')->where('id', $wallet_id)->get($this->table)->row_array();
        return $result ? $result['balance'] : NULL;
    }
    
    /**
     * Check if sufficient balance
     */
    public function hasSufficientBalance($wallet_id, $amount) {
        $balance = $this->getBalance($wallet_id);
        return $balance !== NULL && $balance >= $amount;
    }
    
    /**
     * Freeze/Unfreeze wallet
     */
    public function toggleFreeze($wallet_id, $freeze = TRUE) {
        return $this->db->where('id', $wallet_id)->update($this->table, [
            'is_frozen' => $freeze ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get all wallets (for admin)
     */
    public function getAllWallets($limit = NULL, $offset = NULL) {
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get($this->table)->result_array();
    }
    
    /**
     * Get company wallets
     */
    public function getCompanyWallets($company_id, $limit = NULL, $offset = NULL) {
        $this->db->select('w.*')
            ->from('wallets w')
            ->join('users u', 'u.id = w.user_id')
            ->where('u.company_id', $company_id)
            ->order_by('w.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset ?? 0);
        }
        
        return $this->db->get()->result_array();
    }
}
?>