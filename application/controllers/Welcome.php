<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function index() {
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            switch($role) {
                case 'super_admin':
                    redirect('super_admin/dashboard');
                    break;
                case 'admin_cabang':
                    redirect('admin_cabang/dashboard');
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
        } else {
            redirect('auth');
        }
    }
}
?>