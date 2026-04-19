<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Laporan Keuangan</h1>
    
    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form id="filterForm" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cabang</label>
                <select name="cabang" class="w-full px-3 py-2 border rounded-lg focus:ring-blue-500">
                    <option value="">Semua Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>" <?php echo $selected_cabang == $cabang->id_cabang ? 'selected' : ''; ?>>
                        <?php echo $cabang->nama_cabang; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                <select name="periode" id="periode" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Periode</option>
                    <option value="hari" <?php echo $filter['periode'] == 'hari' ? 'selected' : ''; ?>>Hari Ini</option>
                    <option value="bulan" <?php echo $filter['periode'] == 'bulan' ? 'selected' : ''; ?>>Bulan Ini</option>
                    <option value="tahun" <?php echo $filter['periode'] == 'tahun' ? 'selected' : ''; ?>>Tahun Ini</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="<?php echo $filter['tanggal_mulai']; ?>" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="<?php echo $filter['tanggal_selesai']; ?>" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">&nbsp;</label>
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-green-600">Rp <?php echo number_format($summary['total_pemasukan'], 0, ',', '.'); ?></p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-arrow-down text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-600">Rp <?php echo number_format($summary['total_pengeluaran'], 0, ',', '.'); ?></p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-arrow-up text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Saldo</p>
                    <p class="text-2xl font-bold text-blue-600">Rp <?php echo number_format($summary['saldo'], 0, ',', '.'); ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Chart -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Grafik Pemasukan & Pengeluaran <?php echo date('Y'); ?></h2>
        <canvas id="keuanganChart" height="100"></canvas>
    </div>
    
    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b">
            <div class="flex">
                <button id="tabPemasukan" onclick="showTab('pemasukan')" class="px-6 py-3 text-sm font-medium border-b-2 border-blue-500 text-blue-600">
                    <i class="fas fa-plus-circle mr-2"></i>Pemasukan
                </button>
                <button id="tabPengeluaran" onclick="showTab('pengeluaran')" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">
                    <i class="fas fa-minus-circle mr-2"></i>Pengeluaran
                </button>
            </div>
        </div>
        
        <!-- Tabel Pemasukan -->
        <div id="pemasukanPanel" class="p-4">
            <div class="flex justify-between items-center mb-4">
                <div class="flex space-x-2">
                    <input type="text" id="searchPemasukan" placeholder="Cari nama atau rincian..." class="px-3 py-2 border rounded-lg w-64">
                    <button onclick="filterPemasukan()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cari</button>
                </div>
                <div class="flex space-x-2">
                    <button onclick="exportExcel('pemasukan')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                    <button onclick="exportPDF('pemasukan')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </button>
                    <button onclick="printPage('pemasukan')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-print mr-2"></i>Print
                    </button>
                    <button onclick="openPemasukanModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>Tambah Pemasukan
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Anak</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Rincian</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pemasukanTableBody">
                        <?php foreach($pemasukan as $index => $p): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($p->tanggal)); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $p->nama_anak; ?></td>
                            <td class="px-4 py-3 text-sm text-right">Rp <?php echo number_format($p->jumlah, 0, ',', '.'); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo ucfirst($p->metode_pembayaran); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $p->rincian; ?></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full <?php echo $p->status == 'lunas' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo ucfirst($p->status); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-center">
                                <button onclick="editPemasukan(<?php echo $p->id_pemasukan; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deletePemasukan(<?php echo $p->id_pemasukan; ?>)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Tabel Pengeluaran -->
        <div id="pengeluaranPanel" class="p-4 hidden">
            <div class="flex justify-between items-center mb-4">
                <div class="flex space-x-2">
                    <input type="text" id="searchPengeluaran" placeholder="Cari keterangan..." class="px-3 py-2 border rounded-lg w-64">
                    <button onclick="filterPengeluaran()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cari</button>
                </div>
                <div class="flex space-x-2">
                    <button onclick="exportExcel('pengeluaran')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                    <button onclick="exportPDF('pengeluaran')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </button>
                    <button onclick="printPage('pengeluaran')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-print mr-2"></i>Print
                    </button>
                    <button onclick="openPengeluaranModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-plus mr-2"></i>Tambah Pengeluaran
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Keterangan</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kategori</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pengeluaranTableBody">
                        <?php foreach($pengeluaran as $index => $pg): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($pg->tanggal)); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $pg->keterangan; ?></td>
                            <td class="px-4 py-3 text-sm text-right">Rp <?php echo number_format($pg->jumlah, 0, ',', '.'); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo ucfirst($pg->metode); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $pg->kategori; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <button onclick="editPengeluaran(<?php echo $pg->id_pengeluaran; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deletePengeluaran(<?php echo $pg->id_pengeluaran; ?>)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pemasukan -->
