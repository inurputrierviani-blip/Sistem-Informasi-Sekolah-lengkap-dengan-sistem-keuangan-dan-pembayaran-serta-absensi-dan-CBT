<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Ujian</h1>
        <button onclick="openTambahUjianModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Buat Ujian Baru
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Cabang</label>
                <select name="cabang" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua Status</option>
                    <option value="draft">Draft</option>
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
            <div class="flex items-end">
                <a href="<?php echo base_url('super_admin/daftar_ujian'); ?>" class="w-full bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 text-center">
                    <i class="fas fa-sync-alt mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Ujian -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Ujian</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Cabang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Durasi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jumlah Soal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal Mulai</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal Selesai</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($ujian_list)): ?>
                    <?php foreach($ujian_list as $index => $ujian): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                        <td class="px-4 py-3 text-sm font-medium"><?php echo $ujian->nama_ujian; ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo $ujian->mata_pelajaran; ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo $ujian->kelas; ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo $ujian->nama_cabang ?? '-'; ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo $ujian->durasi; ?> menit</td>
                        <td class="px-4 py-3 text-sm text-center"><?php echo $ujian->jumlah_soal ?? 0; ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_mulai)); ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y H:i', strtotime($ujian->tanggal_selesai)); ?></td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php 
                                if($ujian->status == 'aktif') echo 'bg-green-100 text-green-800';
                                elseif($ujian->status == 'draft') echo 'bg-yellow-100 text-yellow-800';
                                else echo 'bg-gray-100 text-gray-800';
                                ?>">
                                <?php echo ucfirst($ujian->status); ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-center">
                            <a href="<?php echo base_url('super_admin/kelola_soal_ujian/'.$ujian->id_ujian); ?>" class="text-purple-600 hover:text-purple-800 mr-2" title="Kelola Soal">
                                <i class="fas fa-list"></i>
                            </a>
                            <button onclick="editUjian(<?php echo $ujian->id_ujian; ?>)" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteUjian(<?php echo $ujian->id_ujian; ?>)" class="text-red-600 hover:text-red-800" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                            Belum ada data ujian
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit Ujian -->
<div id="ujianModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="ujianModalTitle" class="text-lg font-bold">Buat Ujian Baru</h3>
            <button onclick="closeUjianModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="ujianForm">
            <input type="hidden" id="ujian_id" name="ujian_id">
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nama Ujian <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_ujian" name="nama_ujian" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran <span class="text-red-500">*</span></label>
                    <input type="text" id="mata_pelajaran" name="mata_pelajaran" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Kelas <span class="text-red-500">*</span></label>
                    <input type="text" id="kelas" name="kelas" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Durasi (menit) <span class="text-red-500">*</span></label>
                    <input type="number" id="durasi" name="durasi" required min="1" value="60" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Cabang <span class="text-red-500">*</span></label>
                    <select id="id_cabang" name="id_cabang" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Pilih Cabang</option>
                        <?php foreach($cabang_list as $cabang): ?>
                        <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Guru</label>
                    <select id="id_guru" name="id_guru" class="w-full px-3 py-2 border rounded-lg">
                        <option value="1">Admin (Default)</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                    <input type="time" id="jam_mulai" name="jam_mulai" required value="08:00" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Jam Selesai <span class="text-red-500">*</span></label>
                    <input type="time" id="jam_selesai" name="jam_selesai" required value="09:00" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select id="status" name="status" class="w-full px-3 py-2 border rounded-lg">
                    <option value="draft">Draft</option>
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeUjianModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentUjianId = null;

function openTambahUjianModal() {
    currentUjianId = null;
    document.getElementById('ujianModalTitle').innerText = 'Buat Ujian Baru';
    document.getElementById('ujianForm').reset();
    document.getElementById('ujian_id').value = '';
    
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date(Date.now() + 86400000).toISOString().split('T')[0];
    document.getElementById('tanggal_mulai').value = today;
    document.getElementById('tanggal_selesai').value = tomorrow;
    document.getElementById('jam_mulai').value = '08:00';
    document.getElementById('jam_selesai').value = '09:00';
    
    document.getElementById('ujianModal').classList.remove('hidden');
}

function editUjian(id) {
    currentUjianId = id;
    fetch('<?php echo base_url("super_admin/get_ujian/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const u = data.data;
                document.getElementById('ujianModalTitle').innerText = 'Edit Ujian';
                document.getElementById('ujian_id').value = u.id_ujian;
                document.getElementById('nama_ujian').value = u.nama_ujian;
                document.getElementById('mata_pelajaran').value = u.mata_pelajaran;
                document.getElementById('kelas').value = u.kelas;
                document.getElementById('durasi').value = u.durasi;
                document.getElementById('id_cabang').value = u.id_cabang;
                document.getElementById('status').value = u.status;
                
                // Split datetime
                const tanggalMulai = u.tanggal_mulai.split(' ');
                const tanggalSelesai = u.tanggal_selesai.split(' ');
                document.getElementById('tanggal_mulai').value = tanggalMulai[0];
                document.getElementById('jam_mulai').value = tanggalMulai[1];
                document.getElementById('tanggal_selesai').value = tanggalSelesai[0];
                document.getElementById('jam_selesai').value = tanggalSelesai[1];
                
                document.getElementById('ujianModal').classList.remove('hidden');
            }
        });
}

function deleteUjian(id) {
    if (confirm('Apakah Anda yakin ingin menghapus ujian ini? Semua data terkait ujian (soal, hasil) akan ikut terhapus.')) {
        fetch('<?php echo base_url("super_admin/ujian_delete/"); ?>' + id, {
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

function closeUjianModal() {
    document.getElementById('ujianModal').classList.add('hidden');
}

document.getElementById('ujianForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('ujian_id').value;
    const url = id ? '<?php echo base_url("super_admin/ujian_edit/"); ?>' + id : '<?php echo base_url("super_admin/ujian_add"); ?>';
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.id_ujian) {
                    alert('Ujian berhasil dibuat! Silakan tambahkan soal ke ujian ini.');
                    window.location.href = '<?php echo base_url("super_admin/kelola_soal_ujian/"); ?>' + data.id_ujian;
                } else {
                    location.reload();
                }
            } else {
                alert(data.message);
            }
        });
});
</script>