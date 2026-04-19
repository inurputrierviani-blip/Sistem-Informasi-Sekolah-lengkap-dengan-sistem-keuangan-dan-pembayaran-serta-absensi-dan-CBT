<div class="container mx-auto px-4">
    <div class="mb-6">
        <a href="<?php echo base_url('guru/hasil_ujian'); ?>" class="text-green-600 hover:text-green-800">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Hasil Ujian
        </a>
    </div>

    <!-- Info Ujian -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $ujian->nama_ujian; ?></h1>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div><span class="text-gray-500">Mata Pelajaran:</span> <?php echo $ujian->mata_pelajaran; ?></div>
            <div><span class="text-gray-500">Kelas:</span> <?php echo $ujian->kelas; ?></div>
            <div><span class="text-gray-500">Durasi:</span> <?php echo $ujian->durasi; ?> menit</div>
            <div><span class="text-gray-500">Jumlah Soal:</span> <?php echo $ujian->jumlah_soal ?? 0; ?> soal</div>
            <div><span class="text-gray-500">Total Peserta:</span> <?php echo count($ranking); ?> siswa</div>
        </div>
    </div>

    <!-- Ranking Siswa -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-trophy mr-2"></i>Ranking & Hasil Ujian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Ranking</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">NIS</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($ranking)): ?>
                        <?php foreach($ranking as $index => $r): ?>
                        <tr class="border-b hover:bg-gray-50 <?php echo $index == 0 ? 'bg-yellow-50' : ''; ?>">
                            <td class="px-4 py-3 text-sm text-center font-bold">
                                <?php if($index == 0): ?>
                                    <span class="text-yellow-500 text-xl">🥇</span>
                                <?php elseif($index == 1): ?>
                                    <span class="text-gray-400 text-xl">🥈</span>
                                <?php elseif($index == 2): ?>
                                    <span class="text-amber-600 text-xl">🥉</span>
                                <?php else: ?>
                                    <span class="text-gray-500"><?php echo $index + 1; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->nis; ?></td>
                            <td class="px-4 py-3 text-sm font-medium"><?php echo $r->nama_siswa; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->kelas; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-3 py-1 rounded-full text-white font-bold 
                                    <?php 
                                    if($r->nilai >= 85) echo 'bg-green-600';
                                    elseif($r->nilai >= 70) echo 'bg-blue-600';
                                    elseif($r->nilai >= 60) echo 'bg-yellow-600';
                                    else echo 'bg-red-600';
                                    ?>">
                                    <?php echo number_format($r->nilai, 2); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada siswa yang mengikuti ujian ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>