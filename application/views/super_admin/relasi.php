<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Relasi Guru & Siswa</h1>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Cabang</label>
                <select name="cabang" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>" <?php echo $selected_cabang == $cabang->id_cabang ? 'selected' : ''; ?>>
                        <?php echo $cabang->nama_cabang; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <select name="kelas" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua Kelas</option>
                    <?php foreach($kelas_list as $kelas): ?>
                    <option value="<?php echo $kelas; ?>" <?php echo $selected_kelas == $kelas ? 'selected' : ''; ?>>
                        <?php echo $kelas; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tombol Tambah Data -->
    <div class="flex justify-end space-x-3 mb-6">
        <button onclick="openTambahGuruModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Tambah Guru
        </button>
        <button onclick="openTambahSiswaModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Tambah Siswa
        </button>
        <button onclick="openTambahRelasiModal()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
            <i class="fas fa-link mr-2"></i>Tambah Relasi
        </button>
    </div>

    <!-- Tabel Relasi -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-handshake mr-2"></i>Daftar Relasi Guru & Siswa</h2>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Guru</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">NIS</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody id="relasiTableBody">
                    <?php if(!empty($relasi_list)): ?>
                        <?php foreach($relasi_list as $index => $r): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                            <td class="px-4 py-3 text-sm font-medium"><?php echo $r->guru_nama; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->mata_pelajaran ?? '-'; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->siswa_nama; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->nis; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $r->kelas; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <button onclick="deleteRelasi(<?php echo $r->id_relasi; ?>)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i> Hapus Relasi
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada relasi guru & siswa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- View Relasi per Guru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Relasi per Guru -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-chalkboard-teacher mr-2"></i>Siswa per Guru</h2>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Pilih Guru</label>
                    <select id="pilih_guru" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach($guru_list as $guru): ?>
                        <option value="<?php echo $guru->id_guru; ?>"><?php echo $guru->nama_lengkap; ?> (<?php echo $guru->mata_pelajaran ?? '-'; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="siswa_by_guru" class="mt-3 space-y-2">
                    <p class="text-gray-500 text-center py-4">Pilih guru untuk melihat daftar siswa</p>
                </div>
            </div>
        </div>

        <!-- Relasi per Siswa -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-user-graduate mr-2"></i>Guru per Siswa</h2>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Pilih Siswa</label>
                    <select id="pilih_siswa" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">-- Pilih Siswa --</option>
                        <?php foreach($siswa_list as $siswa): ?>
                        <option value="<?php echo $siswa->id_siswa; ?>"><?php echo $siswa->nama_lengkap; ?> (<?php echo $siswa->nis; ?> - <?php echo $siswa->kelas; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="guru_by_siswa" class="mt-3 space-y-2">
                    <p class="text-gray-500 text-center py-4">Pilih siswa untuk melihat daftar guru</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Relasi -->
    <div id="tambahRelasiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Tambah Relasi Guru & Siswa</h3>
                <button onclick="closeTambahRelasiModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="tambahRelasiForm">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Pilih Guru</label>
                    <select id="relasi_guru" name="id_guru" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach($guru_list as $guru): ?>
                        <option value="<?php echo $guru->id_guru; ?>"><?php echo $guru->nama_lengkap; ?> (<?php echo $guru->mata_pelajaran ?? '-'; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Pilih Siswa</label>
                    <select id="relasi_siswa" name="id_siswa" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">-- Pilih Siswa --</option>
                        <?php foreach($siswa_list as $siswa): ?>
                        <option value="<?php echo $siswa->id_siswa; ?>"><?php echo $siswa->nama_lengkap; ?> (<?php echo $siswa->nis; ?> - <?php echo $siswa->kelas; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeTambahRelasiModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg">Simpan Relasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// View siswa per guru
document.getElementById('pilih_guru').addEventListener('change', function() {
    const id_guru = this.value;
    if (id_guru) {
        fetch('<?php echo base_url("super_admin/get_relasi_by_guru/"); ?>' + id_guru)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('siswa_by_guru');
                if (data.status === 'success' && data.data.length > 0) {
                    let html = '<div class="border rounded-lg p-3"><ul class="space-y-2">';
                    data.data.forEach(siswa => {
                        html += `<li class="flex justify-between items-center border-b pb-2">
                                    <span><strong>${siswa.siswa_nama}</strong> (${siswa.nis} - ${siswa.kelas})</span>
                                </li>`;
                    });
                    html += '</ul></div>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<p class="text-gray-500 text-center py-4">Belum ada siswa yang terkait dengan guru ini</p>';
                }
            });
    } else {
        document.getElementById('siswa_by_guru').innerHTML = '<p class="text-gray-500 text-center py-4">Pilih guru untuk melihat daftar siswa</p>';
    }
});

// View guru per siswa
document.getElementById('pilih_siswa').addEventListener('change', function() {
    const id_siswa = this.value;
    if (id_siswa) {
        fetch('<?php echo base_url("super_admin/get_relasi_by_siswa/"); ?>' + id_siswa)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('guru_by_siswa');
                if (data.status === 'success' && data.data.length > 0) {
                    let html = '<div class="border rounded-lg p-3"><ul class="space-y-2">';
                    data.data.forEach(guru => {
                        html += `<li class="flex justify-between items-center border-b pb-2">
                                    <span><strong>${guru.guru_nama}</strong> (${guru.mata_pelajaran || '-'})</span>
                                </li>`;
                    });
                    html += '</ul></div>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<p class="text-gray-500 text-center py-4">Belum ada guru yang terkait dengan siswa ini</p>';
                }
            });
    } else {
        document.getElementById('guru_by_siswa').innerHTML = '<p class="text-gray-500 text-center py-4">Pilih siswa untuk melihat daftar guru</p>';
    }
});

// Modal Relasi
function openTambahRelasiModal() {
    document.getElementById('tambahRelasiForm').reset();
    document.getElementById('tambahRelasiModal').classList.remove('hidden');
}

function closeTambahRelasiModal() {
    document.getElementById('tambahRelasiModal').classList.add('hidden');
}

document.getElementById('tambahRelasiForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('<?php echo base_url("super_admin/relasi_add"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Relasi berhasil ditambahkan');
            location.reload();
        } else {
            alert(data.message);
        }
    });
});

function deleteRelasi(id) {
    if (confirm('Apakah Anda yakin ingin menghapus relasi ini?')) {
        fetch('<?php echo base_url("super_admin/relasi_delete/"); ?>' + id, {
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

// Modal Tambah Guru (redirect ke halaman data akademik)
function openTambahGuruModal() {
    window.location.href = '<?php echo base_url("super_admin/data_akademik"); ?>';
}

// Modal Tambah Siswa (redirect ke halaman data akademik)
function openTambahSiswaModal() {
    window.location.href = '<?php echo base_url("super_admin/data_akademik"); ?>';
}
</script>