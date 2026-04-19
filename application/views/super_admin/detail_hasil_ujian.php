<div class="container mx-auto px-4">
    <div class="mb-6">
        <a href="<?php echo base_url('super_admin/hasil_ujian'); ?>" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Hasil Ujian
        </a>
    </div>

    <!-- Info Ujian -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800"><?php echo $ujian->nama_ujian; ?></h1>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-500">Mata Pelajaran</p>
                        <p class="font-semibold"><?php echo $ujian->mata_pelajaran; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kelas</p>
                        <p class="font-semibold"><?php echo $ujian->kelas; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Durasi</p>
                        <p class="font-semibold"><?php echo $ujian->durasi; ?> menit</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Jumlah Soal</p>
                        <p class="font-semibold"><?php echo $ujian->jumlah_soal ?? 0; ?> soal</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Mulai</p>
                        <p class="font-semibold"><?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_mulai)); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Selesai</p>
                        <p class="font-semibold"><?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_selesai)); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-semibold">
                            <span class="px-2 py-1 text-xs rounded-full <?php echo $ujian->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                <?php echo ucfirst($ujian->status); ?>
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Peserta</p>
                        <p class="font-semibold"><?php echo count($ranking); ?> siswa</p>
                    </div>
                </div>
            </div>
            <button onclick="exportToPDF()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i>Export PDF
            </button>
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal Selesai</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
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
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y H:i', strtotime($r->tanggal_selesai)); ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-users text-4xl mb-2 block"></i>
                                Belum ada siswa yang mengikuti ujian ini
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik -->
    <?php if(!empty($ranking)): 
        $rata_rata = array_sum(array_column($ranking, 'nilai')) / count($ranking);
        $nilai_tertinggi = max(array_column($ranking, 'nilai'));
        $nilai_terendah = min(array_column($ranking, 'nilai'));
        $lulus = count(array_filter($ranking, function($r) { return $r->nilai >= 70; }));
        $persen_lulus = ($lulus / count($ranking)) * 100;
    ?>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">Rata-rata Nilai</p>
            <p class="text-2xl font-bold text-blue-600"><?php echo number_format($rata_rata, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">Nilai Tertinggi</p>
            <p class="text-2xl font-bold text-green-600"><?php echo number_format($nilai_tertinggi, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">Nilai Terendah</p>
            <p class="text-2xl font-bold text-red-600"><?php echo number_format($nilai_terendah, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-gray-500 text-sm">Tingkat Kelulusan</p>
            <p class="text-2xl font-bold text-purple-600"><?php echo number_format($persen_lulus, 1); ?>%</p>
            <p class="text-xs text-gray-500">(<?php echo $lulus; ?>/<?php echo count($ranking); ?> siswa)</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function exportToPDF() {
    window.location.href = '<?php echo base_url("super_admin/export_ranking_pdf/".$ujian->id_ujian); ?>';
}
</script>