

<?php $__env->startSection('content'); ?>
<div class="container mt-5 mb-5" style="min-height: 70vh;">
    
    <!-- Judul & Sub-judul -->
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="text-white mb-1">Data Peserta</h2>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="#" class="btn btn-primary fw-bold px-3 py-2">
            + Tambah Peserta
        </a>
    </div>
    
    <!-- Card Tabel -->
    <div class="card bg-dark bg-opacity-75 text-white shadow border-secondary">
        <div class="card-body p-0">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-bottom border-secondary">No</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Foto Profil</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Nama</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Email</th>
                        <th class="py-3 px-4 border-bottom border-secondary">No. HP</th>
                        <th class="py-3 px-4 border-bottom border-secondary text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pesertas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4"><?php echo e($index + 1); ?></td>
                        <td class="px-4">
                            <?php if($p->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $p->photo)); ?>" width="45" height="45" style="border-radius: 50%; object-fit: cover; border: 2px solid #334155;">
                            <?php else: ?>
                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($p->name)); ?>&background=0D8ABC&color=fff" width="45" height="45" style="border-radius: 50%; border: 2px solid #334155;">
                            <?php endif; ?>
                        </td>
                        <td class="px-4"><?php echo e($p->name); ?></td>
                        <td class="px-4"><?php echo e($p->email); ?></td>
                        <td class="px-4"><?php echo e($p->phone ?? '-'); ?></td>
                        
                        <!-- AKSI: Tombol Edit sudah diperbaiki -->
                        <td class="px-4 text-center">
                            <a href="#" class="btn btn-outline-info btn-sm">Detail</a>
                            
                            <!-- INI YANG DIUBAH: Mengarah ke halaman edit -->
                            <a href="<?php echo e(route('admin.peserta.edit', $p->id)); ?>" class="btn btn-outline-warning btn-sm">Edit</a>

                            <?php if(auth()->user()->role === 'admin'): ?>
                                <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada data peserta.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/admin/data-peserta.blade.php ENDPATH**/ ?>