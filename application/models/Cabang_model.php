<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cabang_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        $query = $this->db->get('cabang');
        return $query->result();
    }

    public function get_all_active() {
        $this->db->where('status', 1);
        $query = $this->db->get('cabang');
        return $query->result();
    }

    public function get_by_id($id) {
        $this->db->where('id_cabang', $id);
        $query = $this->db->get('cabang');
        return $query->row();
    }

    public function count_all() {
        return $this->db->count_all('cabang');
    }

    public function insert($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('cabang', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_cabang', $id);
        return $this->db->update('cabang', $data);
    }

    public function delete($id) {
        // Cek apakah cabang memiliki user
        $this->db->where('id_cabang', $id);
        $user_count = $this->db->count_all_results('users');
        
        if ($user_count > 0) {
            return false; // Tidak bisa hapus karena masih ada user
        }
        
        $this->db->where('id_cabang', $id);
        return $this->db->delete('cabang');
    }

    public function get_kode_otomatis() {
        $this->db->select_max('kode_cabang');
        $query = $this->db->get('cabang');
        $row = $query->row();
        
        if ($row->kode_cabang) {
            $last_code = $row->kode_cabang;
            $number = (int)substr($last_code, 2);
            $new_number = $number + 1;
            return 'CB' . str_pad($new_number, 2, '0', STR_PAD_LEFT);
        }
        return 'CB01';
    }
}