<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ============= AUTH ROUTES =============
$route['auth'] = 'auth/index';
$route['login'] = 'auth/index';
$route['logout'] = 'auth/logout';

// ============= DASHBOARD ROUTES =============
$route['dashboard'] = 'dashboard/index';
$route['welcome'] = 'welcome/index';

// ============= SUPER ADMIN ROUTES =============
// Dashboard & Umum
$route['super_admin/dashboard'] = 'super_admin/dashboard';
$route['super_admin/laporan_keuangan'] = 'super_admin/laporan_keuangan';
$route['super_admin/data_akademik'] = 'super_admin/data_akademik';
$route['super_admin/absen'] = 'super_admin/absen';
$route['super_admin/relasi'] = 'super_admin/relasi';
$route['super_admin/settings'] = 'super_admin/settings';

// Manajemen User & Cabang
$route['super_admin/user_management'] = 'super_admin/user_management';
$route['super_admin/tambah_cabang'] = 'super_admin/tambah_cabang';

// Bank Soal & Ujian
$route['super_admin/bank_soal'] = 'super_admin/bank_soal';
$route['super_admin/daftar_ujian'] = 'super_admin/daftar_ujian';
$route['super_admin/kelola_soal_ujian/(:any)'] = 'super_admin/kelola_soal_ujian/$1';

// Hasil Ujian
$route['super_admin/hasil_ujian'] = 'super_admin/hasil_ujian';
$route['super_admin/detail_hasil_ujian/(:any)'] = 'super_admin/detail_hasil_ujian/$1';

// API / AJAX Routes untuk Super Admin
$route['super_admin/get_user/(:any)'] = 'super_admin/get_user/$1';
$route['super_admin/get_cabang/(:any)'] = 'super_admin/get_cabang/$1';
$route['super_admin/get_pemasukan/(:any)'] = 'super_admin/get_pemasukan/$1';
$route['super_admin/get_pengeluaran/(:any)'] = 'super_admin/get_pengeluaran/$1';
$route['super_admin/get_soal/(:any)'] = 'super_admin/get_soal/$1';
$route['super_admin/get_ujian/(:any)'] = 'super_admin/get_ujian/$1';
$route['super_admin/get_guru_list'] = 'super_admin/get_guru_list';
$route['super_admin/get_siswa_list'] = 'super_admin/get_siswa_list';
$route['super_admin/get_guru/(:any)'] = 'super_admin/get_guru/$1';
$route['super_admin/guru_add'] = 'super_admin/guru_add';
$route['super_admin/guru_edit/(:any)'] = 'super_admin/guru_edit/$1';
$route['super_admin/guru_delete/(:any)'] = 'super_admin/guru_delete/$1';

// ============= ADMIN CABANG ROUTES =============
// Dashboard & Umum
$route['admin_cabang/dashboard'] = 'admin_cabang/dashboard';
$route['admin_cabang/laporan_keuangan'] = 'admin_cabang/laporan_keuangan';
$route['admin_cabang/data_akademik'] = 'admin_cabang/data_akademik';
$route['admin_cabang/absen'] = 'admin_cabang/absen';
$route['admin_cabang/relasi'] = 'admin_cabang/relasi';
$route['admin_cabang/settings'] = 'admin_cabang/settings';

// Bank Soal & Ujian untuk Admin Cabang
$route['admin_cabang/bank_soal'] = 'admin_cabang/bank_soal';
$route['admin_cabang/daftar_ujian'] = 'admin_cabang/daftar_ujian';
$route['admin_cabang/kelola_soal_ujian/(:any)'] = 'admin_cabang/kelola_soal_ujian/$1';

// Hasil Ujian untuk Admin Cabang
$route['admin_cabang/hasil_ujian'] = 'admin_cabang/hasil_ujian';
$route['admin_cabang/detail_hasil_ujian/(:any)'] = 'admin_cabang/detail_hasil_ujian/$1';

// Export untuk Admin Cabang
$route['admin_cabang/export_excel/(:any)'] = 'admin_cabang/export_excel/$1';
$route['admin_cabang/export_pdf/(:any)'] = 'admin_cabang/export_pdf/$1';

// API / AJAX Routes untuk Admin Cabang
$route['admin_cabang/get_pemasukan/(:any)'] = 'admin_cabang/get_pemasukan/$1';
$route['admin_cabang/get_pengeluaran/(:any)'] = 'admin_cabang/get_pengeluaran/$1';
$route['admin_cabang/get_siswa/(:any)'] = 'admin_cabang/get_siswa/$1';
$route['admin_cabang/get_guru/(:any)'] = 'admin_cabang/get_guru/$1';
$route['admin_cabang/get_soal/(:any)'] = 'admin_cabang/get_soal/$1';
$route['admin_cabang/get_ujian/(:any)'] = 'admin_cabang/get_ujian/$1';

