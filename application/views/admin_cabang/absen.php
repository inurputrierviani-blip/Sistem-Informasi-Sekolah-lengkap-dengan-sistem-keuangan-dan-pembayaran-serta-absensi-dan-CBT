<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Absensi</h1>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="<?php echo $filter['tanggal']; ?>" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Bulan</label>
                <select name="bulan" class="w-full px-3 py-2 border rounded-lg">
                    <?php for($i=1; $i<=12; $i++): ?>
                    <option value="<?php echo str_pad($i,2,'0',STR_PAD_LEFT); ?>" <?php echo $filter['bulan'] == str_pad($i,2,'0',STR_PAD_LEFT) ? 'selected' : ''; ?>>
                        <?php echo date('F', mktime(0,0,0,$i,1)); ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tahun</label>
                <select name="tahun" class="w-full px-3 py-2 border rounded-lg">
                    <?php for($i=date('Y')-2; $i<=date('Y')+1; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $filter['tahun'] == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <select name="kelas" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua Kelas</option>
                    <?php foreach($kelas_list as $kelas): ?>
                    <option value="<?php echo $kelas; ?>" <?php echo $filter['kelas'] == $kelas ? 'selected' : ''; ?>><?php echo $kelas; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b">
            <div class="flex">
                <button id="tabGuru" onclick="showTab('guru')" class="px-6 py-3 text-sm font-medium border-b-2 border-green-500 text-green-600">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>Absen Guru
                </button>
                <button id="tabSiswa" onclick="showTab('siswa')" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">
                    <i class="fas fa-users mr-2"></i>Absen Siswa
                </button>
            </div>
        </div>

        <!-- Tabel Absen Guru -->
        <div id="guruPanel" class="p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Daftar Absen Guru</h3>
                <button onclick="openAbsenGuruModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Absen Guru
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Guru</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jam Masuk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jam Pulang</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($absen_guru)): ?>
                            <?php foreach($absen_guru as $index => $absen): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->nama_lengkap; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->mata_pelajaran ?? '-'; ?></td>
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
                                <td class="px-4 py-3 text-sm text-center">
                                    <button onclick="editAbsenGuru(<?php echo $absen->id_absen; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteAbsenGuru(<?php echo $absen->id_absen; ?>)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada data absen guru</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Absen Siswa -->
        <div id="siswaPanel" class="p-4 hidden">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Daftar Absen Siswa</h3>
                <button onclick="openAbsenSiswaModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Absen Siswa
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">NIS</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Jam Masuk</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($absen_siswa)): ?>
                            <?php foreach($absen_siswa as $index => $absen): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->nis; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->nama_lengkap; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->kelas; ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($absen->tanggal)); ?></td>
                                <td class="px-4 py-3 text-sm"><?php echo $absen->jam_masuk ?? '-'; ?></td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?php echo $absen->status == 'hadir' ? 'bg-green-100 text-green-800' : 
                                            ($absen->status == 'izin' ? 'bg-blue-100 text-blue-800' : 
                                            ($absen->status == 'sakit' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')); ?>">
                                        <?php echo ucfirst($absen->status); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <button onclick="editAbsenSiswa(<?php echo $absen->id_absen; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteAbsenSiswa(<?php echo $absen->id_absen; ?>)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada data absen siswa</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Absen Guru -->
<div id="absenGuruModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="absenGuruModalTitle" class="text-lg font-bold">Tambah Absen Guru</h3>
            <button onclick="closeAbsenGuruModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="absenGuruForm">
            <input type="hidden" id="absen_guru_id" name="absen_guru_id">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Pilih Guru <span class="text-red-500">*</span></label>
                <select id="id_guru" name="id_guru" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Guru</option>
                    <?php foreach($guru_list as $guru): ?>
                    <option value="<?php echo $guru->id_guru; ?>"><?php echo $guru->nama_lengkap; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="absen_guru_tanggal" name="tanggal" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Jam Masuk</label>
                    <input type="time" id="jam_masuk" name="jam_masuk" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jam Pulang</label>
                    <input type="time" id="jam_pulang" name="jam_pulang" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
                <select id="absen_guru_status" name="status" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Keterangan</label>
                <textarea id="absen_guru_keterangan" name="keterangan" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeAbsenGuruModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah/Edit Absen Siswa -->
<div id="absenSiswaModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="absenSiswaModalTitle" class="text-lg font-bold">Tambah Absen Siswa</h3>
            <button onclick="closeAbsenSiswaModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="absenSiswaForm">
            <input type="hidden" id="absen_siswa_id" name="absen_siswa_id">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Pilih Siswa <span class="text-red-500">*</span></label>
                <select id="id_siswa" name="id_siswa" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Pilih Siswa</option>
                    <?php foreach($siswa_list as $siswa): ?>
                    <option value="<?php echo $siswa->id_siswa; ?>"><?php echo $siswa->nama_lengkap; ?> (<?php echo $siswa->nis; ?> - <?php echo $siswa->kelas; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="absen_siswa_tanggal" name="tanggal" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Jam Masuk</label>
                <input type="time" id="jam_masuk_siswa" name="jam_masuk" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
                <select id="absen_siswa_status" name="status" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Keterangan</label>
                <textarea id="absen_siswa_keterangan" name="keterangan" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeAbsenSiswaModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function showTab(tab) {
    if (tab === 'guru') {
        document.getElementById('guruPanel').classList.remove('hidden');
        document.getElementById('siswaPanel').classList.add('hidden');
        document.getElementById('tabGuru').classList.add('border-b-2', 'border-green-500', 'text-green-600');
        document.getElementById('tabGuru').classList.remove('text-gray-500');
        document.getElementById('tabSiswa').classList.remove('border-b-2', 'border-green-500', 'text-green-600');
        document.getElementById('tabSiswa').classList.add('text-gray-500');
    } else {
        document.getElementById('guruPanel').classList.add('hidden');
        document.getElementById('siswaPanel').classList.remove('hidden');
        document.getElementById('tabSiswa').classList.add('border-b-2', 'border-green-500', 'text-green-600');
        document.getElementById('tabSiswa').classList.remove('text-gray-500');
        document.getElementById('tabGuru').classList.remove('border-b-2', 'border-green-500', 'text-green-600');
        document.getElementById('tabGuru').classList.add('text-gray-500');
    }
}

// ============= FUNGSI ABSEN GURU =============
function openAbsenGuruModal() {
    document.getElementById('absenGuruModalTitle').innerText = 'Tambah Absen Guru';
    document.getElementById('absenGuruForm').reset();
    document.getElementById('absen_guru_id').value = '';
    document.getElementById('absen_guru_tanggal').value = new Date().toISOString().split('T')[0];
    document.getElementById('absenGuruModal').classList.remove('hidden');
}

function editAbsenGuru(id) {
    fetch('<?php echo base_url("admin_cabang/get_absen_guru/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const a = data.data;
                document.getElementById('absenGuruModalTitle').innerText = 'Edit Absen Guru';
                document.getElementById('absen_guru_id').value = a.id_absen;
                document.getElementById('id_guru').value = a.id_guru;
                document.getElementById('absen_guru_tanggal').value = a.tanggal;
                document.getElementById('jam_masuk').value = a.jam_masuk;
                document.getElementById('jam_pulang').value = a.jam_pulang;
                document.getElementById('absen_guru_status').value = a.status;
                document.getElementById('absen_guru_keterangan').value = a.keterangan;
                document.getElementById('absenGuruModal').classList.remove('hidden');
            }
        });
}

function deleteAbsenGuru(id) {
    if (confirm('Apakah Anda yakin ingin menghapus absen guru ini?')) {
        fetch('<?php echo base_url("admin_cabang/absen_guru_delete/"); ?>' + id, { method: 'POST' })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') location.reload();
                else alert(data.message);
            });
    }
}

