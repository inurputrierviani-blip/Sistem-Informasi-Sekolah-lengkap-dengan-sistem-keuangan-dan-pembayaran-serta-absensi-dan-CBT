<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Materi Pembelajaran</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-upload mr-2"></i>Upload Materi
        </button>
    </div>

    <!-- List Materi -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if(!empty($materi_list)): ?>
            <?php foreach($materi_list as $materi): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4">
                    <div class="flex justify-between items-start">
                        <h3 class="text-white font-semibold text-lg"><?php echo $materi->judul; ?></h3>
                        <a href="<?php echo base_url('guru/materi_delete/'.$materi->id_materi); ?>" 
                           onclick="return confirm('Hapus materi ini?')"
                           class="text-white hover:text-red-200">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                    <p class="text-blue-100 text-sm"><?php echo $materi->mata_pelajaran; ?> | Kelas <?php echo $materi->kelas; ?></p>
                </div>
                <div class="p-4">
                    <p class="text-gray-600 text-sm mb-3"><?php echo substr($materi->deskripsi, 0, 100); ?>...</p>
                    <div class="flex space-x-3">
                        <?php if($materi->file_path): ?>
                        <a href="<?php echo base_url('uploads/materi/'.$materi->file_path); ?>" target="_blank" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-download mr-1"></i>Download
                        </a>
                        <?php endif; ?>
                        <?php if($materi->link_video): ?>
                        <a href="<?php echo $materi->link_video; ?>" target="_blank" 
                           class="text-red-600 hover:text-red-800 text-sm">
                            <i class="fab fa-youtube mr-1"></i>Video
                        </a>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-gray-400 mt-3">Diupload: <?php echo date('d/m/Y', strtotime($materi->created_at)); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-3 text-center py-12 bg-white rounded-lg shadow-md">
                <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-500">Belum ada materi. Silakan upload materi pertama Anda.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Upload Materi -->
<div id="materiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">Upload Materi Baru</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?php echo base_url('guru/materi_add'); ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Judul Materi</label>
                <input type="text" name="judul" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <input type="text" name="kelas" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">File Materi (PDF/DOC/PPT/MP4)</label>
                <input type="file" name="file_materi" class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Max 20MB</p>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Link Video (YouTube)</label>
                <input type="url" name="link_video" placeholder="https://youtube.com/..." class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Upload</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('materiModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('materiModal').classList.add('hidden');
}
</script>