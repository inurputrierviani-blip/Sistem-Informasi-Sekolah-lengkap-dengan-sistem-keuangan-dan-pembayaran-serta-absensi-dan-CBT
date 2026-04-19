<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Hasil Ujian</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-chart-line mr-2"></i>Riwayat Hasil Ujian</h2>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Ujian</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Nilai</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Grade</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($hasil_list)): ?>
                        <?php foreach($hasil_list as $index => $hasil): ?>
                        <?php 
                            // Tentukan grade berdasarkan nilai
                            if($hasil->nilai >= 90) $grade = 'A+';
                            elseif($hasil->nilai >= 85) $grade = 'A';
                            elseif($hasil->nilai >= 80) $grade = 'A-';
                            elseif($hasil->nilai >= 75) $grade = 'B+';
                            elseif($hasil->nilai >= 70) $grade = 'B';
                            elseif($hasil->nilai >= 60) $grade = 'C';
                            else $grade = 'D';
                        ?>
                        <tr>
                            <td class="px-4 py-3 text-sm text-center"><?php echo $index + 1; ?></td>
                            <td class="px-4 py-3 text-sm font-medium"><?php echo $hasil->nama_ujian; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $hasil->mata_pelajaran; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($hasil->tanggal_selesai)); ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-3 py-1 rounded-full text-white font-bold 
                                    <?php echo $hasil->nilai >= 85 ? 'bg-green-600' : ($hasil->nilai >= 70 ? 'bg-blue-600' : 'bg-red-600'); ?>">
                                    <?php echo number_format($hasil->nilai, 2); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-center font-bold"><?php echo $grade; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Selesai
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="<?php echo base_url('siswa/export_pdf/'.$hasil->id_hasil); ?>" 
                                   class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 text-sm inline-block"
                                   target="_blank">
                                    <i class="fas fa-file-pdf mr-1"></i>Cetak PDF
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada hasil ujian</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>