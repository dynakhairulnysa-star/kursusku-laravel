

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="card bg-dark text-white border-info shadow-lg" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header border-info text-info fw-bold" style="font-family: 'Orbitron', sans-serif; font-size: 1.2rem;">
            EDIT DATA PESERTA
        </div>
        <div class="card-body p-4">
            <form method="POST" action="<?php echo e(route('admin.peserta.update', $participant->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                
                <div class="mb-3">
                    <label class="text-secondary mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $participant->name)); ?>" class="form-control bg-dark text-white border-secondary" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div class="mb-3">
                    <label class="text-secondary mb-1">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email', $participant->email)); ?>" class="form-control bg-dark text-white border-secondary" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div class="mb-4">
                    <label class="text-secondary mb-1">No. HP</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone', $participant->phone)); ?>" class="form-control bg-dark text-white border-secondary">
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
                    <a href="<?php echo e(route('admin.peserta')); ?>" class="btn btn-outline-light w-100">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/admin/edit-peserta.blade.php ENDPATH**/ ?>