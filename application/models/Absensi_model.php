<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ============= ABSEN GURU =============
    
    public function get_absen_guru($id_cabang = null, $filter = []) {
        $this->db->select('a.*, u.nama_lengkap, u.username, g.nip, g.mata_pelajaran');
        $this->db->from('absen_guru a');
        $this->db->join('guru g', 'g.id_guru = a.id_guru');
        $this->db->join('users u', 'u.id_user = g.id_user');
        
        if ($id_cabang) {
            $this->db->where('g.id_cabang', $id_cabang);
        }
        
        if (isset($filter['tanggal']) && !empty($filter['tanggal'])) {
            $this->db->where('a.tanggal', $filter['tanggal']);
        }
        
        if (isset($filter['bulan']) && !empty($filter['bulan'])) {
            $this->db->where('MONTH(a.tanggal)', $filter['bulan']);
        }
        
        if (isset($filter['tahun']) && !empty($filter['tahun'])) {
            $this->db->where('YEAR(a.tanggal)', $filter['tahun']);
        }
        
        if (isset($filter['status']) && !empty($filter['status'])) {
            $this->db->where('a.status', $filter['status']);
        }
        
        $this->db->order_by('a.tanggal', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_absen_guru_today($id_guru) {
        $this->db->where('id_guru', $id_guru);
        $this->db->where('tanggal', date('Y-m-d'));
        $query = $this->db->get('absen_guru');
        return $query->row();
    }

    public function insert_absen_guru($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('absen_guru', $data);
    }

    public function update_absen_guru($id, $data) {
        $this->db->where('id_absen', $id);
        return $this->db->update('absen_guru', $data);
    }

    public function delete_absen_guru($id) {
        $this->db->where('id_absen', $id);
        return $this->db->delete('absen_guru');
    }

    public function get_rekap_absen_guru($id_guru, $bulan, $tahun) {
        $this->db->select("
            COUNT(CASE WHEN status = 'hadir' THEN 1 END) as hadir,
            COUNT(CASE WHEN status = 'izin' THEN 1 END) as izin,
            COUNT(CASE WHEN status = 'sakit' THEN 1 END) as sakit,
            COUNT(CASE WHEN status = 'alpha' THEN 1 END) as alpha,
            COUNT(*) as total
        ");
        $this->db->from('absen_guru');
        $this->db->where('id_guru', $id_guru);
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $query = $this->db->get();
        return $query->row();
    }

    // ============= ABSEN SISWA =============
    
    public function get_absen_siswa($id_cabang = null, $filter = []) {
        $this->db->select('a.*, u.nama_lengkap, u.username, s.nis, s.kelas');
        $this->db->from('absen_siswa a');
        $this->db->join('siswa s', 's.id_siswa = a.id_siswa');
        $this->db->join('users u', 'u.id_user = s.id_user');
        
        if ($id_cabang) {
            $this->db->where('s.id_cabang', $id_cabang);
        }
        
        if (isset($filter['kelas']) && !empty($filter['kelas'])) {
            $this->db->where('s.kelas', $filter['kelas']);
        }
        
        if (isset($filter['tanggal']) && !empty($filter['tanggal'])) {
            $this->db->where('a.tanggal', $filter['tanggal']);
        }
        
        if (isset($filter['bulan']) && !empty($filter['bulan'])) {
            $this->db->where('MONTH(a.tanggal)', $filter['bulan']);
        }
        
        if (isset($filter['tahun']) && !empty($filter['tahun'])) {
            $this->db->where('YEAR(a.tanggal)', $filter['tahun']);
        }
        
        if (isset($filter['status']) && !empty($filter['status'])) {
            $this->db->where('a.status', $filter['status']);
        }
        
        $this->db->order_by('a.tanggal', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_absen_siswa_today($id_siswa) {
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('tanggal', date('Y-m-d'));
        $query = $this->db->get('absen_siswa');
        return $query->row();
    }

    public function insert_absen_siswa($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('absen_siswa', $data);
    }

    public function update_absen_siswa($id, $data) {
        $this->db->where('id_absen', $id);
        return $this->db->update('absen_siswa', $data);
    }

    public function delete_absen_siswa($id) {
        $this->db->where('id_absen', $id);
        return $this->db->delete('absen_siswa');
    }

    public function get_rekap_absen_siswa($id_siswa, $bulan, $tahun) {
        $this->db->select("
            COUNT(CASE WHEN status = 'hadir' THEN 1 END) as hadir,
            COUNT(CASE WHEN status = 'izin' THEN 1 END) as izin,
            COUNT(CASE WHEN status = 'sakit' THEN 1 END) as sakit,
            COUNT(CASE WHEN status = 'alpha' THEN 1 END) as alpha,
            COUNT(*) as total
        ");
        $this->db->from('absen_siswa');
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $query = $this->db->get();
        return $query->row();
    }

    // Generate QR Code untuk absen
    public function generate_qr_code($tanggal, $tipe) {
        $data = base64_encode(json_encode([
            'tanggal' => $tanggal,
            'tipe' => $tipe,
            'timestamp' => time()
        ]));
        return $data;
    }

    public function verify_qr_code($code, $tanggal, $tipe) {
        $decoded = json_decode(base64_decode($code), true);
        if ($decoded && $decoded['tanggal'] == $tanggal && $decoded['tipe'] == $tipe) {
            // Cek apakah masih berlaku (24 jam)
            if (time() - $decoded['timestamp'] <= 86400) {
                return true;
            }
        }
        return false;
    }
}