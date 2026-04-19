<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        if ($this->session->userdata('role') != 'guru') {
            show_error('Akses ditolak! Anda bukan Guru.', 403);
        }
        
        $this->load->model('Ujian_model');
        $this->load->model('Absensi_model');
        $this->load->model('User_model');
        $this->load->helper('form');
        $this->load->helper('file');
        $this->load->library('form_validation');
    }

    // ============= DASHBOARD =============
    
    public function dashboard() {
        $data['title'] = 'Dashboard Guru - Aqilla Academics';
        
        // Get guru data
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        if ($guru) {
            $data['id_guru'] = $guru->id_guru;
            $data['mata_pelajaran'] = $guru->mata_pelajaran;
            $data['nama_lengkap'] = $this->session->userdata('nama_lengkap');
            
            // Statistik
            $data['total_soal'] = $this->db->where('id_guru', $guru->id_guru)->count_all_results('bank_soal');
            $data['total_ujian'] = $this->db->where('id_guru', $guru->id_guru)->count_all_results('ujian');
            $data['total_materi'] = $this->db->where('id_guru', $guru->id_guru)->count_all_results('materi');
            
            // Absen hari ini
            $absen_today = $this->Absensi_model->get_absen_guru_today($guru->id_guru);
            $data['absen_status'] = $absen_today ? $absen_today->status : 'belum_absen';
            
            // Ujian aktif
            $now = date('Y-m-d H:i:s');
            $data['ujian_aktif'] = $this->db->select('u.*')
                ->from('ujian u')
                ->where('u.id_guru', $guru->id_guru)
                ->where('u.status', 'aktif')
                ->where('u.tanggal_mulai <=', $now)
                ->where('u.tanggal_selesai >=', $now)
                ->get()->result();
        }
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/dashboard', $data);
        $this->load->view('templates/guru_footer');
    }

    // ============= MATERI =============
    
    public function materi() {
        $data['title'] = 'Materi Pembelajaran - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        $data['materi_list'] = $this->db->select('m.*, c.nama_cabang')
            ->from('materi m')
            ->join('cabang c', 'c.id_cabang = m.id_cabang')
            ->where('m.id_guru', $guru->id_guru)
            ->order_by('m.created_at', 'DESC')
            ->get()->result();
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/materi', $data);
        $this->load->view('templates/guru_footer');
    }

    public function materi_add() {
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        // Upload file
        $file_name = '';
        if (!empty($_FILES['file_materi']['name'])) {
            $config['upload_path'] = './uploads/materi/';
            $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|jpg|png|mp4';
            $config['max_size'] = 20480; // 20MB
            
            if (!is_dir('./uploads/materi')) {
                mkdir('./uploads/materi', 0777, true);
            }
            
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_materi')) {
                $upload_data = $this->upload->data();
                $file_name = $upload_data['file_name'];
            }
        }
        
        $data = array(
            'id_guru' => $guru->id_guru,
            'id_cabang' => $guru->id_cabang,
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'file_path' => $file_name,
            'link_video' => $this->input->post('link_video'),
            'kelas' => $this->input->post('kelas'),
            'mata_pelajaran' => $this->input->post('mata_pelajaran')
        );
        
        if ($this->db->insert('materi', $data)) {
            $this->session->set_flashdata('success', 'Materi berhasil diupload');
        } else {
            $this->session->set_flashdata('error', 'Gagal upload materi');
        }
        
        redirect('guru/materi');
    }

    public function materi_delete($id) {
        // Get file path first
        $materi = $this->db->get_where('materi', ['id_materi' => $id])->row();
        if ($materi && $materi->file_path) {
            $file_path = './uploads/materi/' . $materi->file_path;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $this->db->where('id_materi', $id);
        $this->db->delete('materi');
        
        $this->session->set_flashdata('success', 'Materi berhasil dihapus');
        redirect('guru/materi');
    }

    // ============= ABSENSI GURU =============
    
    public function absen() {
        $data['title'] = 'Absensi Guru - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        // Cek absen hari ini
        $absen_today = $this->Absensi_model->get_absen_guru_today($guru->id_guru);
        
        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            $status = $this->input->post('status');
            $keterangan = $this->input->post('keterangan');
            
            if ($action == 'masuk') {
                $data_absen = array(
                    'id_guru' => $guru->id_guru,
                    'tanggal' => date('Y-m-d'),
                    'jam_masuk' => date('H:i:s'),
                    'status' => $status,
                    'keterangan' => $keterangan
                );
                $this->Absensi_model->insert_absen_guru($data_absen);
                $this->session->set_flashdata('success', 'Absen masuk berhasil');
            } elseif ($action == 'pulang' && $absen_today) {
                $this->Absensi_model->update_absen_guru($absen_today->id_absen, ['jam_pulang' => date('H:i:s')]);
                $this->session->set_flashdata('success', 'Absen pulang berhasil');
            }
            
            redirect('guru/absen');
        }
        
        $data['absen_today'] = $absen_today;
        $data['riwayat_absen'] = $this->Absensi_model->get_absen_guru($guru->id_cabang, [
            'bulan' => date('m'),
            'tahun' => date('Y')
        ]);
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/absen', $data);
        $this->load->view('templates/guru_footer');
    }

    // ============= HASIL UJIAN =============
    
    public function hasil_ujian() {
        $data['title'] = 'Hasil Ujian - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        $data['rekap_ujian'] = $this->Ujian_model->get_rekap_ujian($guru->id_cabang);
        $data['ujian_list'] = $this->Ujian_model->get_all_ujian($guru->id_cabang);
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/hasil_ujian', $data);
        $this->load->view('templates/guru_footer');
    }
    
    public function detail_hasil_ujian($id_ujian) {
        $data['title'] = 'Detail Hasil Ujian - Aqilla Academics';
        $data['ujian'] = $this->Ujian_model->get_ujian_by_id($id_ujian);
        $data['ranking'] = $this->Ujian_model->get_ranking_ujian($id_ujian);
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/detail_hasil_ujian', $data);
        $this->load->view('templates/guru_footer');
    }

    // ============= BANK SOAL =============
    
    public function bank_soal() {
        $data['title'] = 'Bank Soal - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        $id_cabang = $guru->id_cabang;
        
        $filter = [
            'mata_pelajaran' => $this->input->get('mata_pelajaran') ?: '',
            'kelas' => $this->input->get('kelas') ?: '',
            'search' => $this->input->get('search') ?: ''
        ];
        
        $data['soal_list'] = $this->Ujian_model->get_all_soal($id_cabang, $filter);
        $data['mata_pelajaran'] = $this->Ujian_model->get_mata_pelajaran($id_cabang);
        $data['kelas_list'] = $this->Ujian_model->get_kelas($id_cabang);
        $data['filter'] = $filter;
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/bank_soal', $data);
        $this->load->view('templates/guru_footer');
    }

    public function soal_add() {
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        $data = array(
            'id_guru' => $guru->id_guru,
            'id_cabang' => $guru->id_cabang,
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

    // ============= DAFTAR UJIAN =============

    public function daftar_ujian() {
        $data['title'] = 'Daftar Ujian - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        $id_cabang = $guru->id_cabang;
        
        $data['ujian_list'] = $this->Ujian_model->get_all_ujian($id_cabang);
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/daftar_ujian', $data);
        $this->load->view('templates/guru_footer');
    }

    public function ujian_add() {
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $guru = $this->db->get('guru')->row();
        
        $data = array(
            'id_guru' => $guru->id_guru,
            'id_cabang' => $guru->id_cabang,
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
        
        $this->load->view('templates/guru_header', $data);
        $this->load->view('guru/kelola_soal_ujian', $data);
        $this->load->view('templates/guru_footer');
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
}
?>