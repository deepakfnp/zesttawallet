<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wallet_lib {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('wallet_model');
        $this->CI->load->model('transaction_model');
        $this->CI->load->model('user_model');
        $this->CI->load->library('email_lib');
    }
    
    /**
     * Allocate Wallet Balance (Server-side only)
     * No approval needed for direct allocations
     */
    public function allocateBalance($wallet_id, $amount, $allocated_by_user_id, $ip_address = '', $device_info = '') {
        if ($amount <= 0) {
            return [
                'success' => FALSE,
                'error' => 'Amount must be greater than 0'
            ];
        }
        
        if ($amount < MIN_WALLET_ALLOCATION || $amount > MAX_WALLET_ALLOCATION) {
            return [
                'success' => FALSE,
                'error' => "Amount must be between " . MIN_WALLET_ALLOCATION . " and " . MAX_WALLET_ALLOCATION
            ];
        }
        
        // Start transaction
        $this->CI->db->trans_start();
        
        try {
            $wallet = $this->CI->wallet_model->getById($wallet_id);
            
            if (!$wallet) {
                throw new Exception('Wallet not found');
            }
            
            if ($wallet['is_frozen']) {
                throw new Exception('Wallet is frozen');
            }
            
            $previous_balance = $wallet['balance'];
            $new_balance = $previous_balance + $amount;
            
            // Update wallet
            if (!$this->CI->wallet_model->updateBalance($wallet_id, $new_balance)) {
                throw new Exception('Failed to update wallet balance');
            }
            
            // Create transaction record
            $transaction_id = $this->generateTransactionId();
            
            if (!$this->CI->transaction_model->create([
                'transaction_id' => $transaction_id,
                'wallet_id' => $wallet_id,
                'from_user_id' => $allocated_by_user_id,
                'to_user_id' => $wallet['user_id'],
                'transaction_type' => TRANSACTION_ALLOCATION,
                'amount' => $amount,
                'previous_balance' => $previous_balance,
                'new_balance' => $new_balance,
                'status' => 'success',
                'metadata' => json_encode([
                    'allocated_by' => $allocated_by_user_id,
                    'reason' => 'Wallet allocation'
                ]),
                'ip_address' => $ip_address,
                'device_info' => $device_info,
                'created_at' => date('Y-m-d H:i:s')
            ])) {
                throw new Exception('Failed to create transaction record');
            }
            
            if ($this->CI->db->trans_complete() === FALSE) {
                throw new Exception('Transaction failed');
            }
            
            // Send notification
            $user = $this->CI->user_model->getById($wallet['user_id']);
            if ($user) {
                $this->CI->email_lib->sendWalletTransfer($user['email'], [
                    'amount' => $amount,
                    'from_name' => 'Wallet Allocation',
                    'remaining' => $new_balance
                ]);
            }
            
            return [
                'success' => TRUE,
                'transaction_id' => $transaction_id,
                'new_balance' => $new_balance,
                'message' => 'Balance allocated successfully'
            ];
            
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            return [
                'success' => FALSE,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Transfer Wallet Balance (Between users)
     * Requires approval for subadmin -> employee transfers
     */
    public function transferBalance($from_wallet_id, $to_wallet_id, $amount, $approval_id = NULL, $ip_address = '', $device_info = '') {
        if ($amount <= 0) {
            return [
                'success' => FALSE,
                'error' => 'Transfer amount must be greater than 0'
            ];
        }
        
        // Start transaction
        $this->CI->db->trans_start();
        
        try {
            $from_wallet = $this->CI->wallet_model->getById($from_wallet_id);
            $to_wallet = $this->CI->wallet_model->getById($to_wallet_id);
            
            if (!$from_wallet || !$to_wallet) {
                throw new Exception('One or both wallets not found');
            }
            
            if ($from_wallet['is_frozen'] || $to_wallet['is_frozen']) {
                throw new Exception('One or both wallets are frozen');
            }
            
            if (!$this->CI->wallet_model->hasSufficientBalance($from_wallet_id, $amount)) {
                throw new Exception('Insufficient balance');
            }
            
            // Debit from sender
            $from_new_balance = $from_wallet['balance'] - $amount;
            if (!$this->CI->wallet_model->updateBalance($from_wallet_id, $from_new_balance)) {
                throw new Exception('Failed to debit from sender');
            }
            
            // Credit to receiver
            $to_new_balance = $to_wallet['balance'] + $amount;
            if (!$this->CI->wallet_model->updateBalance($to_wallet_id, $to_new_balance)) {
                throw new Exception('Failed to credit to receiver');
            }
            
            // Create transaction records
            $transaction_id = $this->generateTransactionId();
            
            // Debit transaction
            if (!$this->CI->transaction_model->create([
                'transaction_id' => $transaction_id,
                'wallet_id' => $from_wallet_id,
                'from_user_id' => $from_wallet['user_id'],
                'to_user_id' => $to_wallet['user_id'],
                'transaction_type' => TRANSACTION_TRANSFER,
                'amount' => $amount,
                'previous_balance' => $from_wallet['balance'],
                'new_balance' => $from_new_balance,
                'approval_id' => $approval_id,
                'status' => 'success',
                'metadata' => json_encode(['type' => 'debit']),
                'ip_address' => $ip_address,
                'device_info' => $device_info,
                'created_at' => date('Y-m-d H:i:s')
            ])) {
                throw new Exception('Failed to create debit transaction');
            }
            
            // Credit transaction
            if (!$this->CI->transaction_model->create([
                'transaction_id' => $transaction_id,
                'wallet_id' => $to_wallet_id,
                'from_user_id' => $from_wallet['user_id'],
                'to_user_id' => $to_wallet['user_id'],
                'transaction_type' => TRANSACTION_TRANSFER,
                'amount' => $amount,
                'previous_balance' => $to_wallet['balance'],
                'new_balance' => $to_new_balance,
                'approval_id' => $approval_id,
                'status' => 'success',
                'metadata' => json_encode(['type' => 'credit']),
                'ip_address' => $ip_address,
                'device_info' => $device_info,
                'created_at' => date('Y-m-d H:i:s')
            ])) {
                throw new Exception('Failed to create credit transaction');
            }
            
            if ($this->CI->db->trans_complete() === FALSE) {
                throw new Exception('Transaction failed');
            }
            
            // Send notifications
            $from_user = $this->CI->user_model->getById($from_wallet['user_id']);
            $to_user = $this->CI->user_model->getById($to_wallet['user_id']);
            
            if ($from_user) {
                $this->CI->email_lib->sendWalletTransfer($from_user['email'], [
                    'amount' => -$amount,
                    'from_name' => 'Wallet Transfer',
                    'remaining' => $from_new_balance
                ]);
            }
            
            if ($to_user) {
                $this->CI->email_lib->sendWalletTransfer($to_user['email'], [
                    'amount' => $amount,
                    'from_name' => ($from_user ? $from_user['first_name'] . ' ' . $from_user['last_name'] : 'Unknown'),
                    'remaining' => $to_new_balance
                ]);
            }
            
            return [
                'success' => TRUE,
                'transaction_id' => $transaction_id,
                'from_balance' => $from_new_balance,
                'to_balance' => $to_new_balance,
                'message' => 'Transfer completed successfully'
            ];
            
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            return [
                'success' => FALSE,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Spend from Wallet (Service deduction)
     */
    public function spendFromWallet($wallet_id, $amount, $service_id, $ip_address = '', $device_info = '') {
        if ($amount <= 0) {
            return [
                'success' => FALSE,
                'error' => 'Spend amount must be greater than 0'
            ];
        }
        
        // Start transaction
        $this->CI->db->trans_start();
        
        try {
            $wallet = $this->CI->wallet_model->getById($wallet_id);
            
            if (!$wallet) {
                throw new Exception('Wallet not found');
            }
            
            if ($wallet['is_frozen']) {
                throw new Exception('Wallet is frozen');
            }
            
            if (!$this->CI->wallet_model->hasSufficientBalance($wallet_id, $amount)) {
                throw new Exception('Insufficient balance');
            }
            
            $previous_balance = $wallet['balance'];
            $new_balance = $previous_balance - $amount;
            
            // Update wallet
            if (!$this->CI->wallet_model->updateBalance($wallet_id, $new_balance)) {
                throw new Exception('Failed to update wallet balance');
            }
            
            // Create transaction record
            $transaction_id = $this->generateTransactionId();
            
            if (!$this->CI->transaction_model->create([
                'transaction_id' => $transaction_id,
                'wallet_id' => $wallet_id,
                'to_user_id' => $wallet['user_id'],
                'transaction_type' => TRANSACTION_SPEND,
                'amount' => $amount,
                'service_id' => $service_id,
                'previous_balance' => $previous_balance,
                'new_balance' => $new_balance,
                'status' => 'success',
                'metadata' => json_encode(['service_used' => TRUE]),
                'ip_address' => $ip_address,
                'device_info' => $device_info,
                'created_at' => date('Y-m-d H:i:s')
            ])) {
                throw new Exception('Failed to create transaction record');
            }
            
            if ($this->CI->db->trans_complete() === FALSE) {
                throw new Exception('Transaction failed');
            }
            
            // Send notification
            $user = $this->CI->user_model->getById($wallet['user_id']);
            if ($user) {
                $this->CI->email_lib->sendWalletSpend($user['email'], [
                    'amount' => $amount,
                    'service' => 'Service Usage',
                    'remaining' => $new_balance
                ]);
            }
            
            return [
                'success' => TRUE,
                'transaction_id' => $transaction_id,
                'new_balance' => $new_balance,
                'message' => 'Amount deducted successfully'
            ];
            
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            return [
                'success' => FALSE,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Reverse Transaction
     */
    public function reverseTransaction($original_transaction_id, $reason = '', $reversed_by_user_id = NULL) {
        try {
            $original_txn = $this->CI->transaction_model->getByTransactionId($original_transaction_id);
            
            if (!$original_txn) {
                return [
                    'success' => FALSE,
                    'error' => 'Original transaction not found'
                ];
            }
            
            // Create reversal transaction
            $reversal_id = $this->generateTransactionId();
            
            $this->CI->db->trans_start();
            
            // Reverse the balance change
            $wallet = $this->CI->wallet_model->getById($original_txn['wallet_id']);
            $reversed_balance = $wallet['balance'] + $original_txn['amount'];
            
            if (!$this->CI->wallet_model->updateBalance($original_txn['wallet_id'], $reversed_balance)) {
                throw new Exception('Failed to update wallet balance');
            }
            
            if (!$this->CI->transaction_model->create([
                'transaction_id' => $reversal_id,
                'wallet_id' => $original_txn['wallet_id'],
                'transaction_type' => TRANSACTION_REVERSAL,
                'amount' => $original_txn['amount'],
                'previous_balance' => $wallet['balance'],
                'new_balance' => $reversed_balance,
                'related_transaction_id' => $original_transaction_id,
                'status' => 'success',
                'metadata' => json_encode(['reason' => $reason, 'reversed_by' => $reversed_by_user_id]),
                'created_at' => date('Y-m-d H:i:s')
            ])) {
                throw new Exception('Failed to create reversal transaction');
            }
            
            if ($this->CI->db->trans_complete() === FALSE) {
                throw new Exception('Reversal failed');
            }
            
            return [
                'success' => TRUE,
                'reversal_id' => $reversal_id,
                'new_balance' => $reversed_balance,
                'message' => 'Transaction reversed successfully'
            ];
            
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            return [
                'success' => FALSE,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Helper: Generate unique Transaction ID
     */
    private function generateTransactionId() {
        return 'TXN-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
    
    /**
     * Get wallet summary
     */
    public function getWalletSummary($wallet_id) {
        $wallet = $this->CI->wallet_model->getById($wallet_id);
        $transaction_count = $this->CI->transaction_model->countWalletTransactions($wallet_id);
        $recent_transactions = $this->CI->transaction_model->getWalletTransactions($wallet_id, 5);
        
        return [
            'wallet' => $wallet,
            'transaction_count' => $transaction_count,
            'recent_transactions' => $recent_transactions
        ];
    }
}
?>