

<?php $__env->startSection('content'); ?>
<!-- Load Chart.js dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container py-5">
    <!-- Header -->
    <div class="mb-4">
        <p class="text-info fw-bold mb-1" style="font-family: 'Orbitron', sans-serif; letter-spacing: 1px;">ADVANCED ANALYTICS DASHBOARD</p>
        <h2 class="text-white fw-bold">Halo, <?php echo e(Auth::user()->name); ?> 👋</h2>
        <p class="text-secondary">Ringkasan data operasional dan analitik KursusKu.</p>
    </div>

    <!-- 4 KPI Utama -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Total Course</p>
                    <h1 class="display-5 fw-bold text-info"><?php echo e($totalCourse); ?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Course Open</p>
                    <h1 class="display-5 fw-bold text-success"><?php echo e($openCourse); ?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Participant</p>
                    <h1 class="display-5 fw-bold text-warning"><?php echo e($totalParticipant); ?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info text-white shadow-lg h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1">Enrollment</p>
                    <h1 class="display-5 fw-bold text-danger"><?php echo e($totalEnrollment); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <!-- 3 KPI Tambahan (UAS P16) -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100" style="border-left: 4px solid #00d2ff !important;">
                <div class="card-body">
                    <p class="text-secondary mb-1" style="font-size: 0.9rem;">Total Pendapatan</p>
                    <h3 class="fw-bold text-white mb-0">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100" style="border-left: 4px solid #ff007f !important;">
                <div class="card-body">
                    <p class="text-secondary mb-1" style="font-size: 0.9rem;">Rata-rata Biaya Kursus</p>
                    <h3 class="fw-bold text-white mb-0">Rp <?php echo e(number_format($averageCoursePrice, 0, ',', '.')); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100" style="border-left: 4px solid #00ff80 !important;">
                <div class="card-body">
                    <p class="text-secondary mb-1" style="font-size: 0.9rem;">Kursus Terpopuler</p>
                    <h3 class="fw-bold text-white mb-0"><?php echo e($popularCourse->name ?? '-'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Area Grafik (UAS P16) -->
    <div class="row g-4 mb-4">
        <!-- Grafik 1: Enrollment per Course -->
        <div class="col-md-6">
            <div class="card bg-dark border-secondary shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-4" style="font-family: 'Orbitron', sans-serif;">Grafik 1: Enrollment per Course (Top 5)</h5>
                    <canvas id="chartCourse"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik 2: Trend Enrollment -->
        <div class="col-md-6">
            <div class="card bg-dark border-secondary shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-4" style="font-family: 'Orbitron', sans-serif;">Grafik 2: Trend Enrollment Bulanan</h5>
                    <canvas id="chartTrend"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Hak Akses & Info Profil Bawaan Kamu -->
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-3" style="font-family: 'Orbitron', sans-serif;">ROLE BASED ACCESS CONTROL</h5>
                    <h6 class="text-white mb-3">Hak akses <?php echo e(ucfirst(Auth::user()->role)); ?></h6>
                    
                    <table class="table table-dark table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th class="text-info">FITUR</th>
                                <th class="text-info text-center">ADMIN</th>
                                <th class="text-info text-center">OPERATOR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lihat dashboard & data operasional</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah / edit Course & Participant</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Tambah Enrollment</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                            <tr>
                                <td>Delete Course & Participant</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Kelola akun Admin / Operator</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center text-danger fw-bold">Tidak</td>
                            </tr>
                            <tr>
                                <td>Edit profil & password sendiri</td>
                                <td class="text-center">Ya</td>
                                <td class="text-center">Ya</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card bg-dark border-secondary text-white shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info fw-bold mb-3" style="font-family: 'Orbitron', sans-serif;">INFO PROFIL</h5>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 60px; height: 60px;">
                            <span class="fs-4">👤</span>
                        </div>
                        <div>
                            <h5 class="mb-0 text-white"><?php echo e(Auth::user()->name); ?></h5>
                            <span class="badge bg-info text-dark"><?php echo e(ucfirst(Auth::user()->role)); ?></span>
                        </div>
                    </div>
                    
                    <table class="table table-borderless table-sm text-white mb-0">
                        <tr>
                            <td class="text-secondary">Email</td>
                            <td>: <?php echo e(Auth::user()->email); ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Login Terakhir</td>
                            <td>: <?php echo e(now()->format('d/m/Y H:i')); ?></td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="<?php echo e(route('profile')); ?>" class="btn btn-outline-info w-100">Lihat Profil Saya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Menampilkan Grafik -->
<script>
    // Data dari Controller
    const courseData = {
        labels: <?php echo json_encode($enrollmentPerCourse->pluck('name')); ?>,
        data: <?php echo json_encode($enrollmentPerCourse->pluck('total')); ?>

    };

    const trendData = {
        labels: <?php echo json_encode($trendEnrollment->pluck('month')); ?>,
        data: <?php echo json_encode($trendEnrollment->pluck('total')); ?>

    };

    // Grafik 1: Bar Chart (Enrollment per Course)
    const ctx1 = document.getElementById('chartCourse').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: courseData.labels,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: courseData.data,
                backgroundColor: 'rgba(0, 210, 255, 0.6)',
                borderColor: '#00d2ff',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            },
            plugins: { legend: { labels: { color: '#fff' } } }
        }
    });

    // Grafik 2: Line Chart (Trend Enrollment)
    const ctx2 = document.getElementById('chartTrend').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: trendData.labels,
            datasets: [{
                label: 'Total Enrollment',
                data: trendData.data,
                backgroundColor: 'rgba(255, 0, 127, 0.2)',
                borderColor: '#ff007f',
                borderWidth: 2,
                pointBackgroundColor: '#ff007f',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            },
            plugins: { legend: { labels: { color: '#fff' } } }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/auth/dashboard.blade.php ENDPATH**/ ?>