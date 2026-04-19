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
            background-color: rgba(245, 158, 11, 0.1); 
            transform: translateX(5px);
        }
        .sidebar-item i { 
            width: 1.25rem; 
            margin-right: 0.75rem; 
        }
        .sidebar-item.active {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border-right: 3px solid #d97706;
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-white shadow-lg fixed h-full overflow-y-auto z-10">
            <div class="p-4 border-b">
                <div class="flex items-center space-x-3">
                    <div class="bg-yellow-600 rounded-lg p-2">
                        <span class="text-white font-bold text-xl">AQ</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-gray-800">Aqilla Academics</h1>
                        <p class="text-xs text-gray-500">Siswa Panel</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-4 pb-20">
                <!-- Dashboard -->
                <a href="<?php echo base_url('siswa/dashboard'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Materi -->
                <a href="<?php echo base_url('siswa/materi'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'materi') ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i>
                    <span>Materi</span>
                </a>
                
                <!-- Ujian Online CAT -->
                <a href="<?php echo base_url('siswa/ujian_cat'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'ujian_cat') ? 'active' : ''; ?>">
                    <i class="fas fa-laptop-code"></i>
                    <span>Ujian Online CAT</span>
                </a>
                
                <!-- Hasil Ujian -->
                <a href="<?php echo base_url('siswa/hasil_ujian'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'hasil_ujian') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Hasil Ujian</span>
                </a>
                
                <!-- Absensi -->
                <a href="<?php echo base_url('siswa/absen'); ?>" class="sidebar-item <?php echo ($this->uri->segment(2) == 'absen') ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i>
                    <span>Absensi</span>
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
                        elseif ($segment == 'materi') echo 'Materi Pembelajaran';
                        elseif ($segment == 'ujian_cat') echo 'Ujian Online CAT';
                        elseif ($segment == 'hasil_ujian') echo 'Hasil Ujian';
                        elseif ($segment == 'absen') echo 'Absensi';
                        else echo 'Dashboard';
                        ?>
                    </h2>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-yellow-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold"><?php echo substr($this->session->userdata('nama_lengkap'), 0, 2); ?></span>
                        </div>
                        <span class="text-sm font-medium text-gray-700"><?php echo $this->session->userdata('nama_lengkap'); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-6">