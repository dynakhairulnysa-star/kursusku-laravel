

<?php $__env->startSection('content'); ?>
<div class="container py-5 d-flex justify-content-center">
    <div class="card bg-dark text-white shadow-lg" style="width: 100%; max-width: 600px; border: 2px solid #00d2ff; border-radius: 15px;">
        <div class="card-header text-center py-3" style="border-bottom: 1px solid #00d2ff; background: rgba(0,210,255,0.1);">
            <h3 style="font-family: 'Orbitron', sans-serif; color: #00d2ff; text-shadow: 0 0 10px #00d2ff; margin: 0;">PENDAFTARAN PUBLIK</h3>
        </div>
        <div class="card-body p-4">
            
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <!-- Jangan lupa enctype untuk upload file -->
            <form method="POST" action="<?php echo e(route('public.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="text-secondary">Pilih Course</label>
                    <select name="course_id" class="form-select bg-dark text-white border-secondary" required>
                        <option value="">-- Pilih Course --</option>
                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($course->id); ?>"><?php echo e($course->name); ?> (Rp <?php echo e(number_format($course->fee, 0, ',', '.')); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="text-secondary">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="text-secondary">Email</label>
                    <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="text-secondary">No. HP (Opsional)</label>
                    <input type="text" name="phone" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="mb-4">
                    <label class="text-secondary">Foto Diri (Maks 2MB)</label>
                    <input type="file" name="photo" class="form-control bg-dark text-white border-secondary" accept="image/*">
                </div>
                <button type="submit" class="btn w-100 fw-bold py-2" style="background: #00d2ff; border: none; color: #000; font-family: 'Orbitron', sans-serif;">DAFTAR SEKARANG ➔</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/enrollments/public.blade.php ENDPATH**/ ?>