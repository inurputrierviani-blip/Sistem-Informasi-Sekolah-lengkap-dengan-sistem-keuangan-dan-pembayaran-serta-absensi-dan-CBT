<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Absensi Guru</h1>

    <!-- Form Absen Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Absen Hari Ini - <?php echo date('d/m/Y'); ?></h2>
        
        <?php if($absen_today): ?>
            <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                    <div>
                        <p class="text-green-700 font-semibold">Anda sudah absen hari ini</p>
                        <p class="text-sm text-green-600">Jam Masuk: <?php echo $absen_today->jam_masuk ?? '-'; ?> | Status: <?php echo ucfirst($absen_today->status); ?></p>
                        <?php if(!$absen_today->jam_pulang): ?>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="action" value="pulang">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded-lg text-sm">Absen Pulang</button>
                        </form>
                        <?php else: ?>
                        <p class="text-sm text-green-600">Jam Pulang: <?php echo $absen_today->jam_pulang; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="hidden" name="action" value="masuk">
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Keterangan</label>
                    <input type="text" name="keterangan" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-fingerprint mr-2"></i>Absen Masuk
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <!-- Riwayat Absen -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-history mr-2"></i>Riwayat Absen Bulan Ini</h2>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jam Masuk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jam Pulang</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($riwayat_absen)): ?>
                        <?php foreach($riwayat_absen as $absen): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($absen->tanggal)); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $absen->jam_masuk ?? '-'; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $absen->jam_pulang ?? '-'; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    <?php echo $absen->status == 'hadir' ? 'bg-green-100 text-green-800' : 
                                        ($absen->status == 'izin' ? 'bg-blue-100 text-blue-800' : 
                                        ($absen->status == 'sakit' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')); ?>">
                                    <?php echo ucfirst($absen->status); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm"><?php echo $absen->keterangan ?? '-'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada riwayat absen</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>