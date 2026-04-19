<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Overview</h1>
    
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Cabang</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo isset($total_cabang) ? $total_cabang : 0; ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo isset($total_siswa) ? $total_siswa : 0; ?></p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Guru</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo isset($total_guru) ? $total_guru : 0; ?></p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Admin Cabang</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo isset($total_admin) ? $total_admin : 0; ?></p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts & Financial Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Statistik per Cabang</h2>
            <canvas id="cabangChart" height="200"></canvas>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Keuangan per Cabang</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Cabang</th>
                            <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600">Pemasukan</th>
                            <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600">Pengeluaran</th>
                            <th class="px-4 py-2 text-right text-sm font-semibold text-gray-600">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($keuangan_per_cabang) && is_array($keuangan_per_cabang) && !empty($keuangan_per_cabang)): ?>
                            <?php foreach($keuangan_per_cabang as $k): ?>
                            <tr class="border-b">
                                <td class="px-4 py-2 text-sm"><?php echo isset($k->nama_cabang) ? $k->nama_cabang : '-'; ?></td>
                                <td class="px-4 py-2 text-sm text-right text-green-600">
                                    Rp <?php echo isset($k->total_pemasukan) ? number_format($k->total_pemasukan, 0, ',', '.') : '0'; ?>
                                </td>
                                <td class="px-4 py-2 text-sm text-right text-red-600">
                                    Rp <?php echo isset($k->total_pengeluaran) ? number_format($k->total_pengeluaran, 0, ',', '.') : '0'; ?>
                                </td>
                                <td class="px-4 py-2 text-sm text-right font-semibold">
                                    Rp <?php echo isset($k->total_pemasukan) && isset($k->total_pengeluaran) ? number_format($k->total_pemasukan - $k->total_pengeluaran, 0, ',', '.') : '0'; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr class="border-b">
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada data keuangan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Cabang Details -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Detail Cabang</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if(isset($cabang_list) && is_array($cabang_list) && !empty($cabang_list)): ?>
                <?php foreach($cabang_list as $cabang): ?>
                <div class="border rounded-lg p-4 hover:shadow-lg transition">
                    <h3 class="font-bold text-lg text-blue-600"><?php echo isset($cabang->nama_cabang) ? $cabang->nama_cabang : '-'; ?></h3>
                    <p class="text-sm text-gray-600 mt-1"><?php echo isset($cabang->alamat) ? $cabang->alamat : '-'; ?></p>
                    <div class="mt-3 flex justify-between text-sm">
                        <span class="text-gray-600">Siswa: <strong><?php echo isset($cabang->total_siswa) ? $cabang->total_siswa : 0; ?></strong></span>
                        <span class="text-gray-600">Guru: <strong><?php echo isset($cabang->total_guru) ? $cabang->total_guru : 0; ?></strong></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-8 text-gray-500">Belum ada data cabang</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart untuk statistik cabang
    const ctx = document.getElementById('cabangChart').getContext('2d');
    
    <?php if(isset($cabang_list) && is_array($cabang_list) && !empty($cabang_list)): ?>
    const cabangNames = <?php echo json_encode(array_column($cabang_list, 'nama_cabang')); ?>;
    const siswaCounts = <?php echo json_encode(array_column($cabang_list, 'total_siswa')); ?>;
    const guruCounts = <?php echo json_encode(array_column($cabang_list, 'total_guru')); ?>;
    <?php else: ?>
    const cabangNames = [];
    const siswaCounts = [];
    const guruCounts = [];
    <?php endif; ?>
    
    const cabangChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: cabangNames,
            datasets: [{
                label: 'Jumlah Siswa',
                data: siswaCounts,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Jumlah Guru',
                data: guruCounts,
                backgroundColor: 'rgba(153, 102, 255, 0.5)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>