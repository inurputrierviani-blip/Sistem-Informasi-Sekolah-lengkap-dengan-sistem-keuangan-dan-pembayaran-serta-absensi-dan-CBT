<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Relasi Guru & Siswa</h1>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
            <div class="flex items-end">
                <a href="<?php echo base_url('admin_cabang/relasi'); ?>" class="w-full bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 text-center">
                    <i class="fas fa-sync-alt mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Daftar Guru -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-chalkboard-teacher mr-2"></i>Daftar Guru</h2>
            </div>
            <div class="p-4">
                <?php if(empty($guru_list)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada data guru</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach($guru_list as $guru): ?>
                        <div class="border rounded-lg p-3 hover:shadow-md transition">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold text-gray-800"><?php echo $guru->nama_lengkap; ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo $guru->mata_pelajaran ?? '-'; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Daftar Siswa -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-user-graduate mr-2"></i>Daftar Siswa - Kelas <?php echo $selected_kelas ?: 'Semua'; ?></h2>
            </div>
            <div class="p-4">
                <?php if(empty($siswa_list)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada data siswa</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach($siswa_list as $siswa): ?>
                        <div class="border rounded-lg p-3 hover:shadow-md transition">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold text-gray-800"><?php echo $siswa->nama_lengkap; ?></h3>
                                    <p class="text-sm text-gray-500">NIS: <?php echo $siswa->nis; ?> | Kelas: <?php echo $siswa->kelas; ?></p>
                                </div>
                                <span class="px-2 py-1 bg-green-100 text-green-600 text-xs rounded-full">
                                    <?php echo $siswa->kelas; ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Informasi:</strong> Relasi antara guru dan siswa berdasarkan cabang dan kelas. 
                    Guru dapat mengajar di beberapa kelas, dan siswa dapat diampu oleh beberapa guru sesuai mata pelajaran.
                </p>
            </div>
        </div>
    </div>
</div>