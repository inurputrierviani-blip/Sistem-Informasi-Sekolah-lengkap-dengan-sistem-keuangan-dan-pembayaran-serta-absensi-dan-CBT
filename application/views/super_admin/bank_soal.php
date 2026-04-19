<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Bank Soal</h1>
        <button onclick="openSoalModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>Tambah Soal
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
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
                <label class="block text-sm font-medium mb-1">Mata Pelajaran</label>
                <select name="mata_pelajaran" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua</option>
                    <?php foreach($mata_pelajaran as $mapel): ?>
                    <option value="<?php echo $mapel; ?>" <?php echo $filter['mata_pelajaran'] == $mapel ? 'selected' : ''; ?>>
                        <?php echo $mapel; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <select name="kelas" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Semua</option>
                    <?php foreach($kelas_list as $kelas): ?>
                    <option value="<?php echo $kelas; ?>" <?php echo $filter['kelas'] == $kelas ? 'selected' : ''; ?>>
                        <?php echo $kelas; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Cari</label>
                <input type="text" name="search" value="<?php echo $filter['search']; ?>" placeholder="Cari soal..." class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Soal -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kelas</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Pertanyaan</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Bobot</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($soal_list as $index => $soal): ?>
                <tr>
                    <td class="px-4 py-3 text-sm"><?php echo $index + 1; ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo $soal->mata_pelajaran; ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo $soal->kelas; ?></td>
                    <td class="px-4 py-3 text-sm max-w-md truncate"><?php echo substr($soal->pertanyaan, 0, 100); ?>...</td>
                    <td class="px-4 py-3 text-sm text-center"><?php echo $soal->bobot_nilai; ?></td>
                    <td class="px-4 py-3 text-sm text-center">
                        <button onclick="viewSoal(<?php echo $soal->id_soal; ?>)" class="text-green-600 hover:text-green-800 mr-2" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editSoal(<?php echo $soal->id_soal; ?>)" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteSoal(<?php echo $soal->id_soal; ?>)" class="text-red-600 hover:text-red-800" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($soal_list)): ?>
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data soal</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Soal -->
<div id="soalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="soalModalTitle" class="text-lg font-bold">Tambah Soal</h3>
            <button onclick="closeSoalModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="soalForm">
            <input type="hidden" id="soal_id" name="soal_id">
            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Cabang</label>
                    <select id="soal_cabang" name="id_cabang" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Pilih Cabang</option>
                        <?php foreach($cabang_list as $cabang): ?>
                        <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mata Pelajaran</label>
                    <input type="text" id="soal_mapel" name="mata_pelajaran" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Kelas</label>
                    <input type="text" id="soal_kelas" name="kelas" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Bobot Nilai</label>
                    <input type="number" id="soal_bobot" name="bobot_nilai" value="1" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Pertanyaan</label>
                <textarea id="soal_pertanyaan" name="pertanyaan" required rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Pilihan A</label>
                    <input type="text" id="soal_a" name="pilihan_a" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pilihan B</label>
                    <input type="text" id="soal_b" name="pilihan_b" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Pilihan C</label>
                    <input type="text" id="soal_c" name="pilihan_c" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pilihan D</label>
                    <input type="text" id="soal_d" name="pilihan_d" required class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Pilihan E (Opsional)</label>
                    <input type="text" id="soal_e" name="pilihan_e" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jawaban Benar</label>
                    <select id="soal_jawaban" name="jawaban_benar" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeSoalModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Lihat Soal -->
<div id="viewSoalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Detail Soal</h3>
            <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="viewSoalContent"></div>
        <div class="flex justify-end mt-4">
            <button onclick="closeViewModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Tutup</button>
        </div>
    </div>
</div>

<script>
let currentSoalId = null;

function openSoalModal() {
    currentSoalId = null;
    document.getElementById('soalModalTitle').innerText = 'Tambah Soal';
    document.getElementById('soalForm').reset();
    document.getElementById('soal_id').value = '';
    document.getElementById('soalModal').classList.remove('hidden');
}

function editSoal(id) {
    currentSoalId = id;
    fetch('<?php echo base_url("super_admin/get_soal/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const s = data.data;
                document.getElementById('soalModalTitle').innerText = 'Edit Soal';
                document.getElementById('soal_id').value = s.id_soal;
                document.getElementById('soal_cabang').value = s.id_cabang;
                document.getElementById('soal_mapel').value = s.mata_pelajaran;
                document.getElementById('soal_kelas').value = s.kelas;
                document.getElementById('soal_bobot').value = s.bobot_nilai;
                document.getElementById('soal_pertanyaan').value = s.pertanyaan;
                document.getElementById('soal_a').value = s.pilihan_a;
                document.getElementById('soal_b').value = s.pilihan_b;
                document.getElementById('soal_c').value = s.pilihan_c;
                document.getElementById('soal_d').value = s.pilihan_d;
                document.getElementById('soal_e').value = s.pilihan_e || '';
                document.getElementById('soal_jawaban').value = s.jawaban_benar;
                document.getElementById('soalModal').classList.remove('hidden');
            }
        });
}

function viewSoal(id) {
    fetch('<?php echo base_url("super_admin/get_soal/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const s = data.data;
                const content = `
                    <div class="space-y-3">
                        <div><strong>Mata Pelajaran:</strong> ${s.mata_pelajaran}</div>
                        <div><strong>Kelas:</strong> ${s.kelas}</div>
                        <div><strong>Bobot:</strong> ${s.bobot_nilai}</div>
                        <div><strong>Pertanyaan:</strong><br>${s.pertanyaan}</div>
                        <div><strong>A.</strong> ${s.pilihan_a}</div>
                        <div><strong>B.</strong> ${s.pilihan_b}</div>
                        <div><strong>C.</strong> ${s.pilihan_c}</div>
                        <div><strong>D.</strong> ${s.pilihan_d}</div>
                        ${s.pilihan_e ? `<div><strong>E.</strong> ${s.pilihan_e}</div>` : ''}
                        <div class="text-green-600 font-bold"><strong>Jawaban Benar:</strong> ${s.jawaban_benar}</div>
                    </div>
                `;
                document.getElementById('viewSoalContent').innerHTML = content;
                document.getElementById('viewSoalModal').classList.remove('hidden');
            }
        });
}

function deleteSoal(id) {
    if (confirm('Apakah Anda yakin ingin menghapus soal ini?')) {
        fetch('<?php echo base_url("super_admin/soal_delete/"); ?>' + id, {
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

function closeSoalModal() {
    document.getElementById('soalModal').classList.add('hidden');
}

function closeViewModal() {
    document.getElementById('viewSoalModal').classList.add('hidden');
}

document.getElementById('soalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = document.getElementById('soal_id').value;
    const url = id ? '<?php echo base_url("super_admin/soal_edit/"); ?>' + id : '<?php echo base_url("super_admin/soal_add"); ?>';
    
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
</script>