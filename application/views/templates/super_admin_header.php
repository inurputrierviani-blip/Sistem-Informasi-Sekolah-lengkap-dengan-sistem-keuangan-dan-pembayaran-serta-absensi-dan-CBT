<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Aqilla Academics'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .sidebar { transition: all 0.3s; }
        .sidebar-item { 
            transition: all 0.2s; 
            display: flex; 
            align-items: center; 
            padding: 0.75rem 1rem; 
            color: #374151;
            text-decoration: none;
        }
        .sidebar-item:hover { 
            background-color: rgba(59, 130, 246, 0.1); 
            transform: translateX(5px);
        }
        .sidebar-item i { 
            width: 1.25rem; 
            margin-right: 0.75rem; 
        }
        .sidebar-item.active {
            background-color: rgba(59, 130, 246, 0.1);
            color: #2563eb;
            border-right: 3px solid #2563eb;
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-white shadow-lg fixed h-full overflow-y-auto z-10">
            <div class="p-4 border-b">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-600 rounded-lg p-2">
                        <span class="text-white font-bold text-xl">AQ</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-gray-800">Aqilla Academics</h1>
                        <p class="text-xs text-gray-500">Sistem Informasi</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-4 pb-20">
                <!-- Dashboard -->
                <a href="<?php echo base_url('super_admin/dashboard'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Laporan Keuangan -->
                <a href="<?php echo base_url('super_admin/laporan_keuangan'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'laporan_keuangan') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan Keuangan</span>
                </a>
                
                <!-- Data Akademik -->
                <a href="<?php echo base_url('super_admin/data_akademik'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'data_akademik') ? 'active' : ''; ?>">
                    <i class="fas fa-book-open"></i>
                    <span>Data Akademik</span>
                </a>
                
                <!-- Absen Guru & Siswa -->
                <a href="<?php echo base_url('super_admin/absen'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'absen') ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i>
                    <span>Absen Guru & Siswa</span>
                </a>
                
                <!-- Relasi Guru & Siswa -->
                <a href="<?php echo base_url('super_admin/relasi'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'relasi') ? 'active' : ''; ?>">
                    <i class="fas fa-handshake"></i>
                    <span>Relasi Guru & Siswa</span>
                </a>
                
                <!-- Bank Soal -->
                <a href="<?php echo base_url('super_admin/bank_soal'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'bank_soal') ? 'active' : ''; ?>">
                    <i class="fas fa-database"></i>
                    <span>Bank Soal</span>
                </a>
                
                <!-- Daftar Ujian -->
                <a href="<?php echo base_url('super_admin/daftar_ujian'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'daftar_ujian') ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Daftar Ujian</span>
                </a>
                
                <!-- Hasil Ujian -->
                <a href="<?php echo base_url('super_admin/hasil_ujian'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'hasil_ujian') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Hasil Ujian</span>
                </a>
                
                <!-- User Management -->
                <a href="<?php echo base_url('super_admin/user_management'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'user_management') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
                
                <!-- Settings -->
                <a href="<?php echo base_url('super_admin/settings'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'settings') ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                
                <!-- Tambah Cabang -->
                <a href="<?php echo base_url('super_admin/tambah_cabang'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'tambah_cabang') ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Cabang</span>
                </a>
                
                <!-- Logout -->
                <a href="<?php echo base_url('auth/logout'); ?>" class="sidebar-item text-red-600 hover:bg-red-50 mt-4">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow-sm px-6 py-3 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        <?php 
                        $segment = $this->uri->segment(2);
                        if ($segment == 'dashboard') echo 'Dashboard';
                        elseif ($segment == 'laporan_keuangan') echo 'Laporan Keuangan';
                        elseif ($segment == 'data_akademik') echo 'Data Akademik';
                        elseif ($segment == 'absen') echo 'Absensi';
                        elseif ($segment == 'relasi') echo 'Relasi Guru & Siswa';
                        elseif ($segment == 'bank_soal') echo 'Bank Soal';
                        elseif ($segment == 'daftar_ujian') echo 'Daftar Ujian';
                        elseif ($segment == 'hasil_ujian') echo 'Hasil Ujian';
                        elseif ($segment == 'user_management') echo 'User Management';
                        elseif ($segment == 'settings') echo 'Settings';
                        elseif ($segment == 'tambah_cabang') echo 'Tambah Cabang';
                        else echo 'Dashboard';
                        ?>
                    </h2>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold">SA</span>
                        </div>
                        <span class="text-sm font-medium text-gray-700"><?php echo $this->session->userdata('nama_lengkap'); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-6">