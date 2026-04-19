<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Super_admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Cek login dan role
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        if ($this->session->userdata('role') != 'super_admin') {
            show_error('Akses ditolak! Anda bukan Super Admin.', 403);
        }
        
        $this->load->model('User_model');
        $this->load->model('Cabang_model');
        $this->load->model('Keuangan_model');
        $this->load->model('Ujian_model');
        $this->load->model('Absensi_model');
        $this->load->helper('form');
        $this->load->library('form_validation');
    }

    // ============= DASHBOARD =============
    
    public function dashboard() {
        $data['title'] = 'Dashboard Super Admin - Aqilla Academics';
        
        // Total cabang
        $data['total_cabang'] = $this->Cabang_model->count_all();
        
        // Hitung total siswa, guru, admin dari database langsung
        $data['total_siswa'] = $this->db->where('role', 'siswa')->count_all_results('users');
        $data['total_guru'] = $this->db->where('role', 'guru')->count_all_results('users');
        $data['total_admin'] = $this->db->where('role', 'admin_cabang')->count_all_results('users');
        
        // Ambil data cabang
        $cabang_list = $this->Cabang_model->get_all();
        
        // Untuk setiap cabang, hitung jumlah siswa dan guru
        foreach ($cabang_list as $cabang) {
            $cabang->total_siswa = $this->db->where('role', 'siswa')->where('id_cabang', $cabang->id_cabang)->count_all_results('users');
            $cabang->total_guru = $this->db->where('role', 'guru')->where('id_cabang', $cabang->id_cabang)->count_all_results('users');
        }
        
        $data['cabang_list'] = $cabang_list;
        
        // Ambil data keuangan per cabang
        $data['keuangan_per_cabang'] = $this->Keuangan_model->get_summary_per_cabang();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/dashboard', $data);
        $this->load->view('templates/super_admin_footer');
    }

    // ============= USER MANAGEMENT =============
    
    public function user_management() {
        $data['title'] = 'User Management - Aqilla Academics';
        $data['users'] = $this->User_model->get_all_users();
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/user_management', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function user_add() {
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[4]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'role' => $this->input->post('role'),
                'id_cabang' => $this->input->post('id_cabang') ?: null,
                'no_telepon' => $this->input->post('no_telepon'),
                'status' => $this->input->post('status') ?: 1
            );
            
            if ($this->User_model->insert_user($data)) {
                $response = array('status' => 'success', 'message' => 'User berhasil ditambahkan');
            } else {
                $response = array('status' => 'error', 'message' => 'Gagal menambahkan user');
            }
        }
        
        echo json_encode($response);
    }

    public function user_edit($id) {
        $user = $this->User_model->get_user_by_id($id);
        
        if (!$user) {
            show_404();
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        
        // Cek unique username dan email
        if ($this->input->post('username') != $user->username) {
            $this->form_validation->set_rules('username', 'Username', 'is_unique[users.username]');
        }
        if ($this->input->post('email') != $user->email) {
            $this->form_validation->set_rules('email', 'Email', 'is_unique[users.email]');
        }
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'role' => $this->input->post('role'),
                'id_cabang' => $this->input->post('id_cabang') ?: null,
                'no_telepon' => $this->input->post('no_telepon'),
                'status' => $this->input->post('status')
            );
            
            $password = $this->input->post('password');
            if (!empty($password)) {
                $data['password'] = $password;
            }
            
            if ($this->User_model->update_user($id, $data)) {
                $response = array('status' => 'success', 'message' => 'User berhasil diupdate');
            } else {
                $response = array('status' => 'error', 'message' => 'Gagal mengupdate user');
            }
        }
        
        echo json_encode($response);
    }

    public function user_delete($id) {
        // Cek jangan sampai menghapus sendiri
        if ($id == $this->session->userdata('id_user')) {
            echo json_encode(array('status' => 'error', 'message' => 'Tidak bisa menghapus akun sendiri'));
            return;
        }
        
        if ($this->User_model->delete_user($id)) {
            echo json_encode(array('status' => 'success', 'message' => 'User berhasil dihapus'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus user'));
        }
    }

    public function get_user($id) {
        $user = $this->User_model->get_user_by_id($id);
        if ($user) {
            echo json_encode(array('status' => 'success', 'data' => $user));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'User tidak ditemukan'));
        }
    }

    // ============= CABANG MANAGEMENT =============
    
    public function tambah_cabang() {
        $data['title'] = 'Tambah Cabang - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all();
        $data['kode_otomatis'] = $this->Cabang_model->get_kode_otomatis();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/tambah_cabang', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function cabang_add() {
        $this->form_validation->set_rules('kode_cabang', 'Kode Cabang', 'required|is_unique[cabang.kode_cabang]');
        $this->form_validation->set_rules('nama_cabang', 'Nama Cabang', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $data = array(
                'kode_cabang' => $this->input->post('kode_cabang'),
                'nama_cabang' => $this->input->post('nama_cabang'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'status' => $this->input->post('status') ?: 1
            );
            
            if ($this->Cabang_model->insert($data)) {
                $response = array('status' => 'success', 'message' => 'Cabang berhasil ditambahkan');
            } else {
                $response = array('status' => 'error', 'message' => 'Gagal menambahkan cabang');
            }
        }
        
        echo json_encode($response);
    }

    public function cabang_edit($id) {
        $cabang = $this->Cabang_model->get_by_id($id);
        
        if (!$cabang) {
            show_404();
        }
        
        $this->form_validation->set_rules('nama_cabang', 'Nama Cabang', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        
        // Cek unique kode cabang
        if ($this->input->post('kode_cabang') != $cabang->kode_cabang) {
            $this->form_validation->set_rules('kode_cabang', 'Kode Cabang', 'required|is_unique[cabang.kode_cabang]');
        }
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $data = array(
                'kode_cabang' => $this->input->post('kode_cabang'),
                'nama_cabang' => $this->input->post('nama_cabang'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'status' => $this->input->post('status')
            );
            
            if ($this->Cabang_model->update($id, $data)) {
                $response = array('status' => 'success', 'message' => 'Cabang berhasil diupdate');
            } else {
                $response = array('status' => 'error', 'message' => 'Gagal mengupdate cabang');
            }
        }
        
        echo json_encode($response);
    }

    public function cabang_delete($id) {
        if ($this->Cabang_model->delete($id)) {
            echo json_encode(array('status' => 'success', 'message' => 'Cabang berhasil dihapus'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus cabang (masih memiliki data user)'));
        }
    }

    public function get_cabang($id) {
        $cabang = $this->Cabang_model->get_by_id($id);
        if ($cabang) {
            echo json_encode(array('status' => 'success', 'data' => $cabang));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Cabang tidak ditemukan'));
        }
    }

    // ============= LAPORAN KEUANGAN =============

    public function laporan_keuangan() {
        $data['title'] = 'Laporan Keuangan - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        $data['tahun'] = date('Y');
        
        // Get filter parameters
        $id_cabang = $this->input->get('cabang') ?: null;
        $periode = $this->input->get('periode') ?: '';
        $tanggal_mulai = $this->input->get('tanggal_mulai') ?: '';
        $tanggal_selesai = $this->input->get('tanggal_selesai') ?: '';
        $search = $this->input->get('search') ?: '';
        $kategori = $this->input->get('kategori') ?: '';
        
        $filter = [
            'periode' => $periode,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'search' => $search,
            'kategori' => $kategori
        ];
        
        // Get data
        $data['pemasukan'] = $this->Keuangan_model->get_all_pemasukan($id_cabang, $filter);
        $data['pengeluaran'] = $this->Keuangan_model->get_all_pengeluaran($id_cabang, $filter);
        $data['summary'] = $this->Keuangan_model->get_summary($id_cabang, $filter);
        $data['chart_data'] = $this->Keuangan_model->get_chart_data($id_cabang, date('Y'));
        $data['selected_cabang'] = $id_cabang;
        $data['filter'] = $filter;
        
        // Get categories for filter
        $data['kategori_pemasukan'] = $this->Keuangan_model->get_kategori_pemasukan();
        $data['kategori_pengeluaran'] = $this->Keuangan_model->get_kategori_pengeluaran();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/laporan_keuangan', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function pemasukan_add() {
        $data = array(
            'id_cabang' => $this->input->post('id_cabang'),
            'tanggal' => $this->input->post('tanggal'),
            'nama_anak' => $this->input->post('nama_anak'),
            'jumlah' => str_replace(',', '', $this->input->post('jumlah')),
            'metode_pembayaran' => $this->input->post('metode_pembayaran'),
            'rincian' => $this->input->post('rincian'),
            'kategori' => $this->input->post('kategori'),
            'status' => $this->input->post('status'),
            'created_by' => $this->session->userdata('id_user')
        );
        
        if ($this->Keuangan_model->insert_pemasukan($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pemasukan berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan data']);
        }
    }

    public function pemasukan_edit($id) {
        $data = array(
            'tanggal' => $this->input->post('tanggal'),
            'nama_anak' => $this->input->post('nama_anak'),
            'jumlah' => str_replace(',', '', $this->input->post('jumlah')),
            'metode_pembayaran' => $this->input->post('metode_pembayaran'),
            'rincian' => $this->input->post('rincian'),
            'kategori' => $this->input->post('kategori'),
            'status' => $this->input->post('status')
        );
        
        if ($this->Keuangan_model->update_pemasukan($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pemasukan berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data']);
        }
    }

    public function pemasukan_delete($id) {
        if ($this->Keuangan_model->delete_pemasukan($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pemasukan berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
        }
    }

    public function get_pemasukan($id) {
        $data = $this->Keuangan_model->get_pemasukan_by_id($id);
        if ($data) {
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    public function pengeluaran_add() {
        $data = array(
            'id_cabang' => $this->input->post('id_cabang'),
            'tanggal' => $this->input->post('tanggal'),
            'keterangan' => $this->input->post('keterangan'),
            'jumlah' => str_replace(',', '', $this->input->post('jumlah')),
            'metode' => $this->input->post('metode'),
            'kategori' => $this->input->post('kategori'),
            'created_by' => $this->session->userdata('id_user')
        );
        
        if ($this->Keuangan_model->insert_pengeluaran($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pengeluaran berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan data']);
        }
    }

    public function pengeluaran_edit($id) {
        $data = array(
            'tanggal' => $this->input->post('tanggal'),
            'keterangan' => $this->input->post('keterangan'),
            'jumlah' => str_replace(',', '', $this->input->post('jumlah')),
            'metode' => $this->input->post('metode'),
            'kategori' => $this->input->post('kategori')
        );
        
        if ($this->Keuangan_model->update_pengeluaran($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pengeluaran berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data']);
        }
    }

    public function pengeluaran_delete($id) {
        if ($this->Keuangan_model->delete_pengeluaran($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Data pengeluaran berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
        }
    }

    public function get_pengeluaran($id) {
        $data = $this->Keuangan_model->get_pengeluaran_by_id($id);
        if ($data) {
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    // ============= BANK SOAL =============
    
    public function bank_soal() {
        $data['title'] = 'Bank Soal - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        $id_cabang = $this->input->get('cabang') ?: null;
        $filter = [
            'mata_pelajaran' => $this->input->get('mata_pelajaran') ?: '',
            'kelas' => $this->input->get('kelas') ?: '',
            'search' => $this->input->get('search') ?: ''
        ];
        
        $data['soal_list'] = $this->Ujian_model->get_all_soal($id_cabang, $filter);
        $data['mata_pelajaran'] = $this->Ujian_model->get_mata_pelajaran($id_cabang);
        $data['kelas_list'] = $this->Ujian_model->get_kelas($id_cabang);
        $data['selected_cabang'] = $id_cabang;
        $data['filter'] = $filter;
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/bank_soal', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function soal_add() {
        // Get guru_id from user
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        $id_guru = $guru ? $guru->id_guru : 1;
        
        $data = array(
            'id_guru' => $id_guru,
            'id_cabang' => $this->input->post('id_cabang'),
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'kelas' => $this->input->post('kelas'),
            'pertanyaan' => $this->input->post('pertanyaan'),
            'pilihan_a' => $this->input->post('pilihan_a'),
            'pilihan_b' => $this->input->post('pilihan_b'),
            'pilihan_c' => $this->input->post('pilihan_c'),
            'pilihan_d' => $this->input->post('pilihan_d'),
            'pilihan_e' => $this->input->post('pilihan_e'),
            'jawaban_benar' => $this->input->post('jawaban_benar'),
            'bobot_nilai' => $this->input->post('bobot_nilai') ?: 1
        );
        
        if ($this->Ujian_model->insert_soal($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Soal berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan soal']);
        }
    }

    public function soal_edit($id) {
        $data = array(
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'kelas' => $this->input->post('kelas'),
            'pertanyaan' => $this->input->post('pertanyaan'),
            'pilihan_a' => $this->input->post('pilihan_a'),
            'pilihan_b' => $this->input->post('pilihan_b'),
            'pilihan_c' => $this->input->post('pilihan_c'),
            'pilihan_d' => $this->input->post('pilihan_d'),
            'pilihan_e' => $this->input->post('pilihan_e'),
            'jawaban_benar' => $this->input->post('jawaban_benar'),
            'bobot_nilai' => $this->input->post('bobot_nilai') ?: 1
        );
        
        if ($this->Ujian_model->update_soal($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Soal berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate soal']);
        }
    }

    public function soal_delete($id) {
        if ($this->Ujian_model->delete_soal($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Soal berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus soal (sedang digunakan di ujian)']);
        }
    }

    public function get_soal($id) {
        $soal = $this->Ujian_model->get_soal_by_id($id);
        if ($soal) {
            echo json_encode(['status' => 'success', 'data' => $soal]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Soal tidak ditemukan']);
        }
    }

    // ============= MANAJEMEN UJIAN =============

    public function daftar_ujian() {
        $data['title'] = 'Daftar Ujian - Aqilla Academics';
        $data['ujian_list'] = $this->Ujian_model->get_all_ujian();
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/daftar_ujian', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function ujian_add() {
        $data = array(
            'id_guru' => $this->input->post('id_guru'),
            'id_cabang' => $this->input->post('id_cabang'),
            'nama_ujian' => $this->input->post('nama_ujian'),
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'kelas' => $this->input->post('kelas'),
            'durasi' => $this->input->post('durasi'),
            'tanggal_mulai' => $this->input->post('tanggal_mulai') . ' ' . $this->input->post('jam_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai') . ' ' . $this->input->post('jam_selesai'),
            'status' => $this->input->post('status')
        );
        
        if ($this->Ujian_model->insert_ujian($data)) {
            $id_ujian = $this->db->insert_id();
            echo json_encode(['status' => 'success', 'message' => 'Ujian berhasil dibuat', 'id_ujian' => $id_ujian]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal membuat ujian']);
        }
    }

    public function ujian_edit($id) {
        $data = array(
            'nama_ujian' => $this->input->post('nama_ujian'),
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'kelas' => $this->input->post('kelas'),
            'durasi' => $this->input->post('durasi'),
            'tanggal_mulai' => $this->input->post('tanggal_mulai') . ' ' . $this->input->post('jam_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai') . ' ' . $this->input->post('jam_selesai'),
            'status' => $this->input->post('status')
        );
        
        if ($this->Ujian_model->update_ujian($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Ujian berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate ujian']);
        }
    }

    public function ujian_delete($id) {
        if ($this->Ujian_model->delete_ujian($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Ujian berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus ujian']);
        }
    }

    public function get_ujian($id) {
        $ujian = $this->Ujian_model->get_ujian_by_id($id);
        if ($ujian) {
            echo json_encode(['status' => 'success', 'data' => $ujian]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Ujian tidak ditemukan']);
        }
    }

    // ============= KELOLA SOAL UJIAN =============

    public function kelola_soal_ujian($id_ujian) {
        $data['title'] = 'Kelola Soal Ujian - Aqilla Academics';
        $data['ujian'] = $this->Ujian_model->get_ujian_by_id($id_ujian);
        $data['soal_terpilih'] = $this->Ujian_model->get_soal_ujian($id_ujian);
        $data['soal_tersedia'] = $this->Ujian_model->get_all_soal($data['ujian']->id_cabang);
        $data['id_ujian'] = $id_ujian;
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/kelola_soal_ujian', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function tambah_soal_ke_ujian() {
        $id_ujian = $this->input->post('id_ujian');
        $id_soal = $this->input->post('id_soal');
        
        if ($this->Ujian_model->add_soal_to_ujian($id_ujian, $id_soal)) {
            // Update jumlah soal di ujian
            $jumlah = $this->Ujian_model->count_soal_ujian($id_ujian);
            $this->db->where('id_ujian', $id_ujian);
            $this->db->update('ujian', ['jumlah_soal' => $jumlah]);
            
            echo json_encode(['status' => 'success', 'message' => 'Soal berhasil ditambahkan ke ujian']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan soal']);
        }
    }

    public function hapus_soal_dari_ujian() {
        $id_ujian = $this->input->post('id_ujian');
        $id_soal = $this->input->post('id_soal');
        
        if ($this->Ujian_model->remove_soal_from_ujian($id_ujian, $id_soal)) {
            $jumlah = $this->Ujian_model->count_soal_ujian($id_ujian);
            $this->db->where('id_ujian', $id_ujian);
            $this->db->update('ujian', ['jumlah_soal' => $jumlah]);
            
            echo json_encode(['status' => 'success', 'message' => 'Soal berhasil dihapus dari ujian']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus soal']);
        }
    }

    // ============= HASIL UJIAN & RANKING =============

    public function hasil_ujian() {
        $data['title'] = 'Hasil Ujian - Aqilla Academics';
        $data['rekap'] = $this->Ujian_model->get_rekap_ujian();
        $data['ujian_list'] = $this->Ujian_model->get_all_ujian();
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/hasil_ujian', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function detail_hasil_ujian($id_ujian) {
        $data['title'] = 'Detail Hasil Ujian - Aqilla Academics';
        $data['ujian'] = $this->Ujian_model->get_ujian_by_id($id_ujian);
        $data['ranking'] = $this->Ujian_model->get_ranking_ujian($id_ujian);
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/detail_hasil_ujian', $data);
        $this->load->view('templates/super_admin_footer');
    }

       public function export_ranking_pdf($id_ujian) {
        $this->load->library('pdf');
        
        $data['ujian'] = $this->Ujian_model->get_ujian_by_id($id_ujian);
        $data['ranking'] = $this->Ujian_model->get_ranking_ujian($id_ujian);
        
        $html = $this->load->view('super_admin/pdf_ranking', $data, true);
        
        $filename = "Ranking_" . str_replace(' ', '_', $data['ujian']->nama_ujian) . "_" . date('Ymd_His');
        
        // Gunakan method generate
        $this->pdf->generate($html, $filename, 'A4', 'portrait', true);
    }

    // ============= ABSENSI =============

    public function absen() {
        $data['title'] = 'Absensi Guru & Siswa - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        // Get filter parameters
        $id_cabang = $this->input->get('cabang') ?: null;
        $filter = [
            'tanggal' => $this->input->get('tanggal') ?: date('Y-m-d'),
            'bulan' => $this->input->get('bulan') ?: date('m'),
            'tahun' => $this->input->get('tahun') ?: date('Y'),
            'kelas' => $this->input->get('kelas') ?: '',
            'status' => $this->input->get('status') ?: ''
        ];
        
        $data['absen_guru'] = $this->Absensi_model->get_absen_guru($id_cabang, $filter);
        $data['absen_siswa'] = $this->Absensi_model->get_absen_siswa($id_cabang, $filter);
        $data['filter'] = $filter;
        $data['selected_cabang'] = $id_cabang;
        
        // Get daftar kelas
        $this->db->distinct();
        $this->db->select('kelas');
        $this->db->from('siswa');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $data['kelas_list'] = array_column($this->db->get()->result(), 'kelas');
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/absen', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function absen_guru_add() {
        $data = array(
            'id_guru' => $this->input->post('id_guru'),
            'tanggal' => $this->input->post('tanggal'),
            'jam_masuk' => $this->input->post('jam_masuk'),
            'jam_pulang' => $this->input->post('jam_pulang'),
            'status' => $this->input->post('status'),
            'keterangan' => $this->input->post('keterangan')
        );
        
        if ($this->Absensi_model->insert_absen_guru($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen guru berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan absen']);
        }
    }

    public function absen_guru_edit($id) {
        $data = array(
            'jam_masuk' => $this->input->post('jam_masuk'),
            'jam_pulang' => $this->input->post('jam_pulang'),
            'status' => $this->input->post('status'),
            'keterangan' => $this->input->post('keterangan')
        );
        
        if ($this->Absensi_model->update_absen_guru($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen guru berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate absen']);
        }
    }

    public function absen_guru_delete($id) {
        if ($this->Absensi_model->delete_absen_guru($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen guru berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus absen']);
        }
    }

    public function absen_siswa_add() {
        $data = array(
            'id_siswa' => $this->input->post('id_siswa'),
            'tanggal' => $this->input->post('tanggal'),
            'jam_masuk' => $this->input->post('jam_masuk'),
            'status' => $this->input->post('status'),
            'keterangan' => $this->input->post('keterangan')
        );
        
        if ($this->Absensi_model->insert_absen_siswa($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen siswa berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan absen']);
        }
    }

    public function absen_siswa_edit($id) {
        $data = array(
            'jam_masuk' => $this->input->post('jam_masuk'),
            'status' => $this->input->post('status'),
            'keterangan' => $this->input->post('keterangan')
        );
        
        if ($this->Absensi_model->update_absen_siswa($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen siswa berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate absen']);
        }
    }

    public function absen_siswa_delete($id) {
        if ($this->Absensi_model->delete_absen_siswa($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Absen siswa berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus absen']);
        }
    }

    public function get_guru_list() {
        $id_cabang = $this->input->get('cabang');
        $this->db->select('g.id_guru, u.nama_lengkap, u.username');
        $this->db->from('guru g');
        $this->db->join('users u', 'u.id_user = g.id_user');
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    public function get_siswa_list() {
        $id_cabang = $this->input->get('cabang');
        $kelas = $this->input->get('kelas');
        
        $this->db->select('s.id_siswa, u.nama_lengkap, u.username, s.nis, s.kelas');
        $this->db->from('siswa s');
        $this->db->join('users u', 'u.id_user = s.id_user');
        if ($id_cabang) {
            $this->db->where('s.id_cabang', $id_cabang);
        }
        if ($kelas) {
            $this->db->where('s.kelas', $kelas);
        }
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    // ============= DATA AKADEMIK =============

    public function data_akademik() {
        $data['title'] = 'Data Akademik - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        // Get filter parameters
        $id_cabang = $this->input->get('cabang') ?: null;
        $kelas = $this->input->get('kelas') ?: '';
        
        // Get data siswa
        $this->db->select('s.*, u.nama_lengkap, u.email, u.no_telepon, c.nama_cabang');
        $this->db->from('siswa s');
        $this->db->join('users u', 'u.id_user = s.id_user');
        $this->db->join('cabang c', 'c.id_cabang = s.id_cabang');
        
        if ($id_cabang) {
            $this->db->where('s.id_cabang', $id_cabang);
        }
        if ($kelas) {
            $this->db->where('s.kelas', $kelas);
        }
        
        $data['siswa_list'] = $this->db->get()->result();
        
        // Get data guru
        $this->db->select('g.*, u.nama_lengkap, u.email, u.no_telepon, c.nama_cabang');
        $this->db->from('guru g');
        $this->db->join('users u', 'u.id_user = g.id_user');
        $this->db->join('cabang c', 'c.id_cabang = g.id_cabang');
        
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        
        $data['guru_list'] = $this->db->get()->result();
        
        // Get daftar kelas unik
        $this->db->distinct();
        $this->db->select('kelas');
        $this->db->from('siswa');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $data['kelas_list'] = array_column($this->db->get()->result(), 'kelas');
        
        $data['selected_cabang'] = $id_cabang;
        $data['selected_kelas'] = $kelas;
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/data_akademik', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function siswa_add() {
        $this->form_validation->set_rules('nis', 'NIS', 'required|is_unique[siswa.nis]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('id_cabang', 'Cabang', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }
        
        // Buat user baru untuk siswa
        $username = $this->input->post('nis');
        $password = 'siswa123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $user_data = array(
            'username' => $username,
            'email' => $this->input->post('email'),
            'password' => $hashed_password,
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'role' => 'siswa',
            'id_cabang' => $this->input->post('id_cabang'),
            'no_telepon' => $this->input->post('no_telepon'),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('users', $user_data);
        $id_user = $this->db->insert_id();
        
        // Insert data siswa
        $siswa_data = array(
            'id_user' => $id_user,
            'id_cabang' => $this->input->post('id_cabang'),
            'nis' => $this->input->post('nis'),
            'kelas' => $this->input->post('kelas'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'alamat' => $this->input->post('alamat'),
            'nama_orang_tua' => $this->input->post('nama_orang_tua'),
            'no_telepon_orang_tua' => $this->input->post('no_telepon_orang_tua')
        );
        
        if ($this->db->insert('siswa', $siswa_data)) {
            echo json_encode(['status' => 'success', 'message' => 'Siswa berhasil ditambahkan', 'password' => $password]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan siswa']);
        }
    }

    public function siswa_edit($id) {
        $siswa = $this->db->get_where('siswa', ['id_siswa' => $id])->row();
        if (!$siswa) {
            echo json_encode(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
            return;
        }
        
        // Update data siswa
        $siswa_data = array(
            'kelas' => $this->input->post('kelas'),
            'alamat' => $this->input->post('alamat'),
            'no_telepon_orang_tua' => $this->input->post('no_telepon_orang_tua'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'nama_orang_tua' => $this->input->post('nama_orang_tua')
        );
        
        $this->db->where('id_siswa', $id);
        $siswa_update = $this->db->update('siswa', $siswa_data);
        
        // Update data user
        $user_data = array(
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'email' => $this->input->post('email'),
            'no_telepon' => $this->input->post('no_telepon')
        );
        
        $this->db->where('id_user', $siswa->id_user);
        $user_update = $this->db->update('users', $user_data);
        
        if ($siswa_update || $user_update) {
            echo json_encode(['status' => 'success', 'message' => 'Data siswa berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate siswa']);
        }
    }

    public function siswa_delete($id) {
        $siswa = $this->db->get_where('siswa', ['id_siswa' => $id])->row();
        if ($siswa) {
            // Hapus user terkait
            $this->db->where('id_user', $siswa->id_user);
            $this->db->delete('users');
            
            $this->db->where('id_siswa', $id);
            $this->db->delete('siswa');
            
            echo json_encode(['status' => 'success', 'message' => 'Siswa berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }
    }

    public function get_siswa($id) {
        $siswa = $this->db->select('s.*, u.nama_lengkap, u.email, u.no_telepon')
            ->from('siswa s')
            ->join('users u', 'u.id_user = s.id_user')
            ->where('s.id_siswa', $id)
            ->get()
            ->row();
        
        if ($siswa) {
            echo json_encode(['status' => 'success', 'data' => $siswa]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }
    }

    // ============= MANAJEMEN GURU =============

    public function guru_add() {
        $this->form_validation->set_rules('nip', 'NIP', 'required|is_unique[guru.nip]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('mata_pelajaran', 'Mata Pelajaran', 'required');
        $this->form_validation->set_rules('id_cabang', 'Cabang', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }
        
        // Buat user baru untuk guru
        $username = $this->input->post('nip');
        $password = 'guru123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $user_data = array(
            'username' => $username,
            'email' => $this->input->post('email'),
            'password' => $hashed_password,
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'role' => 'guru',
            'id_cabang' => $this->input->post('id_cabang'),
            'no_telepon' => $this->input->post('no_telepon'),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('users', $user_data);
        $id_user = $this->db->insert_id();
        
        // Insert data guru
        $guru_data = array(
            'id_user' => $id_user,
            'id_cabang' => $this->input->post('id_cabang'),
            'nip' => $this->input->post('nip'),
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir')
        );
        
        if ($this->db->insert('guru', $guru_data)) {
            echo json_encode(['status' => 'success', 'message' => 'Guru berhasil ditambahkan', 'password' => $password]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan guru']);
        }
    }

    public function guru_edit($id) {
        $guru = $this->db->get_where('guru', ['id_guru' => $id])->row();
        if (!$guru) {
            echo json_encode(['status' => 'error', 'message' => 'Guru tidak ditemukan']);
            return;
        }
        
        // Update data guru
        $guru_data = array(
            'mata_pelajaran' => $this->input->post('mata_pelajaran'),
            'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir')
        );
        
        $this->db->where('id_guru', $id);
        $guru_update = $this->db->update('guru', $guru_data);
        
        // Update data user
        $user_data = array(
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'email' => $this->input->post('email'),
            'no_telepon' => $this->input->post('no_telepon')
        );
        
        // Jika ada password baru
        $password = $this->input->post('password');
        if (!empty($password)) {
            $user_data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $this->db->where('id_user', $guru->id_user);
        $user_update = $this->db->update('users', $user_data);
        
        if ($guru_update || $user_update) {
            echo json_encode(['status' => 'success', 'message' => 'Data guru berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate guru']);
        }
    }

    public function guru_delete($id) {
        $guru = $this->db->get_where('guru', ['id_guru' => $id])->row();
        if ($guru) {
            // Hapus user terkait
            $this->db->where('id_user', $guru->id_user);
            $this->db->delete('users');
            
            $this->db->where('id_guru', $id);
            $this->db->delete('guru');
            
            echo json_encode(['status' => 'success', 'message' => 'Guru berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Guru tidak ditemukan']);
        }
    }

    public function get_guru($id) {
        $guru = $this->db->select('g.*, u.nama_lengkap, u.email, u.no_telepon')
            ->from('guru g')
            ->join('users u', 'u.id_user = g.id_user')
            ->where('g.id_guru', $id)
            ->get()
            ->row();
        
        if ($guru) {
            echo json_encode(['status' => 'success', 'data' => $guru]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Guru tidak ditemukan']);
        }
    }

    // ============= RELASI GURU & SISWA =============

    public function relasi() {
        $data['title'] = 'Relasi Guru & Siswa - Aqilla Academics';
        $data['cabang_list'] = $this->Cabang_model->get_all_active();
        
        $id_cabang = $this->input->get('cabang') ?: null;
        $kelas = $this->input->get('kelas') ?: '';
        
        // Get daftar guru
        $this->db->select('g.id_guru, u.nama_lengkap, g.mata_pelajaran, g.id_cabang');
        $this->db->from('guru g');
        $this->db->join('users u', 'u.id_user = g.id_user');
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        $data['guru_list'] = $this->db->get()->result();
        
        // Get daftar siswa per kelas
        $this->db->select('s.id_siswa, u.nama_lengkap, s.nis, s.kelas, s.id_cabang');
        $this->db->from('siswa s');
        $this->db->join('users u', 'u.id_user = s.id_user');
        if ($id_cabang) {
            $this->db->where('s.id_cabang', $id_cabang);
        }
        if ($kelas) {
            $this->db->where('s.kelas', $kelas);
        }
        $data['siswa_list'] = $this->db->get()->result();
        
        // Get daftar kelas
        $this->db->distinct();
        $this->db->select('kelas');
        $this->db->from('siswa');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $data['kelas_list'] = array_column($this->db->get()->result(), 'kelas');
        
        // Get relasi yang sudah ada
        $this->db->select('r.*, 
                          gu.nama_lengkap as guru_nama, 
                          g.mata_pelajaran,
                          su.nama_lengkap as siswa_nama,
                          s.nis, 
                          s.kelas')
            ->from('relasi_guru_siswa r')
            ->join('guru g', 'g.id_guru = r.id_guru')
            ->join('users gu', 'gu.id_user = g.id_user')
            ->join('siswa s', 's.id_siswa = r.id_siswa')
            ->join('users su', 'su.id_user = s.id_user');
        
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        
        $this->db->order_by('gu.nama_lengkap', 'ASC');
        $query = $this->db->get();
        $data['relasi_list'] = $query->result();
        
        $data['selected_cabang'] = $id_cabang;
        $data['selected_kelas'] = $kelas;
        
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/relasi', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function relasi_add() {
        $id_guru = $this->input->post('id_guru');
        $id_siswa = $this->input->post('id_siswa');
        
        // Cek apakah relasi sudah ada
        $this->db->where('id_guru', $id_guru);
        $this->db->where('id_siswa', $id_siswa);
        $exists = $this->db->get('relasi_guru_siswa')->num_rows();
        
        if ($exists > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Relasi sudah ada!']);
            return;
        }
        
        $data = array(
            'id_guru' => $id_guru,
            'id_siswa' => $id_siswa,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        if ($this->db->insert('relasi_guru_siswa', $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Relasi berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan relasi']);
        }
    }
    
    public function relasi_delete($id) {
        $this->db->where('id_relasi', $id);
        if ($this->db->delete('relasi_guru_siswa')) {
            echo json_encode(['status' => 'success', 'message' => 'Relasi berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus relasi']);
        }
    }
    
    public function get_relasi_by_guru($id_guru) {
        $this->db->select('s.id_siswa, u.nama_lengkap as siswa_nama, s.nis, s.kelas')
            ->from('relasi_guru_siswa r')
            ->join('siswa s', 's.id_siswa = r.id_siswa')
            ->join('users u', 'u.id_user = s.id_user')
            ->where('r.id_guru', $id_guru);
        $query = $this->db->get();
        echo json_encode(['status' => 'success', 'data' => $query->result()]);
    }
    
    public function get_relasi_by_siswa($id_siswa) {
        $this->db->select('g.id_guru, u.nama_lengkap as guru_nama, g.mata_pelajaran')
            ->from('relasi_guru_siswa r')
            ->join('guru g', 'g.id_guru = r.id_guru')
            ->join('users u', 'u.id_user = g.id_user')
            ->where('r.id_siswa', $id_siswa);
        $query = $this->db->get();
        echo json_encode(['status' => 'success', 'data' => $query->result()]);
    }

    // ============= SETTINGS =============

    public function settings() {
        $data['title'] = 'Settings - Aqilla Academics';
        $this->load->view('templates/super_admin_header', $data);
        $this->load->view('super_admin/settings', $data);
        $this->load->view('templates/super_admin_footer');
    }

    public function update_profile() {
        $id_user = $this->session->userdata('id_user');
        
        $data = array(
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id_user', $id_user);
        if ($this->db->update('users', $data)) {
            // Update session
            $this->session->set_userdata('nama_lengkap', $data['nama_lengkap']);
            $this->session->set_userdata('username', $data['username']);
            
            echo json_encode(['status' => 'success', 'message' => 'Profil berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate profil']);
        }
    }

    public function change_password() {
        $id_user = $this->session->userdata('id_user');
        $old_password = $this->input->post('old_password');
        $new_password = $this->input->post('new_password');
        
        // Get user current password
        $user = $this->db->get_where('users', ['id_user' => $id_user])->row();
        
        if (!$user || !password_verify($old_password, $user->password)) {
            echo json_encode(['status' => 'error', 'message' => 'Password lama salah!']);
            return;
        }
        
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $this->db->where('id_user', $id_user);
        if ($this->db->update('users', ['password' => $hashed_password])) {
            echo json_encode(['status' => 'success', 'message' => 'Password berhasil diubah']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengubah password']);
        }
    }

    public function backup_database() {
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
        
        $prefs = array(
            'format'      => 'zip',
            'filename'    => 'aqilla_backup_' . date('Ymd_His') . '.sql'
        );
        
        $backup = $this->dbutil->backup($prefs);
        $backup_name = 'aqilla_backup_' . date('Ymd_His') . '.zip';
        
        force_download($backup_name, $backup);
    }

    public function restore_database() {
        if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] != 0) {
            echo json_encode(['status' => 'error', 'message' => 'File tidak valid']);
            return;
        }
        
        $file = $_FILES['backup_file']['tmp_name'];
        $file_content = file_get_contents($file);
        
        // Check if file is zip
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file);
        finfo_close($finfo);
        
        $is_zip = ($mime_type == 'application/zip');
        
        if ($is_zip) {
            // Extract zip
            $zip = new ZipArchive();
            $temp_dir = sys_get_temp_dir() . '/aqilla_restore_' . time();
            if (!is_dir($temp_dir)) {
                mkdir($temp_dir, 0777, true);
            }
            
            if ($zip->open($file) === TRUE) {
                $zip->extractTo($temp_dir);
                $zip->close();
                
                // Find sql file
                $sql_files = glob($temp_dir . '/*.sql');
                if (!empty($sql_files)) {
                    $sql_content = file_get_contents($sql_files[0]);
                    $this->execute_sql($sql_content);
                }
                
                // Clean up
                array_map('unlink', glob($temp_dir . '/*'));
                rmdir($temp_dir);
                
                echo json_encode(['status' => 'success', 'message' => 'Restore data berhasil']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal membaca file backup']);
            }
        } else {
            // Direct SQL file
            $this->execute_sql($file_content);
            echo json_encode(['status' => 'success', 'message' => 'Restore data berhasil']);
        }
    }

    private function execute_sql($sql) {
        // Remove comments
        $sql = preg_replace('/^--.*$/m', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
        
        // Split queries
        $queries = explode(';', $sql);
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                $this->db->query($query);
            }
        }
    }

    public function save_settings() {
        $settings = json_decode(file_get_contents('php://input'), true);
        
        // Save settings to config file
        $config_path = APPPATH . 'config/custom_settings.php';
        $content = "<?php\n";
        $content .= "defined('BASEPATH') OR exit('No direct script access allowed');\n\n";
        $content .= "\$config['app_name'] = '" . addslashes($settings['app_name']) . "';\n";
        $content .= "\$config['timezone'] = '" . addslashes($settings['timezone']) . "';\n";
        $content .= "\$config['date_format'] = '" . addslashes($settings['date_format']) . "';\n";
        
        if (file_put_contents($config_path, $content)) {
            // Set timezone
            date_default_timezone_set($settings['timezone']);
            
            echo json_encode(['status' => 'success', 'message' => 'Pengaturan berhasil disimpan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan pengaturan']);
        }
    }

    // ============= EXPORT EXCEL =============

    public function export_excel($tipe) {
        $id_cabang = $this->input->get('cabang') ?: null;
        $filter = [
            'periode' => $this->input->get('periode') ?: '',
            'tanggal_mulai' => $this->input->get('tanggal_mulai') ?: '',
            'tanggal_selesai' => $this->input->get('tanggal_selesai') ?: '',
            'search' => $this->input->get('search') ?: '',
            'kategori' => $this->input->get('kategori') ?: ''
        ];
        
        if ($tipe == 'pemasukan') {
            $data = $this->Keuangan_model->get_all_pemasukan($id_cabang, $filter);
            $this->export_pemasukan_excel($data, $filter, $id_cabang);
        } else {
            $data = $this->Keuangan_model->get_all_pengeluaran($id_cabang, $filter);
            $this->export_pengeluaran_excel($data, $filter, $id_cabang);
        }
    }

    private function export_pemasukan_excel($data, $filter, $id_cabang) {
        $filename = "pemasukan_" . date('Ymd_His') . ".xls";
        
        // Get nama cabang
        $nama_cabang = 'Semua Cabang';
        if ($id_cabang) {
            $cabang = $this->Cabang_model->get_by_id($id_cabang);
            $nama_cabang = $cabang->nama_cabang;
        }
        
        $html = '<html><head>
        <meta charset="UTF-8">
        <title>Laporan Pemasukan</title>
        <style>
            th { background-color: #4CAF50; color: white; border: 1px solid #ddd; padding: 8px; }
            td { border: 1px solid #ddd; padding: 8px; }
            .header { text-align: center; margin-bottom: 20px; }
            .title { font-size: 18px; font-weight: bold; }
        </style>
        </head><body>';
        
        $html .= '<div class="header">';
        $html .= '<h2 class="title">Laporan Pemasukan</h2>';
        $html .= '<p>Aqilla Academics</p>';
        $html .= '<p>Cabang: ' . $nama_cabang . '</p>';
        $html .= '<p>Periode: ';
        if(!empty($filter['tanggal_mulai']) && !empty($filter['tanggal_selesai'])):
            $html .= date('d/m/Y', strtotime($filter['tanggal_mulai'])) . ' s/d ' . date('d/m/Y', strtotime($filter['tanggal_selesai']));
        elseif(!empty($filter['periode'])):
            $html .= ucfirst($filter['periode']) . ' Ini';
        else:
            $html .= 'Semua Periode';
        endif;
        $html .= '</p>';
        $html .= '<p>Tanggal Cetak: ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '</div>';
        
        $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Anak</th>
                    <th>Jumlah</th>
                    <th>Metode Pembayaran</th>
                    <th>Rincian</th>
                    <th>Kategori</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';
        
        if(!empty($data)) {
            $no = 1;
            $total = 0;
            foreach($data as $row) {
                $html .= '<tr>
                    <td>' . $no++ . '</td>
                    <td>' . date('d/m/Y', strtotime($row->tanggal)) . '</td>
                    <td>' . $row->nama_anak . '</td>
                    <td align="right">' . number_format($row->jumlah, 0, ',', '.') . '</td>
                    <td>' . ucfirst($row->metode_pembayaran) . '</td>
                    <td>' . $row->rincian . '</td>
                    <td>' . $row->kategori . '</td>
                    <td>' . ucfirst($row->status) . '</td>
                </tr>';
                $total += $row->jumlah;
            }
            $html .= '<tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="3" align="right">Total</td>
                <td align="right">' . number_format($total, 0, ',', '.') . '</td>
                <td colspan="4"></td>
            </tr>';
        } else {
            $html .= '<tr><td colspan="8" align="center">Tidak ada data pemasukan</td></tr>';
        }
        
        $html .= '</tbody>宪法';
        $html .= '<p align="right">Dicetak: ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '</body></html>';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $html;
    }

    private function export_pengeluaran_excel($data, $filter, $id_cabang) {
        $filename = "pengeluaran_" . date('Ymd_His') . ".xls";
        
        // Get nama cabang
        $nama_cabang = 'Semua Cabang';
        if ($id_cabang) {
            $cabang = $this->Cabang_model->get_by_id($id_cabang);
            $nama_cabang = $cabang->nama_cabang;
        }
        
        $html = '<html><head>
        <meta charset="UTF-8">
        <title>Laporan Pengeluaran</title>
        <style>
            th { background-color: #f44336; color: white; border: 1px solid #ddd; padding: 8px; }
            td { border: 1px solid #ddd; padding: 8px; }
            .header { text-align: center; margin-bottom: 20px; }
            .title { font-size: 18px; font-weight: bold; }
        </style>
        </head><body>';
        
        $html .= '<div class="header">';
        $html .= '<h2 class="title">Laporan Pengeluaran</h2>';
        $html .= '<p>Aqilla Academics</p>';
        $html .= '<p>Cabang: ' . $nama_cabang . '</p>';
        $html .= '<p>Periode: ';
        if(!empty($filter['tanggal_mulai']) && !empty($filter['tanggal_selesai'])):
            $html .= date('d/m/Y', strtotime($filter['tanggal_mulai'])) . ' s/d ' . date('d/m/Y', strtotime($filter['tanggal_selesai']));
        elseif(!empty($filter['periode'])):
            $html .= ucfirst($filter['periode']) . ' Ini';
        else:
            $html .= 'Semua Periode';
        endif;
        $html .= '</p>';
        $html .= '<p>Tanggal Cetak: ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '</div>';
        
        $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>';
        
        if(!empty($data)) {
            $no = 1;
            $total = 0;
            foreach($data as $row) {
                $html .= '<tr>
                    <td>' . $no++ . '</td>
                    <td>' . date('d/m/Y', strtotime($row->tanggal)) . '</td>
                    <td>' . $row->keterangan . '</td>
                    <td align="right">' . number_format($row->jumlah, 0, ',', '.') . '</td>
                    <td>' . ucfirst($row->metode) . '</td>
                    <td>' . $row->kategori . '</td>
                </tr>';
                $total += $row->jumlah;
            }
            $html .= '<tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="3" align="right">Total</td>
                <td align="right">' . number_format($total, 0, ',', '.') . '</td>
                <td colspan="2"></td>
            </tr>';
        } else {
            $html .= '<tr><td colspan="6" align="center">Tidak ada data pengeluaran</td></tr>';
        }
        
        $html .= '</tbody></table>';
        $html .= '<p align="right">Dicetak: ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '</body></html>';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $html;
    }

    // ============= EXPORT PDF =============

        // ============= EXPORT PDF KEUANGAN =============

    public function export_pdf($tipe) {
        $this->load->library('pdf');
        
        $id_cabang = $this->input->get('cabang') ?: null;
        $filter = [
            'periode' => $this->input->get('periode') ?: '',
            'tanggal_mulai' => $this->input->get('tanggal_mulai') ?: '',
            'tanggal_selesai' => $this->input->get('tanggal_selesai') ?: '',
            'search' => $this->input->get('search') ?: '',
            'kategori' => $this->input->get('kategori') ?: ''
        ];
        
        // Get nama cabang
        $nama_cabang = 'Semua Cabang';
        if ($id_cabang) {
            $cabang = $this->Cabang_model->get_by_id($id_cabang);
            $nama_cabang = $cabang->nama_cabang;
        }
        
        if ($tipe == 'pemasukan') {
            $data['data'] = $this->Keuangan_model->get_all_pemasukan($id_cabang, $filter);
            $data['filter'] = $filter;
            $data['nama_cabang'] = $nama_cabang;
            $data['tipe'] = 'pemasukan';
            $html = $this->load->view('super_admin/pdf_keuangan', $data, true);
            $filename = "Laporan_Pemasukan_" . date('Ymd_His');
        } else {
            $data['data'] = $this->Keuangan_model->get_all_pengeluaran($id_cabang, $filter);
            $data['filter'] = $filter;
            $data['nama_cabang'] = $nama_cabang;
            $data['tipe'] = 'pengeluaran';
            $html = $this->load->view('super_admin/pdf_keuangan', $data, true);
            $filename = "Laporan_Pengeluaran_" . date('Ymd_His');
        }
        
        $this->pdf->generate($html, $filename, 'A4', 'landscape', true);
    }
    
}
?>