// API CRUD untuk Admin Cabang
$route['admin_cabang/guru_add'] = 'admin_cabang/guru_add';
$route['admin_cabang/guru_edit/(:any)'] = 'admin_cabang/guru_edit/$1';
$route['admin_cabang/guru_delete/(:any)'] = 'admin_cabang/guru_delete/$1';
$route['admin_cabang/soal_add'] = 'admin_cabang/soal_add';
$route['admin_cabang/soal_edit/(:any)'] = 'admin_cabang/soal_edit/$1';
$route['admin_cabang/soal_delete/(:any)'] = 'admin_cabang/soal_delete/$1';
$route['admin_cabang/ujian_add'] = 'admin_cabang/ujian_add';
$route['admin_cabang/ujian_edit/(:any)'] = 'admin_cabang/ujian_edit/$1';
$route['admin_cabang/ujian_delete/(:any)'] = 'admin_cabang/ujian_delete/$1';
$route['admin_cabang/tambah_soal_ke_ujian'] = 'admin_cabang/tambah_soal_ke_ujian';
$route['admin_cabang/hapus_soal_dari_ujian'] = 'admin_cabang/hapus_soal_dari_ujian';

// API Absensi untuk Admin Cabang
$route['admin_cabang/get_absen_guru/(:any)'] = 'admin_cabang/get_absen_guru/$1';
$route['admin_cabang/get_absen_siswa/(:any)'] = 'admin_cabang/get_absen_siswa/$1';
$route['admin_cabang/absen_guru_add'] = 'admin_cabang/absen_guru_add';
$route['admin_cabang/absen_guru_edit/(:any)'] = 'admin_cabang/absen_guru_edit/$1';
$route['admin_cabang/absen_guru_delete/(:any)'] = 'admin_cabang/absen_guru_delete/$1';
$route['admin_cabang/absen_siswa_add'] = 'admin_cabang/absen_siswa_add';
$route['admin_cabang/absen_siswa_edit/(:any)'] = 'admin_cabang/absen_siswa_edit/$1';
$route['admin_cabang/absen_siswa_delete/(:any)'] = 'admin_cabang/absen_siswa_delete/$1';

// ============= GURU ROUTES =============
// Dashboard & Umum
$route['guru/dashboard'] = 'guru/dashboard';
$route['guru/materi'] = 'guru/materi';
$route['guru/absen'] = 'guru/absen';

// Bank Soal & Ujian untuk Guru
$route['guru/bank_soal'] = 'guru/bank_soal';
$route['guru/daftar_ujian'] = 'guru/daftar_ujian';
$route['guru/kelola_soal_ujian/(:any)'] = 'guru/kelola_soal_ujian/$1';

// Hasil Ujian untuk Guru
$route['guru/hasil_ujian'] = 'guru/hasil_ujian';
$route['guru/detail_hasil_ujian/(:any)'] = 'guru/detail_hasil_ujian/$1';

// API / AJAX Routes untuk Guru
$route['guru/get_soal/(:any)'] = 'guru/get_soal/$1';
$route['guru/get_ujian/(:any)'] = 'guru/get_ujian/$1';
$route['guru/soal_add'] = 'guru/soal_add';
$route['guru/soal_edit/(:any)'] = 'guru/soal_edit/$1';
$route['guru/soal_delete/(:any)'] = 'guru/soal_delete/$1';
$route['guru/ujian_add'] = 'guru/ujian_add';
$route['guru/ujian_edit/(:any)'] = 'guru/ujian_edit/$1';
$route['guru/ujian_delete/(:any)'] = 'guru/ujian_delete/$1';
$route['guru/tambah_soal_ke_ujian'] = 'guru/tambah_soal_ke_ujian';
$route['guru/hapus_soal_dari_ujian'] = 'guru/hapus_soal_dari_ujian';

// ============= SISWA ROUTES =============
// Dashboard & Umum
$route['siswa/dashboard'] = 'siswa/dashboard';
$route['siswa/materi'] = 'siswa/materi';
$route['siswa/absen'] = 'siswa/absen';

// Ujian & Hasil untuk Siswa
$route['siswa/ujian/(:any)'] = 'siswa/ujian/$1';
$route['siswa/hasil_ujian'] = 'siswa/hasil_ujian';

// API / AJAX Routes untuk Siswa
$route['siswa/save_jawaban'] = 'siswa/save_jawaban';
$route['siswa/submit_ujian'] = 'siswa/submit_ujian';

// ============= SISWA ROUTES =============
// Dashboard & Umum
$route['siswa/dashboard'] = 'siswa/dashboard';
$route['siswa/materi'] = 'siswa/materi';
$route['siswa/absen'] = 'siswa/absen';
$route['siswa/ujian_cat'] = 'siswa/ujian_cat';  // Tambahkan baris ini

// Ujian & Hasil untuk Siswa
$route['siswa/ujian/(:any)'] = 'siswa/ujian/$1';
$route['siswa/hasil_ujian'] = 'siswa/hasil_ujian';

// API / AJAX Routes untuk Siswa
$route['siswa/save_jawaban'] = 'siswa/save_jawaban';
$route['siswa/submit_ujian'] = 'siswa/submit_ujian';

// API / AJAX Routes untuk Siswa
$route['siswa/save_jawaban'] = 'siswa/save_jawaban';
$route['siswa/submit_ujian'] = 'siswa/submit_ujian';
$route['siswa/export_pdf/(:any)'] = 'siswa/export_pdf/$1';  // Tambahkan baris ini

// Export PDF Ranking Super Admin
$route['super_admin/export_ranking_pdf/(:any)'] = 'super_admin/export_ranking_pdf/$1';
?>