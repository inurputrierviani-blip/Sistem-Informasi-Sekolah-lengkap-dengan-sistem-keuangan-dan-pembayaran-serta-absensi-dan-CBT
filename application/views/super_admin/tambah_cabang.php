<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Cabang</h1>
        <button onclick="openAddCabangModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Cabang
        </button>
    </div>

    <!-- Daftar Cabang -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($cabang_list as $cabang): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-4">
                <h3 class="text-white font-bold text-lg"><?php echo $cabang->nama_cabang; ?></h3>
                <p class="text-blue-100 text-sm">Kode: <?php echo $cabang->kode_cabang; ?></p>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <p class="text-gray-600 text-sm mb-1">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <?php echo $cabang->alamat; ?>
                    </p>
                    <?php if($cabang->telepon): ?>
                    <p class="text-gray-600 text-sm">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <?php echo $cabang->telepon; ?>
                    </p>
                    <?php endif; ?>
                </div>
                <div class="flex justify-between items-center pt-3 border-t">
                    <span class="px-2 py-1 text-xs rounded-full <?php echo $cabang->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $cabang->status ? 'Aktif' : 'Nonaktif'; ?>
                    </span>
                    <div>
                        <button onclick="editCabang(<?php echo $cabang->id_cabang; ?>)" class="text-blue-600 hover:text-blue-800 mr-3">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteCabang(<?php echo $cabang->id_cabang; ?>)" class="text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Tambah/Edit Cabang -->
<div id="cabangModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="cabangModalTitle" class="text-lg font-bold text-gray-900">Tambah Cabang</h3>
            <button onclick="closeCabangModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="cabangForm">
            <input type="hidden" id="cabang_id" name="cabang_id">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Cabang</label>
                <input type="text" id="kode_cabang" name="kode_cabang" required value="<?php echo $kode_otomatis; ?>" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Cabang</label>
                <input type="text" id="nama_cabang" name="nama_cabang" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea id="alamat" name="alamat" required rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Telepon</label>
                <input type="text" id="telepon" name="telepon" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email_cabang" name="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select id="status_cabang" name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeCabangModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentCabangId = null;

function openAddCabangModal() {
    currentCabangId = null;
    document.getElementById('cabangModalTitle').innerText = 'Tambah Cabang';
    document.getElementById('cabangForm').reset();
    document.getElementById('cabang_id').value = '';
    document.getElementById('kode_cabang').value = '<?php echo $kode_otomatis; ?>';
    document.getElementById('cabangModal').classList.remove('hidden');
}

function editCabang(id) {
    currentCabangId = id;
    fetch('<?php echo base_url("super_admin/get_cabang/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const cabang = data.data;
                document.getElementById('cabangModalTitle').innerText = 'Edit Cabang';
                document.getElementById('cabang_id').value = cabang.id_cabang;
                document.getElementById('kode_cabang').value = cabang.kode_cabang;
                document.getElementById('nama_cabang').value = cabang.nama_cabang;
                document.getElementById('alamat').value = cabang.alamat;
                document.getElementById('telepon').value = cabang.telepon || '';
                document.getElementById('email_cabang').value = cabang.email || '';
                document.getElementById('status_cabang').value = cabang.status;
                document.getElementById('cabangModal').classList.remove('hidden');
            }
        });
}

function deleteCabang(id) {
    if (confirm('Apakah Anda yakin ingin menghapus cabang ini? Semua data terkait cabang akan terpengaruh.')) {
        fetch('<?php echo base_url("super_admin/cabang_delete/"); ?>' + id, {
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

function closeCabangModal() {
    document.getElementById('cabangModal').classList.add('hidden');
}

document.getElementById('cabangForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const cabangId = document.getElementById('cabang_id').value;
    const url = cabangId ? '<?php echo base_url("super_admin/cabang_edit/"); ?>' + cabangId : '<?php echo base_url("super_admin/cabang_add"); ?>';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert(data.errors || data.message);
        }
    });
});
</script>