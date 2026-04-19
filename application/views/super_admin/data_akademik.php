<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Data Akademik</h1>

    <div class="flex justify-between items-center mb-4">
    <a href="<?php echo base_url('super_admin/hasil_ujian'); ?>" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <a href="<?php echo base_url('super_admin/export_ranking_pdf/'.$ujian->id_ujian); ?>" 
       class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700" target="_blank">
        <i class="fas fa-file-pdf mr-2"></i>Export PDF
    </a>
</div>
    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
            <div class="flex items-end">
                <button type="button" onclick="openTambahSiswaModal()" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Siswa
                </button>
            </div>
        </form>
    </div>

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b">
            <div class="flex">
                <button id="tabSiswa" onclick="showTab('siswa')" class="px-6 py-3 text-sm font-medium border-b-2 border-blue-500 text-blue-600">
                    <i class="fas fa-user-graduate mr-2"></i>Data Siswa
                </button>
                <button id="tabGuru" onclick="showTab('guru')" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>Data Guru
                </button>
            </div>
        </div>

        <!-- Tabel Siswa -->
        <div id="siswaPanel" class="p-4">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">NIS</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Cabang</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Email</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($siswa_list as $siswa): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo $siswa->nis; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $siswa->nama_lengkap; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $siswa->kelas; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $siswa->nama_cabang; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $siswa->email; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <button onclick="editSiswa(<?php echo $siswa->id_siswa; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteSiswa(<?php echo $siswa->id_siswa; ?>)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($siswa_list)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data siswa</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Guru -->
        <div id="guruPanel" class="p-4 hidden">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Daftar Guru</h3>
                <button onclick="openTambahGuruModal()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Guru
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">NIP</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Guru</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Cabang</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Email</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($guru_list as $guru): ?>
                        <tr>
                            <td class="px-4 py-3 text-sm"><?php echo $guru->nip ?? '-'; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $guru->nama_lengkap; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $guru->mata_pelajaran ?? '-'; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $guru->nama_cabang; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $guru->email; ?></td>
                            <td class="px-4 py-3 text-sm text-center">
                                <button onclick="editGuru(<?php echo $guru->id_guru; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteGuru(<?php echo $guru->id_guru; ?>)" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($guru_list)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data guru</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Siswa -->
<div id="siswaModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="siswaModalTitle" class="text-lg font-bold">Tambah Siswa</h3>
            <button onclick="closeSiswaModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="siswaForm">
            <input type="hidden" id="siswa_id" name="siswa_id">
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">NIS <span class="text-red-500">*</span></label>
                    <input type="text" id="nis" name="nis" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">No. Telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon" class="w-full px-3 py-2 border rounded-lg">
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
                    <label class="block text-sm font-medium mb-1">Kelas <span class="text-red-500">*</span></label>
                    <input type="text" id="kelas" name="kelas" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nama Orang Tua</label>
                    <input type="text" id="nama_orang_tua" name="nama_orang_tua" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">No. Telepon Orang Tua</label>
                    <input type="text" id="no_telepon_orang_tua" name="no_telepon_orang_tua" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeSiswaModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah/Edit Guru -->
<div id="guruModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="guruModalTitle" class="text-lg font-bold">Tambah Guru</h3>
            <button onclick="closeGuruModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="guruForm">
            <input type="hidden" id="guru_id" name="guru_id">
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">NIP <span class="text-red-500">*</span></label>
                    <input type="text" id="nip" name="nip" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="guru_nama_lengkap" name="nama_lengkap" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="guru_email" name="email" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">No. Telepon</label>
                    <input type="text" id="guru_no_telepon" name="no_telepon" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Cabang <span class="text-red-500">*</span></label>
                    <select id="guru_id_cabang" name="id_cabang" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Pilih Cabang</option>
                        <?php foreach($cabang_list as $cabang): ?>
                        <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran <span class="text-red-500">*</span></label>
                    <input type="text" id="mata_pelajaran" name="mata_pelajaran" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Pendidikan Terakhir</label>
                <select id="pendidikan_terakhir" name="pendidikan_terakhir" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Pendidikan</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                    <option value="D3">D3</option>
                    <option value="D4">D4</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Password Baru <span class="text-gray-500 text-xs">(Kosongkan jika tidak ingin mengubah)</span></label>
                <input type="password" id="password" name="password" class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Minimal 4 karakter</p>
            </div>
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeGuruModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function showTab(tab) {
    if (tab === 'siswa') {
        document.getElementById('siswaPanel').classList.remove('hidden');
        document.getElementById('guruPanel').classList.add('hidden');
        document.getElementById('tabSiswa').classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabSiswa').classList.remove('text-gray-500');
        document.getElementById('tabGuru').classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabGuru').classList.add('text-gray-500');
    } else {
        document.getElementById('siswaPanel').classList.add('hidden');
        document.getElementById('guruPanel').classList.remove('hidden');
        document.getElementById('tabGuru').classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabGuru').classList.remove('text-gray-500');
        document.getElementById('tabSiswa').classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
        document.getElementById('tabSiswa').classList.add('text-gray-500');
    }
}

// ============= FUNGSI SISWA =============
let currentSiswaId = null;

function openTambahSiswaModal() {
    currentSiswaId = null;
    document.getElementById('siswaModalTitle').innerText = 'Tambah Siswa';
    document.getElementById('siswaForm').reset();
    document.getElementById('siswa_id').value = '';
    document.getElementById('siswaModal').classList.remove('hidden');
}

function editSiswa(id) {
    currentSiswaId = id;
    fetch('<?php echo base_url("super_admin/get_siswa/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const s = data.data;
                document.getElementById('siswaModalTitle').innerText = 'Edit Siswa';
                document.getElementById('siswa_id').value = s.id_siswa;
                document.getElementById('nis').value = s.nis;
                document.getElementById('nama_lengkap').value = s.nama_lengkap;
                document.getElementById('email').value = s.email;
                document.getElementById('no_telepon').value = s.no_telepon;
                document.getElementById('id_cabang').value = s.id_cabang;
                document.getElementById('kelas').value = s.kelas;
                document.getElementById('tempat_lahir').value = s.tempat_lahir;
                document.getElementById('tanggal_lahir').value = s.tanggal_lahir;
                document.getElementById('jenis_kelamin').value = s.jenis_kelamin;
                document.getElementById('nama_orang_tua').value = s.nama_orang_tua;
                document.getElementById('no_telepon_orang_tua').value = s.no_telepon_orang_tua;
                document.getElementById('alamat').value = s.alamat;
                document.getElementById('siswaModal').classList.remove('hidden');
            } else {
                alert('Gagal mengambil data siswa: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data siswa');
        });
}

