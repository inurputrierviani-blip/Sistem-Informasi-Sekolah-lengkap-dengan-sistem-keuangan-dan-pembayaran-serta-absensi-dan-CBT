<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        if ($this->session->userdata('role') != 'siswa') {
            show_error('Akses ditolak! Anda bukan Siswa.', 403);
        }
        
        $this->load->model('Ujian_model');
        $this->load->model('Absensi_model');
        $this->load->helper('form');
        $this->load->library('pdf');
    }

    // ============= DASHBOARD =============
    
    public function dashboard() {
        $data['title'] = 'Dashboard Siswa - Aqilla Academics';
        
        // Get siswa data
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        if ($siswa) {
            $data['id_siswa'] = $siswa->id_siswa;
            $data['nis'] = $siswa->nis;
            $data['kelas'] = $siswa->kelas;
            $data['nama_lengkap'] = $this->session->userdata('nama_lengkap');
            
            // Ujian aktif
            $data['ujian_aktif'] = $this->Ujian_model->get_ujian_aktif($siswa->id_siswa, $siswa->id_cabang);
            
            // Hasil ujian terbaru
            $data['hasil_terbaru'] = $this->Ujian_model->get_hasil_ujian_siswa($siswa->id_siswa);
            
            // Absen hari ini
            $absen_today = $this->Absensi_model->get_absen_siswa_today($siswa->id_siswa);
            $data['absen_status'] = $absen_today ? $absen_today->status : 'belum_absen';
            
            // Materi terbaru
            $data['materi_terbaru'] = $this->db->select('m.*, c.nama_cabang')
                ->from('materi m')
                ->join('cabang c', 'c.id_cabang = m.id_cabang')
                ->where('m.id_cabang', $siswa->id_cabang)
                ->where('m.kelas', $siswa->kelas)
                ->order_by('m.created_at', 'DESC')
                ->limit(5)
                ->get()->result();
        }
        
        $this->load->view('templates/siswa_header', $data);
        $this->load->view('siswa/dashboard', $data);
        $this->load->view('templates/siswa_footer');
    }

    // ============= MATERI =============
    
    public function materi() {
        $data['title'] = 'Materi Pembelajaran - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        $data['materi_list'] = $this->db->select('m.*, c.nama_cabang, u.nama_lengkap as guru_nama')
            ->from('materi m')
            ->join('cabang c', 'c.id_cabang = m.id_cabang')
            ->join('guru g', 'g.id_guru = m.id_guru')
            ->join('users u', 'u.id_user = g.id_user')
            ->where('m.id_cabang', $siswa->id_cabang)
            ->where('m.kelas', $siswa->kelas)
            ->order_by('m.created_at', 'DESC')
            ->get()->result();
        
        $this->load->view('templates/siswa_header', $data);
        $this->load->view('siswa/materi', $data);
        $this->load->view('templates/siswa_footer');
    }

    // ============= UJIAN =============
    
    public function ujian($id_ujian = null) {
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        if (!$siswa) {
            show_404();
        }
        
        // Get ujian
        $ujian = $this->Ujian_model->get_ujian_by_id($id_ujian);
        
        if (!$ujian) {
            show_404();
        }
        
        // Cek apakah siswa bisa mengakses ujian ini
        if ($ujian->id_cabang != $siswa->id_cabang || $ujian->kelas != $siswa->kelas) {
            show_error('Anda tidak memiliki akses ke ujian ini', 403);
        }
        
        // Cek apakah ujian masih aktif
        $now = date('Y-m-d H:i:s');
        if ($ujian->status != 'aktif' || $ujian->tanggal_mulai > $now || $ujian->tanggal_selesai < $now) {
            show_error('Ujian tidak tersedia atau sudah berakhir', 403);
        }
        
        // Start atau lanjutkan ujian
        $id_hasil = $this->Ujian_model->start_ujian($id_ujian, $siswa->id_siswa);
        
        // Get soal ujian
        $soal_list = $this->Ujian_model->get_soal_ujian($id_ujian);
        
        // Get jawaban yang sudah disimpan
        $hasil = $this->db->get_where('hasil_ujian', ['id_hasil' => $id_hasil])->row();
        $jawaban_saved = json_decode($hasil->jawaban, true) ?: [];
        
        // Hitung sisa waktu
        $tanggal_mulai = new DateTime($hasil->tanggal_mulai);
        $waktu_selesai = clone $tanggal_mulai;
        $waktu_selesai->modify("+{$ujian->durasi} minutes");
        $now_dt = new DateTime();
        
        if ($now_dt > $waktu_selesai) {
            // Ujian sudah melebihi durasi, submit otomatis
            $this->Ujian_model->submit_ujian($id_hasil);
            redirect('siswa/hasil_ujian');
        }
        
        $sisa_waktu = $waktu_selesai->getTimestamp() - $now_dt->getTimestamp();
        
        $data = array(
            'title' => 'Ujian Online - ' . $ujian->nama_ujian,
            'ujian' => $ujian,
            'soal_list' => $soal_list,
            'jawaban_saved' => $jawaban_saved,
            'id_hasil' => $id_hasil,
            'sisa_waktu' => $sisa_waktu
        );
        
        $this->load->view('siswa/ujian_online', $data);
    }

    public function save_jawaban() {
        $id_hasil = $this->input->post('id_hasil');
        $nomor = $this->input->post('nomor');
        $jawaban = $this->input->post('jawaban');
        
        $result = $this->Ujian_model->save_jawaban($id_hasil, $nomor, $jawaban);
        echo json_encode(['status' => $result ? 'success' : 'error']);
    }

    public function submit_ujian() {
        $id_hasil = $this->input->post('id_hasil');
        $nilai = $this->Ujian_model->submit_ujian($id_hasil);
        echo json_encode(['status' => 'success', 'nilai' => $nilai]);
    }

    // ============= HASIL UJIAN =============
    
    public function hasil_ujian() {
        $data['title'] = 'Hasil Ujian - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        $data['hasil_list'] = $this->Ujian_model->get_hasil_ujian_siswa($siswa->id_siswa);
        
        $this->load->view('templates/siswa_header', $data);
        $this->load->view('siswa/hasil_ujian', $data);
        $this->load->view('templates/siswa_footer');
    }

    // ============= EXPORT PDF HASIL UJIAN =============
    
    public function export_pdf($id_hasil) {
        // Ambil data hasil ujian
        $this->db->select('h.*, u.nama_ujian, u.mata_pelajaran, u.kelas, u.durasi, u.tanggal_mulai, u.tanggal_selesai, u.jumlah_soal');
        $this->db->from('hasil_ujian h');
        $this->db->join('ujian u', 'u.id_ujian = h.id_ujian');
        $this->db->where('h.id_hasil', $id_hasil);
        $hasil = $this->db->get()->row();
        
        if (!$hasil) {
            show_404();
        }
        
        // Ambil data siswa
        $this->db->select('s.*, u.nama_lengkap, u.email, u.no_telepon');
        $this->db->from('siswa s');
        $this->db->join('users u', 'u.id_user = s.id_user');
        $this->db->where('s.id_siswa', $hasil->id_siswa);
        $siswa = $this->db->get()->row();
        
        // Ambil data jawaban siswa
        $jawaban = json_decode($hasil->jawaban, true);
        
        // Ambil soal ujian untuk detail
        $soal_list = $this->db->select('b.*')
            ->from('detail_ujian d')
            ->join('bank_soal b', 'b.id_soal = d.id_soal')
            ->where('d.id_ujian', $hasil->id_ujian)
            ->get()->result();
        
        // Hitung detail jawaban
        $detail_jawaban = [];
        $benar = 0;
        foreach ($soal_list as $index => $soal) {
            $nomor = $index + 1;
            $jawaban_siswa = isset($jawaban[$nomor]) ? $jawaban[$nomor] : '';
            $is_benar = ($jawaban_siswa == $soal->jawaban_benar);
            if ($is_benar) {
                $benar += $soal->bobot_nilai;
            }
            $detail_jawaban[] = [
                'nomor' => $nomor,
                'pertanyaan' => $soal->pertanyaan,
                'jawaban_siswa' => $jawaban_siswa,
                'jawaban_benar' => $soal->jawaban_benar,
                'pilihan_a' => $soal->pilihan_a,
                'pilihan_b' => $soal->pilihan_b,
                'pilihan_c' => $soal->pilihan_c,
                'pilihan_d' => $soal->pilihan_d,
                'pilihan_e' => $soal->pilihan_e,
                'status' => $is_benar ? 'Benar' : 'Salah'
            ];
        }
        
        // Hitung nilai maksimal
        $max_nilai = array_sum(array_column($soal_list, 'bobot_nilai'));
        $nilai_persen = ($max_nilai > 0) ? ($benar / $max_nilai) * 100 : 0;
        
        // Tentukan grade
        if ($nilai_persen >= 90) {
            $grade = 'A+';
            $predikat = 'Sangat Baik';
        } elseif ($nilai_persen >= 85) {
            $grade = 'A';
            $predikat = 'Baik Sekali';
        } elseif ($nilai_persen >= 80) {
            $grade = 'A-';
            $predikat = 'Baik';
        } elseif ($nilai_persen >= 75) {
            $grade = 'B+';
            $predikat = 'Cukup Baik';
        } elseif ($nilai_persen >= 70) {
            $grade = 'B';
            $predikat = 'Cukup';
        } elseif ($nilai_persen >= 60) {
            $grade = 'C';
            $predikat = 'Kurang';
        } else {
            $grade = 'D';
            $predikat = 'Kurang Sekali';
        }
        
        $data = array(
            'hasil' => $hasil,
            'siswa' => $siswa,
            'detail_jawaban' => $detail_jawaban,
            'benar' => $benar,
            'max_nilai' => $max_nilai,
            'nilai_persen' => $nilai_persen,
            'grade' => $grade,
            'predikat' => $predikat,
            'total_soal' => count($soal_list)
        );
        
        $html = $this->load->view('siswa/pdf_hasil_ujian', $data, true);
        
        // Load library PDF
        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        // Download file PDF
        $filename = "Hasil_Ujian_" . $hasil->nama_ujian . "_" . $siswa->nama_lengkap . "_" . date('Ymd') . ".pdf";
        $this->pdf->stream($filename, array('Attachment' => 1));
    }

    // ============= ABSENSI =============
    
    public function absen() {
        $data['title'] = 'Absensi Siswa - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        // Cek absen hari ini
        $absen_today = $this->Absensi_model->get_absen_siswa_today($siswa->id_siswa);
        
        if ($this->input->post('action')) {
            $status = $this->input->post('status');
            $keterangan = $this->input->post('keterangan');
            
            $data_absen = array(
                'id_siswa' => $siswa->id_siswa,
                'tanggal' => date('Y-m-d'),
                'jam_masuk' => date('H:i:s'),
                'status' => $status,
                'keterangan' => $keterangan
            );
            $this->Absensi_model->insert_absen_siswa($data_absen);
            $this->session->set_flashdata('success', 'Absen berhasil');
            
            redirect('siswa/absen');
        }
        
        $data['absen_today'] = $absen_today;
        $data['riwayat_absen'] = $this->Absensi_model->get_absen_siswa($siswa->id_cabang, [
            'kelas' => $siswa->kelas,
            'bulan' => date('m'),
            'tahun' => date('Y')
        ]);
        
        $this->load->view('templates/siswa_header', $data);
        $this->load->view('siswa/absen', $data);
        $this->load->view('templates/siswa_footer');
    }

    // ============= UJIAN ONLINE CAT =============
    
    public function ujian_cat() {
        $data['title'] = 'Ujian Online CAT - Aqilla Academics';
        
        $this->db->where('id_user', $this->session->userdata('id_user'));
        $siswa = $this->db->get('siswa')->row();
        
        if (!$siswa) {
            show_404();
        }
        
        // Get ujian yang aktif untuk siswa ini
        $now = date('Y-m-d H:i:s');
        $data['daftar_ujian'] = $this->db->select('u.*')
            ->from('ujian u')
            ->where('u.id_cabang', $siswa->id_cabang)
            ->where('u.kelas', $siswa->kelas)
            ->where('u.status', 'aktif')
            ->where('u.tanggal_mulai <=', $now)
            ->where('u.tanggal_selesai >=', $now)
            ->order_by('u.tanggal_mulai', 'ASC')
            ->get()->result();
        
        // Get riwayat ujian yang sudah dikerjakan
        $data['riwayat_ujian'] = $this->Ujian_model->get_hasil_ujian_siswa($siswa->id_siswa);
        
        $this->load->view('templates/siswa_header', $data);
        $this->load->view('siswa/ujian_cat', $data);
        $this->load->view('templates/siswa_footer');
    }

}
?>