<div id="pemasukanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="pemasukanModalTitle" class="text-lg font-bold">Tambah Pemasukan</h3>
            <button onclick="closePemasukanModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="pemasukanForm">
            <input type="hidden" id="pemasukan_id" name="pemasukan_id">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Cabang</label>
                <select id="pemasukan_cabang" name="id_cabang" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" id="pemasukan_tanggal" name="tanggal" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Nama Anak</label>
                <input type="text" id="pemasukan_nama_anak" name="nama_anak" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Jumlah</label>
                <input type="text" id="pemasukan_jumlah" name="jumlah" required class="w-full px-3 py-2 border rounded-lg format-rupiah">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                <select id="pemasukan_metode" name="metode_pembayaran" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                    <option value="kartu_kredit">Kartu Kredit</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Rincian</label>
                <textarea id="pemasukan_rincian" name="rincian" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <input type="text" id="pemasukan_kategori" name="kategori" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select id="pemasukan_status" name="status" class="w-full px-3 py-2 border rounded-lg">
                    <option value="lunas">Lunas</option>
                    <option value="pending">Pending</option>
                    <option value="batal">Batal</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closePemasukanModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pengeluaran -->
<div id="pengeluaranModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="pengeluaranModalTitle" class="text-lg font-bold">Tambah Pengeluaran</h3>
            <button onclick="closePengeluaranModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="pengeluaranForm">
            <input type="hidden" id="pengeluaran_id" name="pengeluaran_id">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Cabang</label>
                <select id="pengeluaran_cabang" name="id_cabang" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" id="pengeluaran_tanggal" name="tanggal" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Keterangan</label>
                <textarea id="pengeluaran_keterangan" name="keterangan" required rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Jumlah</label>
                <input type="text" id="pengeluaran_jumlah" name="jumlah" required class="w-full px-3 py-2 border rounded-lg format-rupiah">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Metode</label>
                <select id="pengeluaran_metode" name="metode" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <input type="text" id="pengeluaran_kategori" name="kategori" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closePengeluaranModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let keuanganChart = null;

// Initialize Chart
function initChart() {
    const ctx = document.getElementById('keuanganChart').getContext('2d');
    const chartData = <?php echo json_encode($chart_data); ?>;
    
    keuanganChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.bulan),
            datasets: [{
                label: 'Pemasukan',
                data: chartData.map(d => d.pemasukan),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Pengeluaran',
                data: chartData.map(d => d.pengeluaran),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            let value = context.raw;
                            return label + ': Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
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
}

// Tab functions
function showTab(tab) {
    if (tab === 'pemasukan') {
        document.getElementById('pemasukanPanel').classList.remove('hidden');
        document.getElementById('pengeluaranPanel').classList.add('hidden');
        document.getElementById('tabPemasukan').classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabPemasukan').classList.remove('text-gray-500');
        document.getElementById('tabPengeluaran').classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabPengeluaran').classList.add('text-gray-500');
    } else {
        document.getElementById('pemasukanPanel').classList.add('hidden');
        document.getElementById('pengeluaranPanel').classList.remove('hidden');
        document.getElementById('tabPengeluaran').classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabPengeluaran').classList.remove('text-gray-500');
        document.getElementById('tabPemasukan').classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabPemasukan').classList.add('text-gray-500');
    }
}

// Export functions
function exportExcel(tipe) {
    const params = new URLSearchParams(window.location.search);
    window.location.href = '<?php echo base_url("super_admin/export_excel/"); ?>' + tipe + '?' + params.toString();
}

function exportPDF(tipe) {
    const params = new URLSearchParams(window.location.search);
    window.location.href = '<?php echo base_url("super_admin/export_pdf/"); ?>' + tipe + '?' + params.toString();
}

function printPage(tipe) {
    const params = new URLSearchParams(window.location.search);
    window.open('<?php echo base_url("super_admin/export_pdf/"); ?>' + tipe + '?' + params.toString(), '_blank');
}

// Format Rupiah
function formatRupiah(angka) {
    let number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return rupiah;
}

// Apply format rupiah on input
document.querySelectorAll('.format-rupiah').forEach(input => {
    input.addEventListener('keyup', function(e) {
        this.value = formatRupiah(this.value);
    });
});

// Pemasukan CRUD
function openPemasukanModal() {
    document.getElementById('pemasukanModalTitle').innerText = 'Tambah Pemasukan';
    document.getElementById('pemasukanForm').reset();
    document.getElementById('pemasukan_id').value = '';
    document.getElementById('pemasukan_tanggal').value = new Date().toISOString().split('T')[0];
    document.getElementById('pemasukanModal').classList.remove('hidden');
}

function editPemasukan(id) {
    fetch('<?php echo base_url("super_admin/get_pemasukan/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const p = data.data;
                document.getElementById('pemasukanModalTitle').innerText = 'Edit Pemasukan';
                document.getElementById('pemasukan_id').value = p.id_pemasukan;
                document.getElementById('pemasukan_cabang').value = p.id_cabang;
                document.getElementById('pemasukan_tanggal').value = p.tanggal;
                document.getElementById('pemasukan_nama_anak').value = p.nama_anak;
                document.getElementById('pemasukan_jumlah').value = formatRupiah(p.jumlah.toString());
                document.getElementById('pemasukan_metode').value = p.metode_pembayaran;
                document.getElementById('pemasukan_rincian').value = p.rincian;
                document.getElementById('pemasukan_kategori').value = p.kategori;
                document.getElementById('pemasukan_status').value = p.status;
                document.getElementById('pemasukanModal').classList.remove('hidden');
            }
        });
}

