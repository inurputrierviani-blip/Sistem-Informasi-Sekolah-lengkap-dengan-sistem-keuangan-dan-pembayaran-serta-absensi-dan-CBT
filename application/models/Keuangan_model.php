<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keuangan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ============= PEMASUKAN =============
    
    public function get_all_pemasukan($id_cabang = null, $filter = []) {
        $this->db->select('p.*, c.nama_cabang');
        $this->db->from('pemasukan p');
        $this->db->join('cabang c', 'c.id_cabang = p.id_cabang', 'left');
        
        if ($id_cabang) {
            $this->db->where('p.id_cabang', $id_cabang);
        }
        
        // Filter tanggal
        if (isset($filter['tanggal_mulai']) && !empty($filter['tanggal_mulai'])) {
            $this->db->where('p.tanggal >=', $filter['tanggal_mulai']);
        }
        if (isset($filter['tanggal_selesai']) && !empty($filter['tanggal_selesai'])) {
            $this->db->where('p.tanggal <=', $filter['tanggal_selesai']);
        }
        
        // Filter berdasarkan periode (hari, bulan, tahun)
        if (isset($filter['periode']) && !empty($filter['periode'])) {
            switch($filter['periode']) {
                case 'hari':
                    $this->db->where('p.tanggal', date('Y-m-d'));
                    break;
                case 'bulan':
                    $this->db->where('MONTH(p.tanggal)', date('m'));
                    $this->db->where('YEAR(p.tanggal)', date('Y'));
                    break;
                case 'tahun':
                    $this->db->where('YEAR(p.tanggal)', date('Y'));
                    break;
            }
        }
        
        // Filter search
        if (isset($filter['search']) && !empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('p.nama_anak', $filter['search']);
            $this->db->or_like('p.rincian', $filter['search']);
            $this->db->or_like('p.kategori', $filter['search']);
            $this->db->group_end();
        }
        
        // Filter kategori
        if (isset($filter['kategori']) && !empty($filter['kategori'])) {
            $this->db->where('p.kategori', $filter['kategori']);
        }
        
        $this->db->order_by('p.tanggal', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_pemasukan_by_id($id) {
        $this->db->where('id_pemasukan', $id);
        $query = $this->db->get('pemasukan');
        return $query->row();
    }

    public function insert_pemasukan($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('pemasukan', $data);
    }

    public function update_pemasukan($id, $data) {
        $this->db->where('id_pemasukan', $id);
        return $this->db->update('pemasukan', $data);
    }

    public function delete_pemasukan($id) {
        $this->db->where('id_pemasukan', $id);
        return $this->db->delete('pemasukan');
    }

    // ============= PENGELUARAN =============
    
    public function get_all_pengeluaran($id_cabang = null, $filter = []) {
        $this->db->select('pg.*, c.nama_cabang');
        $this->db->from('pengeluaran pg');
        $this->db->join('cabang c', 'c.id_cabang = pg.id_cabang', 'left');
        
        if ($id_cabang) {
            $this->db->where('pg.id_cabang', $id_cabang);
        }
        
        // Filter tanggal
        if (isset($filter['tanggal_mulai']) && !empty($filter['tanggal_mulai'])) {
            $this->db->where('pg.tanggal >=', $filter['tanggal_mulai']);
        }
        if (isset($filter['tanggal_selesai']) && !empty($filter['tanggal_selesai'])) {
            $this->db->where('pg.tanggal <=', $filter['tanggal_selesai']);
        }
        
        // Filter berdasarkan periode
        if (isset($filter['periode']) && !empty($filter['periode'])) {
            switch($filter['periode']) {
                case 'hari':
                    $this->db->where('pg.tanggal', date('Y-m-d'));
                    break;
                case 'bulan':
                    $this->db->where('MONTH(pg.tanggal)', date('m'));
                    $this->db->where('YEAR(pg.tanggal)', date('Y'));
                    break;
                case 'tahun':
                    $this->db->where('YEAR(pg.tanggal)', date('Y'));
                    break;
            }
        }
        
        // Filter search
        if (isset($filter['search']) && !empty($filter['search'])) {
            $this->db->like('pg.keterangan', $filter['search']);
            $this->db->or_like('pg.kategori', $filter['search']);
        }
        
        // Filter kategori
        if (isset($filter['kategori']) && !empty($filter['kategori'])) {
            $this->db->where('pg.kategori', $filter['kategori']);
        }
        
        $this->db->order_by('pg.tanggal', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_pengeluaran_by_id($id) {
        $this->db->where('id_pengeluaran', $id);
        $query = $this->db->get('pengeluaran');
        return $query->row();
    }

    public function insert_pengeluaran($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('pengeluaran', $data);
    }

    public function update_pengeluaran($id, $data) {
        $this->db->where('id_pengeluaran', $id);
        return $this->db->update('pengeluaran', $data);
    }

    public function delete_pengeluaran($id) {
        $this->db->where('id_pengeluaran', $id);
        return $this->db->delete('pengeluaran');
    }

    // ============= METHOD BARU: SUMMARY PER CABANG =============
    
    /**
     * Get ringkasan pemasukan dan pengeluaran per cabang
     * Digunakan di dashboard Super Admin
     */
    public function get_summary_per_cabang() {
        $query = $this->db->query("
            SELECT 
                c.id_cabang,
                c.nama_cabang,
                COALESCE(SUM(pm.jumlah), 0) as total_pemasukan,
                COALESCE(SUM(pg.jumlah), 0) as total_pengeluaran
            FROM cabang c
            LEFT JOIN pemasukan pm ON c.id_cabang = pm.id_cabang AND pm.status = 'lunas'
            LEFT JOIN pengeluaran pg ON c.id_cabang = pg.id_cabang
            GROUP BY c.id_cabang, c.nama_cabang
            ORDER BY c.nama_cabang
        ");
        return $query->result();
    }

    /**
     * Get ringkasan pemasukan per cabang saja
     */
    public function get_summary_pemasukan_per_cabang() {
        $query = $this->db->query("
            SELECT 
                c.id_cabang,
                c.nama_cabang,
                COALESCE(SUM(pm.jumlah), 0) as total_pemasukan
            FROM cabang c
            LEFT JOIN pemasukan pm ON c.id_cabang = pm.id_cabang AND pm.status = 'lunas'
            GROUP BY c.id_cabang, c.nama_cabang
            ORDER BY total_pemasukan DESC
        ");
        return $query->result();
    }

    /**
     * Get ringkasan pengeluaran per cabang saja
     */
    public function get_summary_pengeluaran_per_cabang() {
        $query = $this->db->query("
            SELECT 
                c.id_cabang,
                c.nama_cabang,
                COALESCE(SUM(pg.jumlah), 0) as total_pengeluaran
            FROM cabang c
            LEFT JOIN pengeluaran pg ON c.id_cabang = pg.id_cabang
            GROUP BY c.id_cabang, c.nama_cabang
            ORDER BY total_pengeluaran DESC
        ");
        return $query->result();
    }

    // ============= GRAFIK & STATISTIK =============
    
    public function get_chart_data($id_cabang = null, $tahun = null) {
        if (!$tahun) {
            $tahun = date('Y');
        }
        
        $this->db->select("
            MONTH(tanggal) as bulan,
            SUM(jumlah) as total
        ");
        $this->db->from('pemasukan');
        
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->where('status', 'lunas');
        $this->db->group_by('MONTH(tanggal)');
        $this->db->order_by('bulan');
        
        $query = $this->db->get();
        $pemasukan = $query->result();
        
        $this->db->select("
            MONTH(tanggal) as bulan,
            SUM(jumlah) as total
        ");
        $this->db->from('pengeluaran');
        
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->group_by('MONTH(tanggal)');
        $this->db->order_by('bulan');
        
        $query = $this->db->get();
        $pengeluaran = $query->result();
        
        // Format data untuk chart
        $chart_data = [];
        for ($i = 1; $i <= 12; $i++) {
            $pemasukan_bulan = 0;
            $pengeluaran_bulan = 0;
            
            foreach ($pemasukan as $p) {
                if ($p->bulan == $i) {
                    $pemasukan_bulan = (float)$p->total;
                    break;
                }
            }
            
            foreach ($pengeluaran as $pg) {
                if ($pg->bulan == $i) {
                    $pengeluaran_bulan = (float)$pg->total;
                    break;
                }
            }
            
            $chart_data[] = [
                'bulan' => $this->get_bulan_name($i),
                'pemasukan' => $pemasukan_bulan,
                'pengeluaran' => $pengeluaran_bulan
            ];
        }
        
        return $chart_data;
    }
    
    public function get_summary($id_cabang = null, $filter = []) {
        // Total Pemasukan
        $this->db->select('SUM(jumlah) as total');
        $this->db->from('pemasukan');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->db->where('status', 'lunas');
        $this->apply_filter_date($filter);
        $total_pemasukan = $this->db->get()->row()->total ?? 0;
        
        // Total Pengeluaran
        $this->db->select('SUM(jumlah) as total');
        $this->db->from('pengeluaran');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->apply_filter_date($filter);
        $total_pengeluaran = $this->db->get()->row()->total ?? 0;
        
        return [
            'total_pemasukan' => (float)$total_pemasukan,
            'total_pengeluaran' => (float)$total_pengeluaran,
            'saldo' => (float)$total_pemasukan - (float)$total_pengeluaran
        ];
    }
    
    private function apply_filter_date($filter) {
        if (isset($filter['tanggal_mulai']) && !empty($filter['tanggal_mulai'])) {
            $this->db->where('tanggal >=', $filter['tanggal_mulai']);
        }
        if (isset($filter['tanggal_selesai']) && !empty($filter['tanggal_selesai'])) {
            $this->db->where('tanggal <=', $filter['tanggal_selesai']);
        }
        if (isset($filter['periode']) && !empty($filter['periode'])) {
            switch($filter['periode']) {
                case 'hari':
                    $this->db->where('tanggal', date('Y-m-d'));
                    break;
                case 'bulan':
                    $this->db->where('MONTH(tanggal)', date('m'));
                    $this->db->where('YEAR(tanggal)', date('Y'));
                    break;
                case 'tahun':
                    $this->db->where('YEAR(tanggal)', date('Y'));
                    break;
            }
        }
    }
    
    private function get_bulan_name($bulan) {
        $nama_bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ags',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        return $nama_bulan[$bulan];
    }
    
    // Get unique categories
    public function get_kategori_pemasukan() {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->where('kategori IS NOT NULL');
        $this->db->where('kategori !=', '');
        $query = $this->db->get('pemasukan');
        return array_column($query->result(), 'kategori');
    }
    
    public function get_kategori_pengeluaran() {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->where('kategori IS NOT NULL');
        $this->db->where('kategori !=', '');
        $query = $this->db->get('pengeluaran');
        return array_column($query->result(), 'kategori');
    }

    /**
     * Get total pemasukan untuk suatu cabang dalam periode tertentu
     */
    public function get_total_pemasukan($id_cabang = null, $bulan = null, $tahun = null) {
        if (!$tahun) $tahun = date('Y');
        if (!$bulan) $bulan = date('m');
        
        $this->db->select('SUM(jumlah) as total');
        $this->db->from('pemasukan');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->where('status', 'lunas');
        $query = $this->db->get();
        return $query->row()->total ?? 0;
    }

    /**
     * Get total pengeluaran untuk suatu cabang dalam periode tertentu
     */
    public function get_total_pengeluaran($id_cabang = null, $bulan = null, $tahun = null) {
        if (!$tahun) $tahun = date('Y');
        if (!$bulan) $bulan = date('m');
        
        $this->db->select('SUM(jumlah) as total');
        $this->db->from('pengeluaran');
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $query = $this->db->get();
        return $query->row()->total ?? 0;
    }
}