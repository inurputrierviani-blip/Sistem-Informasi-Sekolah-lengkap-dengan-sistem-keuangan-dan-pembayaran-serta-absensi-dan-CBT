<div class="container mx-auto px-4">
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-lg shadow-lg p-6 mb-8 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang, <?php echo $nama_lengkap; ?>!</h1>
        <p class="text-green-100">Selamat datang di Sistem Informasi Aqilla Academics. Anda login sebagai Guru.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Soal</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_soal; ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-database text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Ujian</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_ujian; ?></p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-file-alt text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Materi</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_materi; ?></p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-book text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Status Absen</p>
                    <p class="text-2xl font-bold">
                        <?php 
                        if($absen_status == 'belum_absen'):
                            echo '<span class="text-red-500">Belum</span>';
                        elseif($absen_status == 'hadir'):
                            echo '<span class="text-green-500">Hadir</span>';
                        elseif($absen_status == 'izin'):
                            echo '<span class="text-blue-500">Izin</span>';
                        elseif($absen_status == 'sakit'):
                            echo '<span class="text-yellow-500">Sakit</span>';
                        else:
                            echo '<span class="text-gray-500">' . ucfirst($absen_status) . '</span>';
                        endif;
                        ?>
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-clock text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Ujian Aktif -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="bg-blue-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-hourglass-half mr-2"></i>Ujian Aktif</h2>
        </div>
        <div class="p-4">
            <?php if(!empty($ujian_aktif)): ?>
                <div class="space-y-3">
                    <?php foreach($ujian_aktif as $ujian): ?>
                    <div class="border rounded-lg p-3 flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold"><?php echo $ujian->nama_ujian; ?></h3>
                            <p class="text-sm text-gray-500"><?php echo $ujian->mata_pelajaran; ?> | Kelas <?php echo $ujian->kelas; ?></p>
                            <p class="text-xs text-gray-400">Durasi: <?php echo $ujian->durasi; ?> menit</p>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-600 text-xs rounded-full">Aktif</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Tidak ada ujian aktif</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="<?php echo base_url('guru/materi'); ?>" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center">
            <div class="bg-blue-100 rounded-full p-4 w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-upload text-blue-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Upload Materi</h3>
            <p class="text-sm text-gray-500 mt-1">Upload materi pembelajaran untuk siswa</p>
        </a>
        
        <a href="<?php echo base_url('guru/bank_soal'); ?>" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center">
            <div class="bg-purple-100 rounded-full p-4 w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-plus-circle text-purple-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Buat Soal</h3>
            <p class="text-sm text-gray-500 mt-1">Buat soal untuk bank soal</p>
        </a>
        
        <a href="<?php echo base_url('guru/daftar_ujian'); ?>" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition text-center">
            <div class="bg-green-100 rounded-full p-4 w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-alt text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Buat Ujian</h3>
            <p class="text-sm text-gray-500 mt-1">Buat ujian baru untuk siswa</p>
        </a>
    </div>
</div>