function deletePemasukan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        fetch('<?php echo base_url("super_admin/pemasukan_delete/"); ?>' + id, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
}

function closePemasukanModal() {
    document.getElementById('pemasukanModal').classList.add('hidden');
}

// Pengeluaran CRUD
function openPengeluaranModal() {
    document.getElementById('pengeluaranModalTitle').innerText = 'Tambah Pengeluaran';
    document.getElementById('pengeluaranForm').reset();
    document.getElementById('pengeluaran_id').value = '';
    document.getElementById('pengeluaran_tanggal').value = new Date().toISOString().split('T')[0];
    document.getElementById('pengeluaranModal').classList.remove('hidden');
}

function editPengeluaran(id) {
    fetch('<?php echo base_url("super_admin/get_pengeluaran/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const pg = data.data;
                document.getElementById('pengeluaranModalTitle').innerText = 'Edit Pengeluaran';
                document.getElementById('pengeluaran_id').value = pg.id_pengeluaran;
                document.getElementById('pengeluaran_cabang').value = pg.id_cabang;
                document.getElementById('pengeluaran_tanggal').value = pg.tanggal;
                document.getElementById('pengeluaran_keterangan').value = pg.keterangan;
                document.getElementById('pengeluaran_jumlah').value = formatRupiah(pg.jumlah.toString());
                document.getElementById('pengeluaran_metode').value = pg.metode;
                document.getElementById('pengeluaran_kategori').value = pg.kategori;
                document.getElementById('pengeluaranModal').classList.remove('hidden');
            }
        });
}

function deletePengeluaran(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        fetch('<?php echo base_url("super_admin/pengeluaran_delete/"); ?>' + id, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
}

function closePengeluaranModal() {
    document.getElementById('pengeluaranModal').classList.add('hidden');
}

// Form submissions
document.getElementById('pemasukanForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('pemasukan_id').value;
    const url = id ? '<?php echo base_url("super_admin/pemasukan_edit/"); ?>' + id : '<?php echo base_url("super_admin/pemasukan_add"); ?>';
    
    // Remove dots from jumlah for submission
    let jumlah = formData.get('jumlah');
    formData.set('jumlah', jumlah.replace(/\./g, ''));
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                alert(data.message);
            }
        });
});

document.getElementById('pengeluaranForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('pengeluaran_id').value;
    const url = id ? '<?php echo base_url("super_admin/pengeluaran_edit/"); ?>' + id : '<?php echo base_url("super_admin/pengeluaran_add"); ?>';
    
    let jumlah = formData.get('jumlah');
    formData.set('jumlah', jumlah.replace(/\./g, ''));
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                alert(data.message);
            }
        });
});

// Filter functions
function filterPemasukan() {
    const search = document.getElementById('searchPemasukan').value.toLowerCase();
    const rows = document.querySelectorAll('#pemasukanTableBody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
}

function filterPengeluaran() {
    const search = document.getElementById('searchPengeluaran').value.toLowerCase();
    const rows = document.querySelectorAll('#pengeluaranTableBody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
}

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    initChart();
    
    // Get tab from URL hash
    if (window.location.hash === '#pengeluaran') {
        showTab('pengeluaran');
    }
});
</script>