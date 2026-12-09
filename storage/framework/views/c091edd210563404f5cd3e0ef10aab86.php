<header class="custom-navbar py-2" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid #334155; position: sticky; top: 0; z-index: 1000;">
    <!-- max-width: 1300px agar sejajar dengan tabel di bawahnya -->
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 1300px; margin: 0 auto;">
        
        <!-- 1. KIRI: Logo & Teks -->
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <div class="logo-badge" style="background: #3b82f6; color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold; font-size: 1.3rem; box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);">
                K
            </div>
            <div>
                <h1 class="text-white m-0 fw-bold" style="font-size: 1.15rem; line-height: 1.2; letter-spacing: 0.5px;">KursusKu</h1>
                <p class="text-secondary m-0" style="font-size: 0.7rem; line-height: 1;">Pemrograman Web III</p>
            </div>
        </div>

        <!-- 2. TENGAH: Menu Navigasi (Rapi & Rapat) -->
        <div class="d-none d-lg-flex align-items-center gap-4">
            <a href="<?php echo e(route('home')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Beranda</a>
            <a href="#alur-mvc" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Alur MVC</a>
            <a href="<?php echo e(route('courses.index')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Kursusku</a>
            
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('admin.peserta')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Data Peserta</a>
                <a href="<?php echo e(route('admin.pendaftaran')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Data Pendaftaran</a>
                
                <!-- TAMBAHAN MENU AUDIT LOG -->
                <a href="<?php echo e(route('audit-logs.index')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Audit Log</a>

                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="#" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Kelola Akun</a>
                <?php endif; ?>
            <?php endif; ?>

            <a href="<?php echo e(route('enrollments.create')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Pendaftaran</a>
            <a href="<?php echo e(route('public.register')); ?>" class="nav-link-custom text-light text-decoration-none" style="font-size: 0.9rem; font-weight: 500;">Daftar Publik</a>
        </div>

        <!-- 3. KANAN: Tombol Aksi (Dibuat ringkas) -->
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-sm px-4 fw-bold" style="border-radius: 6px;">Login</a>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-info btn-sm px-3 fw-bold" style="border-radius: 6px; font-size: 0.85rem;">Dashboard</a>
                <a href="<?php echo e(route('profile')); ?>" class="btn btn-outline-info btn-sm px-3 fw-bold" style="border-radius: 6px; font-size: 0.85rem;">Profil Saya</a>
                
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger btn-sm px-3 fw-bold" style="border-radius: 6px; font-size: 0.85rem;">Logout</button>
                </form>
            <?php endif; ?>
        </div>
        
    </div>
</header><?php /**PATH C:\laragon\www\kursusku\resources\views/partials/navbar.blade.php ENDPATH**/ ?>