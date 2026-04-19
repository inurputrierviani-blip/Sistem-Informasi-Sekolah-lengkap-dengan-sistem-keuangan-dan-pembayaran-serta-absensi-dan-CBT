<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->helper('form');
        
        // Set session save path jika perlu
        if (ini_get('session.save_path') == '') {
            ini_set('session.save_path', BASEPATH . '../tmp');
        }
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('welcome');
        }
        $this->load->view('auth/login');
    }

    public function proses_login() {
        // Debug: cek apakah ada data POST
        if (!$this->input->post()) {
            show_error('Tidak ada data yang dikirim', 400);
        }
        
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        
        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Username dan password harus diisi!');
            redirect('auth');
            return;
        }
        
        // Cek koneksi database
        if (!$this->db->conn_id) {
            $this->session->set_flashdata('error', 'Koneksi database bermasalah!');
            redirect('auth');
            return;
        }
        
        // Query ke database
        $this->db->where('username', $username);
        $this->db->where('status', 1);
        $query = $this->db->get('users');
        
        if ($query->num_rows() == 0) {
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            redirect('auth');
            return;
        }
        
        $user = $query->row();
        
        // Cek password dengan berbagai metode
        $password_valid = false;
        
        // Metode 1: password_verify (untuk hash modern)
        if (password_verify($password, $user->password)) {
            $password_valid = true;
        }
        // Metode 2: MD5 (untuk kompatibilitas)
        else if (md5($password) === $user->password) {
            $password_valid = true;
            // Update ke hash modern
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $this->db->where('id_user', $user->id_user);
            $this->db->update('users', ['password' => $new_hash]);
        }
        // Metode 3: plain text (untuk testing - HAPUS NANTI)
        else if ($password === $user->password) {
            $password_valid = true;
            // Update ke hash modern
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $this->db->where('id_user', $user->id_user);
            $this->db->update('users', ['password' => $new_hash]);
        }
        
        if ($password_valid) {
            // Regenerate session ID untuk keamanan
            $this->session->sess_regenerate(TRUE);
            
            $session_data = array(
                'id_user' => $user->id_user,
                'username' => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'email' => $user->email,
                'role' => $user->role,
                'id_cabang' => $user->id_cabang,
                'logged_in' => TRUE
            );
            $this->session->set_userdata($session_data);
            
            // Log success
            log_message('info', 'User ' . $username . ' login success with role: ' . $user->role);
            
            // Redirect berdasarkan role
            switch($user->role) {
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
                    redirect('dashboard');
            }
        } else {
            $this->session->set_flashdata('error', 'Password salah!');
            log_message('info', 'User ' . $username . ' login failed: wrong password');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
?>