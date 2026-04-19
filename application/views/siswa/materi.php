<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Materi Pembelajaran</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if(!empty($materi_list)): ?>
            <?php foreach($materi_list as $materi): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4">
                    <h3 class="text-white font-semibold text-lg"><?php echo $materi->judul; ?></h3>
                    <p class="text-blue-100 text-sm"><?php echo $materi->mata_pelajaran; ?> | Guru: <?php echo $materi->guru_nama; ?></p>
                </div>
                <div class="p-4">
                    <p class="text-gray-600 text-sm mb-3"><?php echo substr($materi->deskripsi, 0, 150); ?>...</p>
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
                            <i class="fab fa-youtube mr-1"></i>Tonton Video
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
                <p class="text-gray-500">Belum ada materi pembelajaran</p>
            </div>
        <?php endif; ?>
    </div>
</div>