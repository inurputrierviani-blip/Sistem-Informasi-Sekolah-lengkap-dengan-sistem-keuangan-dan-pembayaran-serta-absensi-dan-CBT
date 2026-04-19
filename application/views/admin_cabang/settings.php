<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Pengaturan</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pengaturan Profil -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-green-600 px-4 py-3">
                <h2 class="text-white font-semibold"><i class="fas fa-user-cog mr-2"></i>Profil Saya</h2>
            </div>
            <div class="p-6">
                <form id="profileForm" method="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" 
                               value="<?php echo $this->session->userdata('nama_lengkap'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" id="username" 
                               value="<?php echo $this->session->userdata('username'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" 
                               value="<?php echo $this->session->userdata('email'); ?>" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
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
                <form id="passwordForm" method="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                        <input type="password" name="old_password" id="old_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        <p class="text-xs text-gray-500 mt-1">Minimal 4 karakter</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="confirm_password" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        <i class="fas fa-lock mr-2"></i>Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Informasi Cabang -->
    <div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-blue-600 px-4 py-3">
            <h2 class="text-white font-semibold"><i class="fas fa-building mr-2"></i>Informasi Cabang</h2>
        </div>
        <div class="p-6">
            <?php 
                $id_cabang = $this->session->userdata('id_cabang');
                $cabang = $this->db->get_where('cabang', ['id_cabang' => $id_cabang])->row();
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Cabang</p>
                    <p class="font-semibold"><?php echo $cabang->nama_cabang; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kode Cabang</p>
                    <p class="font-semibold"><?php echo $cabang->kode_cabang; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-semibold"><?php echo $cabang->alamat; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Telepon</p>
                    <p class="font-semibold"><?php echo $cabang->telepon ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-semibold"><?php echo $cabang->email ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-semibold">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo $cabang->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $cabang->status ? 'Aktif' : 'Nonaktif'; ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('<?php echo base_url("admin_cabang/update_profile"); ?>', {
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
    
    fetch('<?php echo base_url("admin_cabang/change_password"); ?>', {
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
</script>