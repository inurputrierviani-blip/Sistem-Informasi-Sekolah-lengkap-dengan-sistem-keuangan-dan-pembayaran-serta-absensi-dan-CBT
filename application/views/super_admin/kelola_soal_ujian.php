<div class="container mx-auto px-4">
    <div class="mb-6">
        <a href="<?php echo base_url('super_admin/daftar_ujian'); ?>" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Ujian
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Soal Ujian</h1>
        <div class="mt-2 p-3 bg-gray-50 rounded-lg">
            <p><strong>Nama Ujian:</strong> <?php echo $ujian->nama_ujian; ?></p>
            <p><strong>Mata Pelajaran:</strong> <?php echo $ujian->mata_pelajaran; ?></p>
            <p><strong>Kelas:</strong> <?php echo $ujian->kelas; ?></p>
            <p><strong>Durasi:</strong> <?php echo $ujian->durasi; ?> menit</p>
            <p><strong>Status:</strong> 
                <span class="px-2 py-1 text-xs rounded-full <?php echo $ujian->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                    <?php echo ucfirst($ujian->status); ?>
                </span>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Soal Tersedia -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-database mr-2"></i>Bank Soal Tersedia</h2>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                <?php if(empty($soal_tersedia)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada soal di bank soal. Silakan buat soal terlebih dahulu.</p>
                    <div class="text-center">
                        <a href="<?php echo base_url('super_admin/bank_soal'); ?>" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-plus mr-1"></i>Buat Soal Baru
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach($soal_tersedia as $soal): ?>
                        <?php 
                        // Cek apakah soal sudah terpilih
                        $isSelected = false;
                        foreach($soal_terpilih as $terpilih) {
                            if($terpilih->id_soal == $soal->id_soal) {
                                $isSelected = true;
                                break;
                            }
                        }
                        ?>
                        <?php if(!$isSelected): ?>
                        <div class="border rounded-lg p-3 mb-3 hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800"><?php echo substr($soal->pertanyaan, 0, 100); ?>...</p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Mapel: <?php echo $soal->mata_pelajaran; ?> | Kelas: <?php echo $soal->kelas; ?>
                                    </p>
                                </div>
                                <button onclick="tambahSoalKeUjian(<?php echo $soal->id_soal; ?>)" 
                                    class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 text-sm">
                                    <i class="fas fa-plus mr-1"></i>Tambah
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Soal Terpilih -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-check-circle mr-2"></i>Soal Ujian (<?php echo count($soal_terpilih); ?> Soal)</h2>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                <?php if(empty($soal_terpilih)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada soal yang dipilih untuk ujian ini.</p>
                <?php else: ?>
                    <?php foreach($soal_terpilih as $index => $soal): ?>
                    <div class="border rounded-lg p-3 mb-3 hover:shadow-md transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <span class="text-xs text-gray-500">Soal <?php echo $index + 1; ?></span>
                                <p class="font-medium text-gray-800"><?php echo substr($soal->pertanyaan, 0, 100); ?>...</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Bobot: <?php echo $soal->bobot_nilai; ?> | Jawaban: <?php echo $soal->jawaban_benar; ?>
                                </p>
                            </div>
                            <button onclick="hapusSoalDariUjian(<?php echo $soal->id_soal; ?>)" 
                                class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 text-sm">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function tambahSoalKeUjian(id_soal) {
    fetch('<?php echo base_url("super_admin/tambah_soal_ke_ujian"); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id_ujian=<?php echo $id_ujian; ?>&id_soal=' + id_soal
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

function hapusSoalDariUjian(id_soal) {
    if (confirm('Hapus soal dari ujian ini?')) {
        fetch('<?php echo base_url("super_admin/hapus_soal_dari_ujian"); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id_ujian=<?php echo $id_ujian; ?>&id_soal=' + id_soal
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
</script>