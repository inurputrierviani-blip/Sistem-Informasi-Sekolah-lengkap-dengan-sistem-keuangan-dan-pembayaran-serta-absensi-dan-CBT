<div class="container mx-auto px-4">
    <div class="bg-gradient-to-r from-yellow-600 to-orange-600 rounded-lg shadow-lg p-6 mb-8 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang, <?php echo $nama_lengkap; ?>!</h1>
        <p class="text-yellow-100">Selamat datang di Sistem Informasi Aqilla Academics. Anda login sebagai Siswa.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">NIS</p>
                    <p class="text-xl font-bold text-gray-800"><?php echo $nis; ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-id-card text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Kelas</p>
                    <p class="text-xl font-bold text-gray-800"><?php echo $kelas; ?></p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Status Absen</p>
                    <p class="text-xl font-bold">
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
                            <p class="text-sm text-gray-500"><?php echo $ujian->mata_pelajaran; ?></p>
                            <p class="text-xs text-gray-400">Durasi: <?php echo $ujian->durasi; ?> menit</p>
                        </div>
                        <a href="<?php echo base_url('siswa/ujian/'.$ujian->id_ujian); ?>" 
                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                            <i class="fas fa-play mr-1"></i>Mulai Ujian
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Tidak ada ujian aktif</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Materi Terbaru -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="bg-purple-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-book mr-2"></i>Materi Terbaru</h2>
        </div>
        <div class="p-4">
            <?php if(!empty($materi_terbaru)): ?>
                <div class="space-y-3">
                    <?php foreach($materi_terbaru as $materi): ?>
                    <div class="border rounded-lg p-3">
                        <h3 class="font-semibold"><?php echo $materi->judul; ?></h3>
                        <p class="text-sm text-gray-500"><?php echo substr($materi->deskripsi, 0, 100); ?>...</p>
                        <div class="flex space-x-3 mt-2">
                            <?php if($materi->file_path): ?>
                            <a href="<?php echo base_url('uploads/materi/'.$materi->file_path); ?>" target="_blank" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            <?php endif; ?>
                            <?php if($materi->link_video): ?>
                            <a href="<?php echo $materi->link_video; ?>" target="_blank" 
                               class="text-red-600 hover:text-red-800 text-sm">
                                <i class="fab fa-youtube mr-1"></i>Tonton Video
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Belum ada materi</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hasil Ujian Terbaru -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-green-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-chart-bar mr-2"></i>Hasil Ujian Terbaru</h2>
        </div>
        <div class="p-4">
            <?php if(!empty($hasil_terbaru)): ?>
                <div class="space-y-3">
                    <?php foreach(array_slice($hasil_terbaru, 0, 5) as $hasil): ?>
                    <div class="border rounded-lg p-3 flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold"><?php echo $hasil->nama_ujian; ?></h3>
                            <p class="text-sm text-gray-500"><?php echo date('d/m/Y', strtotime($hasil->tanggal_selesai)); ?></p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-white font-bold 
                            <?php echo $hasil->nilai >= 85 ? 'bg-green-600' : ($hasil->nilai >= 70 ? 'bg-blue-600' : 'bg-red-600'); ?>">
                            <?php echo number_format($hasil->nilai, 2); ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Belum ada hasil ujian</p>
            <?php endif; ?>
        </div>
    </div>
</div>