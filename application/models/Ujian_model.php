<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ujian_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ============= BANK SOAL =============
    
    public function get_all_soal($id_cabang = null, $filter = []) {
        $this->db->select('b.*, u.nama_lengkap as guru_nama');
        $this->db->from('bank_soal b');
        $this->db->join('guru g', 'g.id_guru = b.id_guru');
        $this->db->join('users u', 'u.id_user = g.id_user');
        
        if ($id_cabang) {
            $this->db->where('b.id_cabang', $id_cabang);
        }
        
        if (isset($filter['mata_pelajaran']) && !empty($filter['mata_pelajaran'])) {
            $this->db->where('b.mata_pelajaran', $filter['mata_pelajaran']);
        }
        
        if (isset($filter['kelas']) && !empty($filter['kelas'])) {
            $this->db->where('b.kelas', $filter['kelas']);
        }
        
        if (isset($filter['search']) && !empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('b.pertanyaan', $filter['search']);
            $this->db->or_like('b.mata_pelajaran', $filter['search']);
            $this->db->group_end();
        }
        
        $this->db->order_by('b.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_soal_by_id($id) {
        $this->db->select('b.*, g.id_guru');
        $this->db->from('bank_soal b');
        $this->db->join('guru g', 'g.id_guru = b.id_guru');
        $this->db->where('b.id_soal', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function insert_soal($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('bank_soal', $data);
    }

    public function update_soal($id, $data) {
        $this->db->where('id_soal', $id);
        return $this->db->update('bank_soal', $data);
    }

    public function delete_soal($id) {
        // Cek apakah soal digunakan di ujian
        $this->db->where('id_soal', $id);
        $used = $this->db->count_all_results('detail_ujian');
        
        if ($used > 0) {
            return false; // Soal sedang digunakan
        }
        
        $this->db->where('id_soal', $id);
        return $this->db->delete('bank_soal');
    }

    // ============= UJIAN =============
    
    public function get_all_ujian($id_cabang = null, $status = null) {
        $this->db->select('u.*, g.nama_lengkap as guru_nama, c.nama_cabang');
        $this->db->from('ujian u');
        $this->db->join('guru gu', 'gu.id_guru = u.id_guru');
        $this->db->join('users g', 'g.id_user = gu.id_user');
        $this->db->join('cabang c', 'c.id_cabang = u.id_cabang');
        
        if ($id_cabang) {
            $this->db->where('u.id_cabang', $id_cabang);
        }
        
        if ($status) {
            $this->db->where('u.status', $status);
        }
        
        $this->db->order_by('u.tanggal_mulai', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_ujian_by_id($id) {
        $this->db->select('u.*, gu.id_guru');
        $this->db->from('ujian u');
        $this->db->join('guru gu', 'gu.id_guru = u.id_guru');
        $this->db->where('u.id_ujian', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_ujian_aktif($id_siswa, $id_cabang) {
        $now = date('Y-m-d H:i:s');
        
        $this->db->select('u.*, 
                          (SELECT COUNT(*) FROM detail_ujian WHERE id_ujian = u.id_ujian) as total_soal,
                          (SELECT status FROM hasil_ujian WHERE id_ujian = u.id_ujian AND id_siswa = ' . $id_siswa . ') as status_ujian');
        $this->db->from('ujian u');
        $this->db->where('u.id_cabang', $id_cabang);
        $this->db->where('u.status', 'aktif');
        $this->db->where('u.tanggal_mulai <=', $now);
        $this->db->where('u.tanggal_selesai >=', $now);
        $this->db->order_by('u.tanggal_mulai', 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }

    public function insert_ujian($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('ujian', $data);
    }

    public function update_ujian($id, $data) {
        $this->db->where('id_ujian', $id);
        return $this->db->update('ujian', $data);
    }

    public function delete_ujian($id) {
        // Hapus detail ujian terlebih dahulu
        $this->db->where('id_ujian', $id);
        $this->db->delete('detail_ujian');
        
        // Hapus hasil ujian
        $this->db->where('id_ujian', $id);
        $this->db->delete('hasil_ujian');
        
        // Hapus ujian
        $this->db->where('id_ujian', $id);
        return $this->db->delete('ujian');
    }

    // ============= DETAIL UJIAN (Soal dalam Ujian) =============
    
    public function add_soal_to_ujian($id_ujian, $id_soal) {
        $data = array(
            'id_ujian' => $id_ujian,
            'id_soal' => $id_soal
        );
        return $this->db->insert('detail_ujian', $data);
    }

    public function remove_soal_from_ujian($id_ujian, $id_soal) {
        $this->db->where('id_ujian', $id_ujian);
        $this->db->where('id_soal', $id_soal);
        return $this->db->delete('detail_ujian');
    }

    public function get_soal_ujian($id_ujian) {
        $this->db->select('b.*, du.id_detail');
        $this->db->from('detail_ujian du');
        $this->db->join('bank_soal b', 'b.id_soal = du.id_soal');
        $this->db->where('du.id_ujian', $id_ujian);
        $this->db->order_by('du.id_detail', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function count_soal_ujian($id_ujian) {
        $this->db->where('id_ujian', $id_ujian);
        return $this->db->count_all_results('detail_ujian');
    }

    // ============= HASIL UJIAN =============
    
    public function start_ujian($id_ujian, $id_siswa) {
        // Cek apakah sudah pernah mulai
        $this->db->where('id_ujian', $id_ujian);
        $this->db->where('id_siswa', $id_siswa);
        $hasil = $this->db->get('hasil_ujian')->row();
        
        if ($hasil) {
            if ($hasil->status == 'belum') {
                // Update status menjadi sedang
                $this->db->where('id_hasil', $hasil->id_hasil);
                $this->db->update('hasil_ujian', array(
                    'status' => 'sedang',
                    'tanggal_mulai' => date('Y-m-d H:i:s')
                ));
                return $hasil->id_hasil;
            }
            return $hasil->id_hasil;
        } else {
            // Insert baru
            $data = array(
                'id_ujian' => $id_ujian,
                'id_siswa' => $id_siswa,
                'status' => 'sedang',
                'tanggal_mulai' => date('Y-m-d H:i:s'),
                'jawaban' => json_encode(array())
            );
            $this->db->insert('hasil_ujian', $data);
            return $this->db->insert_id();
        }
    }

    public function save_jawaban($id_hasil, $nomor_soal, $jawaban) {
        // Get existing jawaban
        $this->db->where('id_hasil', $id_hasil);
        $hasil = $this->db->get('hasil_ujian')->row();
        
        if ($hasil) {
            $jawaban_arr = json_decode($hasil->jawaban, true);
            if (!is_array($jawaban_arr)) {
                $jawaban_arr = array();
            }
            
            $jawaban_arr[$nomor_soal] = $jawaban;
            
            $this->db->where('id_hasil', $id_hasil);
            return $this->db->update('hasil_ujian', array(
                'jawaban' => json_encode($jawaban_arr)
            ));
        }
        return false;
    }

    public function submit_ujian($id_hasil) {
        // Get hasil ujian
        $this->db->where('id_hasil', $id_hasil);
        $hasil = $this->db->get('hasil_ujian')->row();
        
        if (!$hasil) return false;
        
        // Get ujian
        $this->db->where('id_ujian', $hasil->id_ujian);
        $ujian = $this->db->get('ujian')->row();
        
        // Get soal ujian
        $soal_list = $this->get_soal_ujian($hasil->id_ujian);
        
        // Get jawaban
        $jawaban_arr = json_decode($hasil->jawaban, true);
        
        // Hitung nilai
        $benar = 0;
        $total_soal = count($soal_list);
        
        foreach ($soal_list as $index => $soal) {
            $nomor = $index + 1;
            $jawaban_siswa = isset($jawaban_arr[$nomor]) ? $jawaban_arr[$nomor] : '';
            
            if ($jawaban_siswa == $soal->jawaban_benar) {
                $benar += $soal->bobot_nilai;
            }
        }
        
        // Hitung nilai maksimal
        $max_nilai = array_sum(array_column($soal_list, 'bobot_nilai'));
        $nilai = ($max_nilai > 0) ? ($benar / $max_nilai) * 100 : 0;
        
        // Update hasil ujian
        $this->db->where('id_hasil', $id_hasil);
        $this->db->update('hasil_ujian', array(
            'nilai' => round($nilai, 2),
            'status' => 'selesai',
            'tanggal_selesai' => date('Y-m-d H:i:s')
        ));
        
        return round($nilai, 2);
    }

    public function get_hasil_ujian_siswa($id_siswa) {
        $this->db->select('h.*, u.nama_ujian, u.mata_pelajaran, u.tanggal_mulai, u.tanggal_selesai');
        $this->db->from('hasil_ujian h');
        $this->db->join('ujian u', 'u.id_ujian = h.id_ujian');
        $this->db->where('h.id_siswa', $id_siswa);
        $this->db->where('h.status', 'selesai');
        $this->db->order_by('h.tanggal_selesai', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_ranking_ujian($id_ujian) {
        $this->db->select('h.*, s.nis, s.kelas, u.nama_lengkap as nama_siswa');
        $this->db->from('hasil_ujian h');
        $this->db->join('siswa s', 's.id_siswa = h.id_siswa');
        $this->db->join('users u', 'u.id_user = s.id_user');
        $this->db->where('h.id_ujian', $id_ujian);
        $this->db->where('h.status', 'selesai');
        $this->db->order_by('h.nilai', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_rekap_ujian($id_cabang = null) {
        $this->db->select('u.id_ujian, u.nama_ujian, u.mata_pelajaran, u.tanggal_mulai,
                          COUNT(DISTINCT h.id_siswa) as peserta,
                          AVG(h.nilai) as rata_rata,
                          MAX(h.nilai) as tertinggi,
                          MIN(h.nilai) as terendah');
        $this->db->from('ujian u');
        $this->db->join('hasil_ujian h', 'h.id_ujian = u.id_ujian', 'left');
        
        if ($id_cabang) {
            $this->db->where('u.id_cabang', $id_cabang);
        }
        
        $this->db->group_by('u.id_ujian');
        $this->db->order_by('u.tanggal_mulai', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get distinct mata pelajaran
    public function get_mata_pelajaran($id_cabang = null) {
        $this->db->distinct();
        $this->db->select('mata_pelajaran');
        $this->db->from('bank_soal');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $query = $this->db->get();
        return array_column($query->result(), 'mata_pelajaran');
    }

    // Get distinct kelas
    public function get_kelas($id_cabang = null) {
        $this->db->distinct();
        $this->db->select('kelas');
        $this->db->from('bank_soal');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $query = $this->db->get();
        return array_column($query->result(), 'kelas');
    }

    // ============= RELASI GURU & SISWA =============
    
    public function get_all_relasi_guru_siswa($id_cabang = null) {
        $this->db->select('r.*, 
                          g.nip as guru_nip, 
                          gu.nama_lengkap as guru_nama, 
                          gu.email as guru_email,
                          s.nis as siswa_nis, 
                          su.nama_lengkap as siswa_nama,
                          su.email as siswa_email,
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
        return $query->result();
    }
    
    public function get_relasi_by_guru($id_guru) {
        $this->db->select('s.*, u.nama_lengkap as siswa_nama, u.email as siswa_email')
            ->from('relasi_guru_siswa r')
            ->join('siswa s', 's.id_siswa = r.id_siswa')
            ->join('users u', 'u.id_user = s.id_user')
            ->where('r.id_guru', $id_guru);
        $query = $this->db->get();
        return $query->result();
    }
    
    public function get_relasi_by_siswa($id_siswa) {
        $this->db->select('g.*, u.nama_lengkap as guru_nama, u.email as guru_email')
            ->from('relasi_guru_siswa r')
            ->join('guru g', 'g.id_guru = r.id_guru')
            ->join('users u', 'u.id_user = g.id_user')
            ->where('r.id_siswa', $id_siswa);
        $query = $this->db->get();
        return $query->result();
    }
    
    public function add_relasi($id_guru, $id_siswa) {
        // Cek apakah sudah ada
        $this->db->where('id_guru', $id_guru);
        $this->db->where('id_siswa', $id_siswa);
        $exists = $this->db->get('relasi_guru_siswa')->num_rows();
        
        if ($exists > 0) {
            return false;
        }
        
        $data = array(
            'id_guru' => $id_guru,
            'id_siswa' => $id_siswa,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('relasi_guru_siswa', $data);
    }
    
    public function delete_relasi($id) {
        $this->db->where('id_relasi', $id);
        return $this->db->delete('relasi_guru_siswa');
    }
    
    public function delete_relasi_by_guru_siswa($id_guru, $id_siswa) {
        $this->db->where('id_guru', $id_guru);
        $this->db->where('id_siswa', $id_siswa);
        return $this->db->delete('relasi_guru_siswa');
    }
    
    public function get_guru_tanpa_relasi($id_cabang = null) {
        $this->db->select('g.id_guru, u.nama_lengkap, g.mata_pelajaran');
        $this->db->from('guru g');
        $this->db->join('users u', 'u.id_user = g.id_user');
        $this->db->where('g.id_guru NOT IN (SELECT DISTINCT id_guru FROM relasi_guru_siswa)', NULL, FALSE);
        
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function get_siswa_tanpa_relasi($id_cabang = null, $kelas = null) {
        $this->db->select('s.id_siswa, u.nama_lengkap, s.nis, s.kelas');
        $this->db->from('siswa s');
        $this->db->join('users u', 'u.id_user = s.id_user');
        $this->db->where('s.id_siswa NOT IN (SELECT DISTINCT id_siswa FROM relasi_guru_siswa)', NULL, FALSE);
        
        if ($id_cabang) {
            $this->db->where('s.id_cabang', $id_cabang);
        }
        if ($kelas) {
            $this->db->where('s.kelas', $kelas);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function get_relasi_by_cabang($id_cabang = null) {
        $this->db->select('r.*, 
                          gu.nama_lengkap as guru_nama, 
                          su.nama_lengkap as siswa_nama,
                          g.mata_pelajaran,
                          s.kelas,
                          s.nis')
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
        return $query->result();
    }

}