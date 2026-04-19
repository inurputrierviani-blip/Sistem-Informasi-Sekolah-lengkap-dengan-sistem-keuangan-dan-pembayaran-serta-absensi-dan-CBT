<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Base extends CI_Controller {

    public function index() {
        echo "<h1>Aqilla Academics</h1>";
        echo "<p>Website Sistem Informasi Aqilla Academics</p>";
        echo "<hr>";
        echo "<h3>Database Connection Test:</h3>";
        
        // Test database connection
        try {
            $this->load->database();
            if ($this->db->conn_id) {
                echo "<p style='color: green;'>✓ Database connected successfully!</p>";
                
                // Test query
                $query = $this->db->query("SELECT * FROM cabang");
                $cabang = $query->result();
                
                echo "<h4>Cabang List:</h4>";
                echo "<ul>";
                foreach($cabang as $c) {
                    echo "<li>" . $c->nama_cabang . " - " . $c->alamat . "</li>";
                }
                echo "</ul>";
                
                echo "<br><a href='" . base_url('auth') . "'>Go to Login Page →</a>";
            }
        } catch(Exception $e) {
            echo "<p style='color: red;'>✗ Database Error: " . $e->getMessage() . "</p>";
        }
    }
}