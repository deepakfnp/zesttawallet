<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $user = NULL;
    protected $data = [];

    public function __construct() {
        parent::__construct();

        $this->load->library('security_lib');
        $this->load->model('user_model');

        $this->checkAuth();
    }

    protected function checkAuth() {
        $user_id = $this->session->userdata('user_id');

        if (!$user_id) {
            $token_check = $this->security_lib->verifyToken();

            if (!$token_check['valid']) {
                redirect('auth');
            }

            $this->user = $this->user_model->getById($token_check['user_id']);
        } else {
            $this->user = $this->user_model->getById($user_id);
        }

        if (!$this->user) {
            redirect('auth/logout');
        }

        $this->data = [
            'user'       => $this->user,
            'user_role'  => $this->user['role'],
            'user_name'  => $this->user['first_name'].' '.$this->user['last_name']
        ];
    }

    protected function requireRole($roles = []) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        if (!in_array($this->user['role'], $roles)) {
            show_error('You do not have permission to access this page', 403);
        }
    }

    protected function load_dashboard_view($view, $data = []) {
        $data = array_merge($this->data, $data);

        $role = str_replace('_', '', $this->user['role']);

        $header  = file_exists(APPPATH."views/layout/header_$role.php")
                    ? "layout/header_$role"
                    : "layout/header";

        $sidebar = file_exists(APPPATH."views/layout/sidebar_$role.php")
                    ? "layout/sidebar_$role"
                    : "layout/sidebar";

        $this->load->view($header, $data);
        $this->load->view($sidebar, $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer', $data);
    }
}
