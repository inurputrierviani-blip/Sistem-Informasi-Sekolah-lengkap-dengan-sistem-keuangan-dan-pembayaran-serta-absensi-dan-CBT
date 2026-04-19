<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Hasil Ujian</h1>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Pilih Ujian</label>
                <select name="id_ujian" class="w-full px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="">-- Pilih Ujian --</option>
                    <?php foreach($ujian_list as $ujian): ?>
                    <option value="<?php echo $ujian->id_ujian; ?>" <?php echo ($this->input->get('id_ujian') == $ujian->id_ujian) ? 'selected' : ''; ?>>
                        <?php echo $ujian->nama_ujian; ?> (<?php echo $ujian->mata_pelajaran; ?> - <?php echo $ujian->kelas; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-end">
                <a href="<?php echo base_url('admin_cabang/hasil_ujian'); ?>" class="w-full bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 text-center">
                    <i class="fas fa-sync-alt mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Rekap Ujian -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-green-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-chart-line mr-2"></i>Rekapitulasi Hasil Ujian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Ujian</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Peserta</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Rata-rata</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Nilai Tertinggi</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Nilai Terendah</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($rekap)): ?>
                        <?php foreach($rekap as $r): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium"><?php echo $r->nama_ujian; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->mata_pelajaran; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($r->tanggal_mulai)); ?></td>
                            <td class="px-4 py-3 text-sm text-center"><?php echo $r->peserta ?? 0; ?></td>
                            <td class="px-4 py-3 text-sm text-center"><?php echo number_format($r->rata_rata ?? 0, 2); ?></td>
                            <td class="px-4 py-3 text-sm text-center text-green-600 font-semibold"><?php echo number_format($r->tertinggi ?? 0, 2); ?></td>
                            <td class="px-4 py-3 text-sm text-center text-red-600 font-semibold"><?php echo number_format($r->terendah ?? 0, 2); ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="<?php echo base_url('admin_cabang/detail_hasil_ujian/'.$r->id_ujian); ?>" class="bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 text-sm inline-block">
                                    <i class="fas fa-chart-bar mr-1"></i>Detail & Ranking
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada data hasil ujian</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>