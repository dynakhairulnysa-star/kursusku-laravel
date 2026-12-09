

<?php $__env->startSection('content'); ?>
<div class="container mt-5 mb-5" style="min-height: 70vh; max-width: 1300px; margin: 0 auto;">
    
    <div class="mb-4 d-flex justify-content-between align-items-end w-100">
        <div>
            <h2 class="text-white mb-1">Data Pendaftaran</h2>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <a href="<?php echo e(route('enrollments.create')); ?>" class="btn btn-primary fw-bold px-3 py-2">+ Tambah Pendaftaran</a>
    </div>
    
    <div class="card bg-dark bg-opacity-75 text-white shadow border-secondary w-100">
        <div class="card-body p-0">
            <table class="table table-dark table-hover align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-bottom border-secondary">No</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Nama Peserta</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Course yang Diambil</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Status</th>
                        <th class="py-3 px-4 border-bottom border-secondary">Tanggal Daftar</th>
                        <th class="py-3 px-4 border-bottom border-secondary text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4"><?php echo e($index + 1); ?></td>
                        <td class="px-4"><?php echo e($p->participant->name ?? '-'); ?></td>
                        <td class="px-4"><?php echo e($p->course->nama_course ?? $p->course->name ?? '-'); ?></td>
                        <td class="px-4">
                            <span class="badge bg-success">
                                <?php echo e(ucfirst($p->status ?? 'Registered')); ?>

                            </span>
                        </td>
                        <td class="px-4"><?php echo e($p->created_at->format('d M Y H:i')); ?></td>
                        
                        <!-- KOLOM AKSI: Hanya Detail Saja -->
                        <td class="px-4 text-center">
                            <a href="#" class="btn btn-outline-info btn-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada data pendaftaran.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/admin/data-pendaftaran.blade.php ENDPATH**/ ?>