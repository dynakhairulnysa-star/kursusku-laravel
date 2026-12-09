

<?php $__env->startSection('content'); ?>
<div class="container py-5" style="min-height: 80vh;">
    <!-- Judul Halaman -->
    <div class="mb-4 text-center"> <!-- Tambahan text-center agar judul di tengah -->
        <h6 class="text-primary fw-bold" style="letter-spacing: 2px;">MY PROFILE</h6>
        <h2 class="text-white fw-bold">Profil Saya</h2>
        <p class="text-secondary">Perbarui identitas, kontak, email login, dan password Anda.</p>
    </div>

    <!-- KUNCI UTAMA: justify-content-center agar berada tepat di tengah -->
    <div class="row g-4 justify-content-center">
        
        <!-- KOLOM KIRI: IDENTITAS & KONTAK (Dibuat col-lg-6 agar tidak terlalu lebar) -->
        <div class="col-lg-6 col-md-12">
            <div class="card bg-dark text-white border-secondary shadow-lg h-100" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="bi bi-person-circle me-2 text-primary"></i>Identitas & Kontak</h5>
                    <p class="text-muted mb-4" style="font-size: 0.85rem;">Role tidak dapat diubah dari halaman profil pribadi.</p>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" value="<?php echo e(Auth::user()->name); ?>" readonly>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Email Login <span class="text-danger">*</span></label>
                            <input type="email" class="form-control bg-dark text-white border-secondary" value="<?php echo e(Auth::user()->email); ?>" readonly>
                            <small class="text-muted" style="font-size: 0.75rem;">Setelah disimpan, email baru digunakan pada login berikutnya.</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Nomor HP</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Jabatan</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" value="Administrator Sistem" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Instansi / Unit</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" value="KursusKu" readonly>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-secondary mb-1" style="font-size: 0.9rem;">Alamat</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Masukkan alamat lengkap Anda">
                    </div>

                    <button class="btn btn-success px-4 py-2 fw-bold w-100" style="background-color: #0f766e; border: none;">Simpan Perubahan</button>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: ACCESS & SECURITY (Dibuat col-lg-4 agar seimbang) -->
        <div class="col-lg-4 col-md-12">
            <!-- Account Access -->
            <div class="card bg-dark text-white border-secondary mb-4 shadow-lg" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="text-secondary fw-bold mb-3" style="letter-spacing: 1px;">ACCOUNT ACCESS</h6>
                    <h5 class="fw-bold mb-4">Informasi akses</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Role</span>
                        <span class="badge bg-dark border border-secondary text-white"><?php echo e(ucfirst(Auth::user()->role ?? 'User')); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Status</span>
                        <span class="badge bg-success">Aktif</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Login terakhir</span>
                        <span class="text-secondary" style="font-size: 0.9rem;"><?php echo e(now()->translatedFormat('d/m/Y H:i')); ?></span>
                    </div>
                </div>
            </div>

            <!-- Security (Ganti Password) -->
            <div class="card bg-dark text-white border-secondary shadow-lg" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="text-secondary fw-bold mb-1" style="letter-spacing: 1px;">SECURITY</h6>
                    <h5 class="fw-bold mb-2">Ganti Password</h5>
                    <p class="text-secondary mb-4" style="font-size: 0.8rem;">Password baru minimal 8 karakter serta mengandung huruf besar, kecil, angka, dan simbol.</p>
                    
                    <form method="POST" action="<?php echo e(route('profile.updatePassword')); ?>">
                        <?php echo csrf_field(); ?>
                        
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger p-2" style="font-size: 0.85rem;">
                                <?php echo e($errors->first()); ?>

                            </div>
                        <?php endif; ?>
                        <?php if(session('success')): ?>
                            <div class="alert alert-success p-2" style="font-size: 0.85rem;">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Password Saat Ini</label>
                            <input type="password" name="password_saat_ini" class="form-control bg-dark text-white border-secondary" placeholder="••••••••" required>
                        </div>
                        <div class="mb-4">
                            <label class="text-secondary mb-1" style="font-size: 0.9rem;">Password Baru</label>
                            <input type="password" name="password_baru" class="form-control bg-dark text-white border-secondary" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-outline-secondary w-100 fw-bold">Perbarui Password</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku\resources\views/auth/profile.blade.php ENDPATH**/ ?>