function closeAbsenGuruModal() {
    document.getElementById('absenGuruModal').classList.add('hidden');
}

document.getElementById('absenGuruForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('absen_guru_id').value;
    const url = id ? '<?php echo base_url("admin_cabang/absen_guru_edit/"); ?>' + id : '<?php echo base_url("admin_cabang/absen_guru_add"); ?>';
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') location.reload();
            else alert(data.message);
        });
});

// ============= FUNGSI ABSEN SISWA =============
function openAbsenSiswaModal() {
    document.getElementById('absenSiswaModalTitle').innerText = 'Tambah Absen Siswa';
    document.getElementById('absenSiswaForm').reset();
    document.getElementById('absen_siswa_id').value = '';
    document.getElementById('absen_siswa_tanggal').value = new Date().toISOString().split('T')[0];
    document.getElementById('absenSiswaModal').classList.remove('hidden');
}

function editAbsenSiswa(id) {
    fetch('<?php echo base_url("admin_cabang/get_absen_siswa/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const a = data.data;
                document.getElementById('absenSiswaModalTitle').innerText = 'Edit Absen Siswa';
                document.getElementById('absen_siswa_id').value = a.id_absen;
                document.getElementById('id_siswa').value = a.id_siswa;
                document.getElementById('absen_siswa_tanggal').value = a.tanggal;
                document.getElementById('jam_masuk_siswa').value = a.jam_masuk;
                document.getElementById('absen_siswa_status').value = a.status;
                document.getElementById('absen_siswa_keterangan').value = a.keterangan;
                document.getElementById('absenSiswaModal').classList.remove('hidden');
            }
        });
}

function deleteAbsenSiswa(id) {
    if (confirm('Apakah Anda yakin ingin menghapus absen siswa ini?')) {
        fetch('<?php echo base_url("admin_cabang/absen_siswa_delete/"); ?>' + id, { method: 'POST' })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') location.reload();
                else alert(data.message);
            });
    }
}

function closeAbsenSiswaModal() {
    document.getElementById('absenSiswaModal').classList.add('hidden');
}

document.getElementById('absenSiswaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('absen_siswa_id').value;
    const url = id ? '<?php echo base_url("admin_cabang/absen_siswa_edit/"); ?>' + id : '<?php echo base_url("admin_cabang/absen_siswa_add"); ?>';
    
    fetch(url, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') location.reload();
            else alert(data.message);
        });
});
</script>