function deleteSiswa(id) {
    if (confirm('Apakah Anda yakin ingin menghapus siswa ini?')) {
        fetch('<?php echo base_url("super_admin/siswa_delete/"); ?>' + id, { method: 'POST' })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus data');
            });
    }
}

function closeSiswaModal() {
    document.getElementById('siswaModal').classList.add('hidden');
}

document.getElementById('siswaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('siswa_id').value;
    const url = id ? '<?php echo base_url("super_admin/siswa_edit/"); ?>' + id : '<?php echo base_url("super_admin/siswa_add"); ?>';
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.password) alert('Siswa berhasil ditambahkan! Password: ' + data.password);
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan data');
        });
});

// ============= FUNGSI GURU =============
let currentGuruId = null;

function openTambahGuruModal() {
    currentGuruId = null;
    document.getElementById('guruModalTitle').innerText = 'Tambah Guru';
    document.getElementById('guruForm').reset();
    document.getElementById('guru_id').value = '';
    document.getElementById('password').value = '';
    document.getElementById('guruModal').classList.remove('hidden');
}

function editGuru(id) {
    currentGuruId = id;
    fetch('<?php echo base_url("super_admin/get_guru/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const g = data.data;
                document.getElementById('guruModalTitle').innerText = 'Edit Guru';
                document.getElementById('guru_id').value = g.id_guru;
                document.getElementById('nip').value = g.nip;
                document.getElementById('guru_nama_lengkap').value = g.nama_lengkap;
                document.getElementById('guru_email').value = g.email;
                document.getElementById('guru_no_telepon').value = g.no_telepon;
                document.getElementById('guru_id_cabang').value = g.id_cabang;
                document.getElementById('mata_pelajaran').value = g.mata_pelajaran;
                document.getElementById('pendidikan_terakhir').value = g.pendidikan_terakhir;
                document.getElementById('password').value = ''; // Kosongkan password
                document.getElementById('guruModal').classList.remove('hidden');
            } else {
                alert('Gagal mengambil data guru: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data guru');
        });
}

function deleteGuru(id) {
    if (confirm('Apakah Anda yakin ingin menghapus guru ini?')) {
        fetch('<?php echo base_url("super_admin/guru_delete/"); ?>' + id, { method: 'POST' })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus data');
            });
    }
}

function closeGuruModal() {
    document.getElementById('guruModal').classList.add('hidden');
}

document.getElementById('guruForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('guru_id').value;
    const url = id ? '<?php echo base_url("super_admin/guru_edit/"); ?>' + id : '<?php echo base_url("super_admin/guru_add"); ?>';
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.password) alert('Guru berhasil ditambahkan! Password: ' + data.password);
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan data');
        });
});
</script>