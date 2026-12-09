

<?php $__env->startSection('title', 'Audit Log Aktivitas'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-white mb-1" style="font-family: 'Orbitron', sans-serif; color: #00d2ff;">AUDIT LOG AKTIVITAS</h1>
            <p class="text-secondary mb-0">Catatan otomatis semua aktivitas Admin dan Operator.</p>
        </div>
    </div>

    <!-- FORM FILTER AUDIT LOG -->
    <form method="GET" action="<?php echo e(route('audit-logs.index')); ?>" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="search" name="q" value="<?php echo e($search ?? ''); ?>" class="form-control bg-dark text-white border-secondary" placeholder="Cari nama user atau deskripsi...">
        </div>
        <div class="col-md-3">
            <select name="module" class="form-select bg-dark text-white border-secondary">
                <option value="">Semua Module</option>
                <option value="Course" <?php if(($module ?? '') === 'Course'): echo 'selected'; endif; ?>>Course</option>
                <option value="Participant" <?php if(($module ?? '') === 'Participant'): echo 'selected'; endif; ?>>Participant</option>
                <option value="Enrollment" <?php if(($module ?? '') === 'Enrollment'): echo 'selected'; endif; ?>>Enrollment</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="action" class="form-select bg-dark text-white border-secondary">
                <option value="">Semua Action</option>
                <option value="CREATE" <?php if(($action ?? '') === 'CREATE'): echo 'selected'; endif; ?>>CREATE</option>
                <option value="UPDATE" <?php if(($action ?? '') === 'UPDATE'): echo 'selected'; endif; ?>>UPDATE</option>
                <option value="DELETE" <?php if(($action ?? '') === 'DELETE'): echo 'selected'; endif; ?>>DELETE</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="<?php echo e(route('audit-logs.index')); ?>" class="btn btn-outline-light w-100">Reset</a>
        </div>
    </form>

    <div class="card bg-dark border-info shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 px-3 text-info">Waktu</th>
                            <th class="py-3 px-3 text-info">User</th>
                            <th class="py-3 px-3 text-info">Role</th>
                            <th class="py-3 px-3 text-info text-center">Action</th>
                            <th class="py-3 px-3 text-info">Module</th>
                            <th class="py-3 px-3 text-info">Description</th>
                            <th class="py-3 px-3 text-info">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-3 px-3 text-secondary" style="font-size: 0.85rem;">
                                    <?php echo e(\Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s')); ?>

                                </td>
                                <td class="py-3 px-3 fw-bold text-white"><?php echo e($log->user_name); ?></td>
                                <td class="py-3 px-3">
                                    <span class="badge <?php echo e($log->role === 'admin' ? 'bg-primary' : 'bg-warning text-dark'); ?>">
                                        <?php echo e(ucfirst($log->role)); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <?php if($log->action == 'CREATE'): ?>
                                        <span class="badge bg-success">CREATE</span>
                                    <?php elseif($log->action == 'UPDATE'): ?>
                                        <span class="badge bg-info text-dark">UPDATE</span>
                                    <?php elseif($log->action == 'DELETE'): ?>
                                        <span class="badge bg-danger">DELETE</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-white"><?php echo e($log->module); ?></td>
                                <td class="py-3 px-3 text-secondary"><?php echo e($log->description); ?></td>
                                <td class="py-3 px-3 text-secondary"><?php echo e($log->ip_address); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <?php echo e($logs->links('pagination::bootstrap-5')); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/admin/audit-logs.blade.php ENDPATH**/ ?>