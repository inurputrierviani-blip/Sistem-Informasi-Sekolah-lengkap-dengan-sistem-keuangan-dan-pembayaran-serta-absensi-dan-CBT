<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">User Management</h1>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah User
        </button>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" id="searchInput" placeholder="Cari user..." class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-48">
                <select id="roleFilter" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Role</option>
                    <option value="super_admin">Super Admin</option>
                    <option value="admin_cabang">Admin Cabang</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>
            <div class="w-48">
                <select id="cabangFilter" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button onclick="resetFilters()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Reset</button>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cabang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody id="userTableBody" class="bg-white divide-y divide-gray-200">
                <?php foreach($users as $user): ?>
                <tr class="user-row" data-role="<?php echo $user->role; ?>" data-cabang="<?php echo $user->id_cabang; ?>">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $user->id_user; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $user->username; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $user->nama_lengkap; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $user->email; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?php 
                            echo $user->role == 'super_admin' ? 'bg-purple-100 text-purple-800' : 
                                ($user->role == 'admin_cabang' ? 'bg-blue-100 text-blue-800' : 
                                ($user->role == 'guru' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'));
                            ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $user->role)); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $user->nama_cabang ?? '-'; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo $user->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $user->status ? 'Aktif' : 'Nonaktif'; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="editUser(<?php echo $user->id_user; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteUser(<?php echo $user->id_user; ?>)" class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit User -->
<div id="userModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 id="modalTitle" class="text-lg font-bold text-gray-900">Tambah User</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="userForm">
            <input type="hidden" id="user_id" name="user_id">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password <span id="passwordHint" class="text-xs text-gray-500">(Minimal 4 karakter)</span></label>
                <input type="password" id="password" name="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Role</label>
                <select id="role" name="role" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="toggleCabangField()">
                    <option value="">Pilih Role</option>
                    <option value="super_admin">Super Admin</option>
                    <option value="admin_cabang">Admin Cabang</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>
            <div class="mb-4" id="cabangField">
                <label class="block text-gray-700 text-sm font-bold mb-2">Cabang</label>
                <select id="id_cabang" name="id_cabang" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Cabang</option>
                    <?php foreach($cabang_list as $cabang): ?>
                    <option value="<?php echo $cabang->id_cabang; ?>"><?php echo $cabang->nama_cabang; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon</label>
                <input type="text" id="no_telepon" name="no_telepon" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select id="status" name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentEditId = null;

function openAddModal() {
    currentEditId = null;
    document.getElementById('modalTitle').innerText = 'Tambah User';
    document.getElementById('userForm').reset();
    document.getElementById('user_id').value = '';
    document.getElementById('passwordHint').innerHTML = '(Minimal 4 karakter)';
    document.getElementById('password').required = true;
    toggleCabangField();
    document.getElementById('userModal').classList.remove('hidden');
}

function editUser(id) {
    currentEditId = id;
    fetch('<?php echo base_url("super_admin/get_user/"); ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const user = data.data;
                document.getElementById('modalTitle').innerText = 'Edit User';
                document.getElementById('user_id').value = user.id_user;
                document.getElementById('username').value = user.username;
                document.getElementById('nama_lengkap').value = user.nama_lengkap;
                document.getElementById('email').value = user.email;
                document.getElementById('role').value = user.role;
                document.getElementById('id_cabang').value = user.id_cabang || '';
                document.getElementById('no_telepon').value = user.no_telepon || '';
                document.getElementById('status').value = user.status;
                document.getElementById('password').required = false;
                document.getElementById('passwordHint').innerHTML = '(Kosongkan jika tidak ingin mengubah)';
                toggleCabangField();
                document.getElementById('userModal').classList.remove('hidden');
            }
        });
}

function deleteUser(id) {
    if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        fetch('<?php echo base_url("super_admin/user_delete/"); ?>' + id, {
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

function closeModal() {
    document.getElementById('userModal').classList.add('hidden');
}

function toggleCabangField() {
    const role = document.getElementById('role').value;
    const cabangField = document.getElementById('cabangField');
    if (role === 'super_admin') {
        cabangField.style.display = 'none';
        document.getElementById('id_cabang').value = '';
    } else {
        cabangField.style.display = 'block';
    }
}

document.getElementById('userForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const userId = document.getElementById('user_id').value;
    const url = userId ? '<?php echo base_url("super_admin/user_edit/"); ?>' + userId : '<?php echo base_url("super_admin/user_add"); ?>';
    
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

// Filter functions
function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const roleFilter = document.getElementById('roleFilter').value;
    const cabangFilter = document.getElementById('cabangFilter').value;
    
    const rows = document.querySelectorAll('.user-row');
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const role = row.dataset.role;
        const cabang = row.dataset.cabang;
        
        let show = true;
        
        if (searchTerm && !text.includes(searchTerm)) show = false;
        if (roleFilter && role !== roleFilter) show = false;
        if (cabangFilter && cabang !== cabangFilter) show = false;
        
        row.style.display = show ? '' : 'none';
    });
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('roleFilter').value = '';
    document.getElementById('cabangFilter').value = '';
    filterTable();
}

document.getElementById('searchInput').addEventListener('keyup', filterTable);
document.getElementById('roleFilter').addEventListener('change', filterTable);
document.getElementById('cabangFilter').addEventListener('change', filterTable);
</script>