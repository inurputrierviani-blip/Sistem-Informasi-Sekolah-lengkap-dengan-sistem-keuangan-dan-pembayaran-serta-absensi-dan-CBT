<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navbar -->
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="bg-blue-600 rounded-lg p-2 mr-3">
                                <span class="text-white font-bold text-xl">AQ</span>
                            </div>
                            <span class="text-xl font-bold text-gray-800">Aqilla Academics</span>
                            <span class="ml-3 px-2 py-1 bg-red-100 text-red-600 text-xs rounded-full">Super Admin</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-600 text-xl cursor-pointer"></i>
                            <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full px-1">0</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold">SA</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700"><?php echo $user['nama_lengkap']; ?></p>
                                <p class="text-xs text-gray-500">Super Administrator</p>
                            </div>
                        </div>
                        <a href="<?php echo base_url('auth/logout'); ?>" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-8 text-white">
                <h1 class="text-2xl font-bold mb-2">Selamat Datang, <?php echo $user['nama_lengkap']; ?>!</h1>
                <p class="text-blue-100">Selamat datang di Sistem Informasi Aqilla Academics. Anda login sebagai Super Admin dengan akses penuh ke seluruh cabang.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Cabang</p>
                            <p class="text-3xl font-bold text-gray-800">3</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <i class="fas fa-building text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Siswa</p>
                            <p class="text-3xl font-bold text-gray-800">0</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Guru</p>
                            <p class="text-3xl font-bold text-gray-800">0</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-3">
                            <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Admin</p>
                            <p class="text-3xl font-bold text-gray-800">0</p>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-user-cog text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-chart-line text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Laporan Keuangan</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola pemasukan dan pengeluaran per cabang</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-book text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Data Akademik</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola data akademik semua cabang</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-purple-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-clock text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Absensi</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola absen guru dan siswa</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-database text-yellow-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Bank Soal</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola bank soal untuk ujian CAT</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-red-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-chart-bar text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Hasil Ujian</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Lihat hasil ujian dan perankingan siswa</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
                    <div class="flex items-center mb-4">
                        <div class="bg-indigo-100 rounded-lg p-3 mr-4">
                            <i class="fas fa-user-friends text-indigo-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">User Management</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Kelola semua user dan hak akses</p>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="mt-8 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-3">
                    <p class="text-gray-500 text-center py-4">Belum ada aktivitas terbaru</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>