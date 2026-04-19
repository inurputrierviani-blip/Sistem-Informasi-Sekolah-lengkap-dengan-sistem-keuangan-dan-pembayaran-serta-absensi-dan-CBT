<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->helper('url');
    }

    public function index() {
        $role = $this->session->userdata('role');
        
        switch($role) {
            case 'super_admin':
                redirect('super_admin/dashboard');
                break;
            case 'admin_cabang':
                redirect('admin/dashboard');
                break;
            case 'guru':
                redirect('guru/dashboard');
                break;
            case 'siswa':
                redirect('siswa/dashboard');
                break;
            default:
                redirect('auth');
        }
    }
}