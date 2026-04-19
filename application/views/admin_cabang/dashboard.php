<div class="container mx-auto px-4">
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-lg shadow-lg p-6 mb-8 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang, <?php echo $this->session->userdata('nama_lengkap'); ?>!</h1>
        <p class="text-green-100">Selamat datang di Sistem Informasi Aqilla Academics. Anda login sebagai Admin Cabang <?php echo $cabang->nama_cabang; ?>.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_siswa; ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-user-graduate text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Guru</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_guru; ?></p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Admin</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_admin; ?></p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-user-cog text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Keuangan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Keuangan Tahun <?php echo date('Y'); ?></h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center pb-2 border-b">
                    <span class="text-gray-600">Total Pemasukan</span>
                    <span class="text-green-600 font-bold">Rp <?php echo number_format($summary['total_pemasukan'], 0, ',', '.'); ?></span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b">
                    <span class="text-gray-600">Total Pengeluaran</span>
                    <span class="text-red-600 font-bold">Rp <?php echo number_format($summary['total_pengeluaran'], 0, ',', '.'); ?></span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-gray-700 font-semibold">Saldo</span>
                    <span class="text-blue-600 font-bold text-lg">Rp <?php echo number_format($summary['saldo'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Grafik Keuangan <?php echo date('Y'); ?></h2>
            <canvas id="keuanganChart" height="200"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartData = <?php echo json_encode($chart_data); ?>;
const ctx = document.getElementById('keuanganChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.map(d => d.bulan),
        datasets: [
            {
                label: 'Pemasukan',
                data: chartData.map(d => d.pemasukan),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Pengeluaran',
                data: chartData.map(d => d.pengeluaran),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            }
        }
    }
});
</script>