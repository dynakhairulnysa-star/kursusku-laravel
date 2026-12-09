

<?php $__env->startSection('title', 'Daftar Kursus'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .table-dark { --bs-table-bg: rgba(10, 20, 40, 0.8); border-color: #00d2ff; }
    .table-dark th { background-color: #050814; color: #00d2ff; border-bottom: 2px solid #00d2ff; }
    .form-control::placeholder { color: #adb5bd !important; }
    .form-control, .form-select { color: #ffffff !important; }
    .form-control:focus, .form-select:focus { background-color: #343a40 !important; color: #ffffff !important; }
    .pagination .page-link { background-color: rgba(0, 0, 0, 0.5) !important; border-color: #00d2ff !important; color: #00d2ff !important; margin: 0 3px; border-radius: 5px; }
    .pagination .page-item.active .page-link { background-color: #ff007f !important; border-color: #ff007f !important; color: #fff !important; box-shadow: 0 0 10px #ff007f; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1">Daftar Kursus</h1>
            <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        
        <!-- TOMBOL EXPORT & TAMBAH -->
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('export.course.csv')); ?>" class="btn btn-success">Export CSV</a>
            <a href="<?php echo e(route('export.course.pdf')); ?>" class="btn btn-danger">Export PDF</a>
            <a href="<?php echo e(route('courses.create')); ?>" class="btn btn-primary">+ Tambah Kursus</a>
        </div>
    </div>

    <!-- Form Search & Filter -->
    <form method="GET" action="<?php echo e(route('courses.index')); ?>" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="<?php echo e($search ?? ''); ?>" class="form-control bg-dark border-secondary" placeholder="Cari kode atau nama kursus...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select bg-dark border-secondary">
                <option value="">Semua Status</option>
                <option value="open" <?php if(($status ?? '') === 'open'): echo 'selected'; endif; ?>>Open</option>
                <option value="closed" <?php if(($status ?? '') === 'closed'): echo 'selected'; endif; ?>>Closed</option>
                <option value="draft" <?php if(($status ?? '') === 'draft'): echo 'selected'; endif; ?>>Draft</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Cari Data</button>
            <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-outline-light flex-fill">Reset</a>
        </div>
    </form>

    <div class="card bg-dark border-secondary shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Nama</th>
                            <th class="py-3 px-3">Biaya</th>
                            <th class="py-3 px-3">Kuota</th>
                            <th class="py-3 px-3">Mulai</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-3 px-3"><?php echo e($course->code); ?></td>
                                <td class="py-3 px-3"><?php echo e($course->name); ?></td>
                                <td class="py-3 px-3">Rp <?php echo e(number_format($course->fee, 0, ',', '.')); ?></td>
                                <td class="py-3 px-3"><?php echo e($course->quota); ?></td>
                                <td class="py-3 px-3"><?php echo e($course->start_date->format('d/m/Y')); ?></td>
                                <td class="py-3 px-3">
                                    <span class="badge <?php echo e($course->status == 'open' ? 'bg-success' : 'bg-secondary'); ?>">
                                        <?php echo e(ucfirst($course->status)); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                                        <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-sm btn-outline-info">Detail</a>
                                        <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                        
                                        <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                                            <form method="POST" action="<?php echo e(route('courses.destroy', $course)); ?>" onsubmit="return confirm('Hapus kursus ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data kursus.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4 text-white">
        <div class="text-secondary">
            Menampilkan <?php echo e($courses->firstItem() ?? 0); ?> - <?php echo e($courses->lastItem() ?? 0); ?> dari <?php echo e($courses->total()); ?> data
        </div>
        <div>
            <?php echo e($courses->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/courses/index.blade.php ENDPATH**/ ?>