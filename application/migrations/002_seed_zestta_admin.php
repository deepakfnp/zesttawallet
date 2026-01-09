<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Seed_zestta_admin extends CI_Migration {
    
    public function up() {
        // Generate UUID for admin
        $admin_uuid = $this->generateUUID();
        $wallet_uuid = $this->generateUUID();
        
        // Create array with all required fields
        $admin_data = array(
            'uuid' => $admin_uuid,
            'role' => 'zestta_admin',
            'email' => 'admin@zestta.com',
            'phone' => '+91-9876543210',
            'password_hash' => password_hash(
                'Admin@12345',
                PASSWORD_ARGON2ID,
                [
                    'memory_cost' => 65536,
                    'time_cost' => 4,
                    'threads' => 1
                ]
            ),
            'first_name' => 'Zestta',
            'last_name' => 'Administrator',
            'company_id' => NULL,
            'created_by' => NULL,
            'status' => 'active',
            'is_frozen' => 0,
            'last_login' => NULL,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        // Insert admin user
        if (!$this->db->insert('users', $admin_data)) {
            log_message('error', 'Failed to create admin user: ' . $this->db->error()['message']);
            return;
        }
        
        $admin_id = $this->db->insert_id();
        
        // Create wallet for admin
        $wallet_data = array(
            'uuid' => $wallet_uuid,
            'user_id' => $admin_id,
            'balance' => 1000000.00, // 10 lakh initial balance
            'is_frozen' => 0,
            'last_transaction_id' => NULL,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        if (!$this->db->insert('wallets', $wallet_data)) {
            log_message('error', 'Failed to create admin wallet: ' . $this->db->error()['message']);
            return;
        }
        
        echo "\n✅ Zestta Admin created successfully!\n";
        echo "Email: admin@zestta.com\n";
        echo "Password: Admin@12345\n";
        echo "Initial Wallet Balance: ₹10,00,000\n";
        echo "Admin ID: " . $admin_id . "\n\n";
    }
    
    public function down() {
        // Delete admin user and related data
        $this->db->where('email', 'admin@zestta.com');
        $admin = $this->db->get('users')->row_array();
        
        if ($admin) {
            $admin_id = $admin['id'];
            
            // Delete wallet
            $this->db->where('user_id', $admin_id);
            $this->db->delete('wallets');
            
            // Delete transactions
            $this->db->where('to_user_id', $admin_id);
            $this->db->or_where('from_user_id', $admin_id);
            $this->db->delete('wallet_transactions');
            
            // Delete user
            $this->db->where('id', $admin_id);
            $this->db->delete('users');
            
            echo "✅ Zestta Admin rolled back!\n";
        }
    }
    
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