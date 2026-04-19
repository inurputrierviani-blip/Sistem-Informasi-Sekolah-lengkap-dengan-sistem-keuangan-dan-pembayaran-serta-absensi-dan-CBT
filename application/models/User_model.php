<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_users($id_cabang = null, $role = null) {
        $this->db->select('u.*, c.nama_cabang');
        $this->db->from('users u');
        $this->db->join('cabang c', 'c.id_cabang = u.id_cabang', 'left');
        
        if ($id_cabang) {
            $this->db->where('u.id_cabang', $id_cabang);
        }
        if ($role) {
            $this->db->where('u.role', $role);
        }
        
        $this->db->order_by('u.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_user_by_id($id) {
        $this->db->select('u.*, c.nama_cabang');
        $this->db->from('users u');
        $this->db->join('cabang c', 'c.id_cabang = u.id_cabang', 'left');
        $this->db->where('u.id_user', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_user_by_username($username) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        return $query->row();
    }

    public function insert_user($data) {
        // Hash password
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        
        return $this->db->insert('users', $data);
    }

    public function update_user($id, $data) {
        // Hash password jika ada dan tidak kosong
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id_user', $id);
        return $this->db->update('users', $data);
    }

    public function delete_user($id) {
        $this->db->where('id_user', $id);
        return $this->db->delete('users');
    }

    public function count_by_role($role, $id_cabang = null) {
        $this->db->where('role', $role);
        if ($id_cabang) {
            $this->db->where('id_cabang', $id_cabang);
        }
        return $this->db->count_all_results('users');
    }

    public function get_count_per_cabang() {
        $this->db->select('c.id_cabang, c.nama_cabang, 
                          COUNT(CASE WHEN u.role = "siswa" THEN 1 END) as total_siswa,
                          COUNT(CASE WHEN u.role = "guru" THEN 1 END) as total_guru,
                          COUNT(CASE WHEN u.role = "admin_cabang" THEN 1 END) as total_admin');
        $this->db->from('cabang c');
        $this->db->join('users u', 'u.id_cabang = c.id_cabang', 'left');
        $this->db->group_by('c.id_cabang');
        $query = $this->db->get();
        return $query->result();
    }

    public function check_duplicate($field, $value, $exclude_id = null) {
        $this->db->where($field, $value);
        if ($exclude_id) {
            $this->db->where('id_user !=', $exclude_id);
        }
        return $this->db->count_all_results('users') > 0;
    }
}