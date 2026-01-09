// application/migrations/001_create_base_tables.php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_base_tables extends CI_Migration {
    
    public function up() {
        // ============================================
        // Users Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'uuid' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'role' => array(
                'type' => 'ENUM',
                'constraint' => array('zestta_admin', 'company_admin', 'subadmin', 'employee')
            ),
            'email' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => TRUE
            ),
            'phone' => array(
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => TRUE
            ),
            'password_hash' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'first_name' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'last_name' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'company_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'created_by' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('active', 'inactive', 'pending'),
                'default' => 'pending'
            ),
            'is_frozen' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ),
            'last_login' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        // Don't add 'email' as key since it's already UNIQUE
        $this->dbforge->add_key('company_id');
        $this->dbforge->add_key('role');
        $this->dbforge->add_key('status');
        $this->dbforge->create_table('users');
        echo "✅ Created 'users' table\n";
        
        // ============================================
        // Companies Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'uuid' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'name' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => TRUE
            ),
            'registration_number' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'email' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => TRUE
            ),
            'phone' => array(
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => TRUE
            ),
            'address' => array(
                'type' => 'TEXT',
                'null' => TRUE
            ),
            'city' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'state' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'country' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'zip_code' => array(
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => TRUE
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('active', 'inactive'),
                'default' => 'active'
            ),
            'created_by' => array(
                'type' => 'INT'
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('status');
        $this->dbforge->create_table('companies');
        echo "✅ Created 'companies' table\n";
        
        // ============================================
        // Employee Details Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT',
                'unique' => TRUE
            ),
            'employee_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => TRUE,
                'null' => TRUE
            ),
            'gender' => array(
                'type' => 'ENUM',
                'constraint' => array('male', 'female', 'other'),
                'null' => TRUE
            ),
            'employment_type' => array(
                'type' => 'ENUM',
                'constraint' => array('full_time', 'part_time', 'contract', 'intern'),
                'null' => TRUE
            ),
            'department' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'designation' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE
            ),
            'address' => array(
                'type' => 'TEXT',
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('employee_id');
        $this->dbforge->create_table('employee_details');
        echo "✅ Created 'employee_details' table\n";
        
        // ============================================
        // Wallets Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'uuid' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT',
                'unique' => TRUE
            ),
            'balance' => array(
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0.00
            ),
            'is_frozen' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ),
            'last_transaction_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        // Don't add 'user_id' as key since it's already UNIQUE
        $this->dbforge->create_table('wallets');
        echo "✅ Created 'wallets' table\n";
        
        // ============================================
        // Wallet Transactions Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'transaction_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'wallet_id' => array(
                'type' => 'INT'
            ),
            'from_user_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'to_user_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'transaction_type' => array(
                'type' => 'ENUM',
                'constraint' => array('allocation', 'transfer', 'spend', 'reversal')
            ),
            'amount' => array(
                'type' => 'DECIMAL',
                'constraint' => '15,2'
            ),
            'previous_balance' => array(
                'type' => 'DECIMAL',
                'constraint' => '15,2'
            ),
            'new_balance' => array(
                'type' => 'DECIMAL',
                'constraint' => '15,2'
            ),
            'service_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'approval_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('success', 'failed', 'pending'),
                'default' => 'success'
            ),
            'metadata' => array(
                'type' => 'JSON',
                'null' => TRUE
            ),
            'related_transaction_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'null' => TRUE
            ),
            'ip_address' => array(
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => TRUE
            ),
            'device_info' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('transaction_id');
        $this->dbforge->add_key('wallet_id');
        $this->dbforge->add_key('from_user_id');
        $this->dbforge->add_key('to_user_id');
        $this->dbforge->add_key('transaction_type');
        $this->dbforge->add_key('created_at');
        $this->dbforge->create_table('wallet_transactions');
        echo "✅ Created 'wallet_transactions' table\n";
        
        // ============================================
        // Services Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'uuid' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'name' => array(
                'type' => 'VARCHAR',
                'constraint' => 100
            ),
            'description' => array(
                'type' => 'TEXT',
                'null' => TRUE
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('active', 'inactive'),
                'default' => 'active'
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('services');
        echo "✅ Created 'services' table\n";
        
        // ============================================
        // User Services Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT',
                'unique' => TRUE
            ),
            'services' => array(
                'type' => 'JSON'
            ),
            'is_frozen' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('user_id');
        $this->dbforge->create_table('user_services');
        echo "✅ Created 'user_services' table\n";
        
        // ============================================
        // Approvals Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'approval_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'approver_id' => array(
                'type' => 'INT'
            ),
            'requester_id' => array(
                'type' => 'INT'
            ),
            'request_type' => array(
                'type' => 'ENUM',
                'constraint' => array('employee_creation', 'wallet_transfer', 'status_change', 'service_allocation')
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('pending', 'approved', 'rejected'),
                'default' => 'pending'
            ),
            'payload' => array(
                'type' => 'JSON'
            ),
            'rejection_reason' => array(
                'type' => 'TEXT',
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'approved_at' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('approver_id');
        $this->dbforge->add_key('status');
        $this->dbforge->add_key('request_type');
        $this->dbforge->add_key('created_at');
        $this->dbforge->create_table('approvals');
        echo "✅ Created 'approvals' table\n";
        
        // ============================================
        // Notifications Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'notification_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'unique' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT'
            ),
            'type' => array(
                'type' => 'ENUM',
                'constraint' => array('wallet_spend', 'wallet_transfer', 'approval_request', 'status_change', 'system')
            ),
            'title' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'message' => array(
                'type' => 'TEXT'
            ),
            'related_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 36,
                'null' => TRUE
            ),
            'is_read' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('user_id');
        $this->dbforge->add_key('is_read');
        $this->dbforge->add_key('created_at');
        $this->dbforge->create_table('notifications');
        echo "✅ Created 'notifications' table\n";
        
        // ============================================
        // OTPs Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT'
            ),
            'otp_code' => array(
                'type' => 'VARCHAR',
                'constraint' => 6
            ),
            'attempts' => array(
                'type' => 'INT',
                'default' => 0
            ),
            'is_used' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0
            ),
            'expires_at' => array(
                'type' => 'TIMESTAMP'
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('user_id');
        $this->dbforge->add_key('expires_at');
        $this->dbforge->create_table('otps');
        echo "✅ Created 'otps' table\n";
        
        // ============================================
        // Login Attempts Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'email' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'ip_address' => array(
                'type' => 'VARCHAR',
                'constraint' => 45
            ),
            'attempts' => array(
                'type' => 'INT',
                'default' => 1
            ),
            'locked_until' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('email');
        $this->dbforge->add_key('ip_address');
        $this->dbforge->add_unique_key(array('email', 'ip_address'));
        $this->dbforge->create_table('login_attempts');
        echo "✅ Created 'login_attempts' table\n";
        
        // ============================================
        // Audit Logs Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'user_id' => array(
                'type' => 'INT',
                'null' => TRUE
            ),
            'action' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'description' => array(
                'type' => 'TEXT',
                'null' => TRUE
            ),
            'ip_address' => array(
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => TRUE
            ),
            'device_info' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => TRUE
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('success', 'failure'),
                'default' => 'success'
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('user_id');
        $this->dbforge->add_key('created_at');
        $this->dbforge->create_table('audit_logs');
        echo "✅ Created 'audit_logs' table\n";
        
        // ============================================
        // Email Queue Table
        // ============================================
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'auto_increment' => TRUE
            ),
            'to_email' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'subject' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'body' => array(
                'type' => 'LONGTEXT'
            ),
            'type' => array(
                'type' => 'ENUM',
                'constraint' => array('wallet_spend', 'wallet_transfer', 'approval_request', 'account_activation', 'otp')
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('pending', 'sent', 'failed'),
                'default' => 'pending'
            ),
            'attempts' => array(
                'type' => 'INT',
                'default' => 0
            ),
            'last_attempt_at' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            ),
            'created_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            ),
            'updated_at' => array(
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP'
            )
        ));
        
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('status');
        $this->dbforge->add_key('created_at');
        $this->dbforge->create_table('email_queue');
        echo "✅ Created 'email_queue' table\n";
        
        echo "\n✅ All tables created successfully!\n";
    }
    
    public function down() {
        // Drop tables in reverse order (handle foreign keys)
        $tables = array(
            'email_queue',
            'audit_logs',
            'login_attempts',
            'otps',
            'notifications',
            'approvals',
            'user_services',
            'services',
            'wallet_transactions',
            'wallets',
            'employee_details',
            'companies',
            'users'
        );
        
        foreach ($tables as $table) {
            $this->dbforge->drop_table($table, TRUE);
            echo "✅ Dropped '{$table}' table\n";
        }
    }
}
?>