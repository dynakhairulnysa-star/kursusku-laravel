<!DOCTYPE html>
<html>
<head>
    <title>Laporan Course</title>
    <style> table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #000; padding: 8px; } </style>
</head>
<body>
    <h2>Laporan Data Course KursusKu</h2>
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Biaya</th><th>Kuota</th><th>Status</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($c->code); ?></td><td><?php echo e($c->name); ?></td><td>Rp <?php echo e(number_format($c->fee)); ?></td><td><?php echo e($c->quota); ?></td><td><?php echo e($c->status); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\kursusku\resources\views/exports/course-pdf.blade.php ENDPATH**/ ?>