<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Only allow in development
        if (ENVIRONMENT !== 'development') {
            show_error('Migrations are only available in development environment', 403);
        }
        
        $this->load->library('migration');
    }
    
    /**
     * Run all migrations
     * GET /migrate/latest
     */
    public function latest() {
        if ($this->migration->latest() === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "✅ All migrations completed successfully!\n";
        }
    }
    
    /**
     * Rollback migrations
     * GET /migrate/rollback
     */
    public function rollback() {
        if ($this->migration->version(0) === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "✅ All migrations rolled back!\n";
        }
    }
    
    /**
     * Rollback one step
     * GET /migrate/rollback/1
     */
    public function rollback_step($steps = 1) {
        $current = $this->migration->current_version();
        $target = max(0, $current - $steps);
        
        if ($this->migration->version($target) === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "✅ Rolled back $steps step(s)!\n";
        }
    }
}
?>