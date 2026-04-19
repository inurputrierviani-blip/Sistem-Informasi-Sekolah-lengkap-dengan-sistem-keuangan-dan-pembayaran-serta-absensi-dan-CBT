<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Ujian Online CAT</h1>

    <!-- Ujian Aktif -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="bg-blue-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-hourglass-half mr-2"></i>Ujian Yang Tersedia</h2>
        </div>
        <div class="p-4">
            <?php if(!empty($daftar_ujian)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach($daftar_ujian as $ujian): ?>
                    <div class="border rounded-lg p-4 hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="font-bold text-lg text-blue-600"><?php echo $ujian->nama_ujian; ?></h3>
                            <span class="px-2 py-1 bg-green-100 text-green-600 text-xs rounded-full">Aktif</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-book mr-1"></i> <?php echo $ujian->mata_pelajaran; ?>
                        </p>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-clock mr-1"></i> Durasi: <?php echo $ujian->durasi; ?> menit
                        </p>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> Mulai: <?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_mulai)); ?>
                        </p>
                        <p class="text-sm text-gray-600 mb-4">
                            <i class="fas fa-calendar-check mr-1"></i> Selesai: <?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_selesai)); ?>
                        </p>
                        <p class="text-sm text-gray-600 mb-4">
                            <i class="fas fa-question-circle mr-1"></i> Jumlah Soal: <?php echo $ujian->jumlah_soal ?? 0; ?> soal
                        </p>
                        <a href="<?php echo base_url('siswa/ujian/'.$ujian->id_ujian); ?>" 
                           class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-play mr-2"></i>Mulai Ujian
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-400 text-5xl mb-3"></i>
                    <p class="text-gray-500">Tidak ada ujian yang tersedia saat ini</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Riwayat Ujian -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-purple-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-history mr-2"></i>Riwayat Ujian</h2>
        </div>
        <div class="overflow-x-auto p-4">
            <?php if(!empty($riwayat_ujian)): ?>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Ujian</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Nilai</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($riwayat_ujian as $hasil): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium"><?php echo $hasil->nama_ujian; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $hasil->mata_pelajaran; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y H:i', strtotime($hasil->tanggal_selesai)); ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-3 py-1 rounded-full text-white font-bold 
                                    <?php echo $hasil->nilai >= 85 ? 'bg-green-600' : ($hasil->nilai >= 70 ? 'bg-blue-600' : 'bg-red-600'); ?>">
                                    <?php echo number_format($hasil->nilai, 2); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-chart-line text-gray-400 text-5xl mb-3"></i>
                    <p class="text-gray-500">Belum ada riwayat ujian</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>