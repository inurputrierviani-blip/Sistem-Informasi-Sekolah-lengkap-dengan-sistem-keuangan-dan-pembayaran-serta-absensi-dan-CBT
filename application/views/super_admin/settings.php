<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Pengaturan Sistem</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pengaturan Profil -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-user-cog mr-2"></i>Profil Saya</h2>
            </div>
            <div class="p-6">
                <form id="profileForm" method="POST" action="<?php echo base_url('super_admin/update_profile'); ?>">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" 
                               value="<?php echo $this->session->userdata('nama_lengkap'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" id="username" 
                               value="<?php echo $this->session->userdata('username'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" 
                               value="<?php echo $this->session->userdata('email'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Update Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Ganti Password -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-red-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-key mr-2"></i>Ganti Password</h2>
            </div>
            <div class="p-6">
                <form id="passwordForm" method="POST" action="<?php echo base_url('super_admin/change_password'); ?>">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                        <input type="password" name="old_password" id="old_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Minimal 4 karakter</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="confirm_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-lock mr-2"></i>Ganti Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Backup & Restore Data -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-database mr-2"></i>Backup & Restore Data</h2>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <h3 class="font-medium text-gray-800 mb-2">Backup Database</h3>
                    <p class="text-sm text-gray-500 mb-3">Backup seluruh data sistem termasuk data cabang, user, keuangan, dan ujian.</p>
                    <a href="<?php echo base_url('super_admin/backup_database'); ?>" 
                       class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-download mr-2"></i>Download Backup
                    </a>
                </div>
                <div class="border-t pt-4 mt-4">
                    <h3 class="font-medium text-gray-800 mb-2">Restore Database</h3>
                    <p class="text-sm text-gray-500 mb-3">Pilih file backup SQL untuk mengembalikan data.</p>
                    <form id="restoreForm" method="POST" action="<?php echo base_url('super_admin/restore_database'); ?>" enctype="multipart/form-data">
                        <input type="file" name="backup_file" accept=".sql" required class="mb-3 w-full">
                        <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                            <i class="fas fa-upload mr-2"></i>Restore Data
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Pengaturan Sistem -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-purple-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-cog mr-2"></i>Pengaturan Sistem</h2>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Aplikasi</label>
                    <input type="text" id="app_name" value="Aqilla Academics" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                    <select id="timezone" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Asia/Jakarta">Asia/Jakarta (WIB)</option>
                        <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                        <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Format Tanggal</label>
                    <select id="date_format" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="d/m/Y">DD/MM/YYYY</option>
                        <option value="m/d/Y">MM/DD/YYYY</option>
                        <option value="Y-m-d">YYYY-MM-DD</option>
                    </select>
                </div>
                <button onclick="saveSettings()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                </button>
            </div>
        </div>
    </div>

    <!-- Informasi Sistem -->
    <div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-info-circle mr-2"></i>Informasi Sistem</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Versi Aplikasi</p>
                    <p class="font-semibold">Aqilla Academics v1.0</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">PHP Version</p>
                    <p class="font-semibold"><?php echo phpversion(); ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Database</p>
                    <p class="font-semibold">MySQL / MariaDB</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Framework</p>
                    <p class="font-semibold">CodeIgniter 3</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Terakhir Login</p>
                        <p class="font-semibold"><?php echo date('d/m/Y H:i:s'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">IP Address</p>
                        <p class="font-semibold"><?php echo $_SERVER['REMOTE_ADDR']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update profil
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('<?php echo base_url("super_admin/update_profile"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Profil berhasil diupdate');
            location.reload();
        } else {
            alert(data.message);
        }
    });
});

// Ganti password
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (newPassword !== confirmPassword) {
        alert('Password baru dan konfirmasi password tidak sama!');
        return;
    }
    
    if (newPassword.length < 4) {
        alert('Password minimal 4 karakter!');
        return;
    }
    
    const formData = new FormData(this);
    
    fetch('<?php echo base_url("super_admin/change_password"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Password berhasil diubah! Silakan login kembali.');
            window.location.href = '<?php echo base_url("auth/logout"); ?>';
        } else {
            alert(data.message);
        }
    });
});

// Restore database
document.getElementById('restoreForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (confirm('PERINGATAN: Restore data akan mengganti semua data yang ada saat ini. Lanjutkan?')) {
        const formData = new FormData(this);
        
        fetch('<?php echo base_url("super_admin/restore_database"); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Restore data berhasil!');
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
});

// Simpan pengaturan
function saveSettings() {
    const settings = {
        app_name: document.getElementById('app_name').value,
        timezone: document.getElementById('timezone').value,
        date_format: document.getElementById('date_format').value
    };
    
    fetch('<?php echo base_url("super_admin/save_settings"); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(settings)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Pengaturan berhasil disimpan!');
        } else {
            alert(data.message);
        }
    });
}
</script>