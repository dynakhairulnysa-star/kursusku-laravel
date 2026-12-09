<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* 1. RESET BODY */
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #050B14; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden; 
        }

        /* 2. CANVAS ANIMASI DIPAKSA MUNCUL DI PALING DEPAN */
        #canvas-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999; /* Angka besar agar tidak tertimpa CSS lain */
            pointer-events: none; /* Agar animasi tidak menghalangi klik form */
        }

        /* 3. KONTAINER UTAMA */
        .full-screen-container {
            position: relative;
            z-index: 10; /* Di bawah canvas */
            width: 100vw;
            height: 100vh;
            display: flex;
        }

        /* 4. PANEL KIRI (DIBUAT SANGAT TRANSPARAN) */
        .left-panel {
            width: 50%;
            /* Gunakan warna dengan alpha rendah (0.4) agar tembus pandang */
            background-color: rgba(30, 58, 138, 0.4); 
            padding: 5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* 5. PANEL KANAN (DIBUAT SANGAT TRANSPARAN) */
        .right-panel {
            width: 50%;
            background-color: rgba(15, 23, 42, 0.6); /* Tembus pandang */
            padding: 5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* 6. STYLING FORM (Input, Tombol, dll) */
        .form-control {
            background-color: rgba(30, 41, 59, 0.9);
            border: 1px solid rgba(71, 85, 105, 0.5);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            font-size: 1.1rem;
        }
        .form-control:focus {
            background-color: rgba(30, 41, 59, 1);
            color: white;
            border-color: #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); 
        }
        .form-label { color: #cbd5e1; font-weight: 600; margin-bottom: 8px; }
        
        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            color: white;
            font-weight: 700;
            padding: 15px;
            font-size: 1.1rem;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        .btn-login:hover {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.8);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <!-- CANVAS ANIMASI -->
    <canvas id="canvas-bg"></canvas>

    <!-- KONTEN -->
    <div class="full-screen-container">
        
        <!-- KIRI -->
        <div class="left-panel">
            <h1 class="text-white fw-bold mb-4" style="font-size: 4rem; line-height: 1.2; text-shadow: 0 0 20px rgba(255,255,255,0.2);">
                Selamat Datang<br> <span style="color: #60a5fa; text-shadow: 0 0 20px rgba(96,165,250,0.5);">Kembali!</span> 👋
            </h1>
            <p class="text-light mb-0" style="font-size: 1.3rem; line-height: 1.6; opacity: 0.9;">
                Masuk ke akun Anda untuk melanjutkan perjalanan belajar dan mengelola kursus Anda di KursusKu.
            </p>
        </div>

        <!-- KANAN -->
        <div class="right-panel">
            <div class="w-100" style="max-width: 500px; margin: 0 auto;">
                <h3 class="text-white fw-bold mb-2" style="font-size: 2.5rem; text-shadow: 0 0 15px rgba(255,255,255,0.2);">Masuk ke Dashboard</h3>
                <p class="text-secondary mb-5" style="font-size: 1.1rem;">Silakan masukkan kredensial Anda.</p>

                <!-- TAMBAHAN: PESAN LOGOUT BERHASIL -->
                <?php if(session('success')): ?>
                    <div class="alert alert-success" style="background: rgba(25, 135, 84, 0.2); border: 1px solid #198754; color: #75b798; border-radius: 10px;">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <!-- PESAN ERROR LOGIN -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #fca5a5; border-radius: 10px;">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                            class="form-control" placeholder="Masukkan email Anda">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="passwordInput" required
                                class="form-control" placeholder="••••••••" style="padding-right: 50px;">
                            
                            <button type="button" onclick="togglePassword()" class="position-absolute top-50 end-0 translate-middle-y me-4" style="background: none; border: none; color: #94a3b8; padding: 0;">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-5 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" style="background-color: rgba(30, 41, 59, 1); border-color: rgba(71, 85, 105, 0.5);">
                            <label class="form-check-label text-secondary" for="remember">Ingat Saya</label>
                        </div>
                        <a href="#" class="text-decoration-none text-primary">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-login">Masuk ke Dashboard</button>
                </form>

                <div class="mt-5 text-center">
                    <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-secondary">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT ANIMASI -->
    <script>
        // Hide/Show Password
        function togglePassword() {
            var passwordInput = document.getElementById('passwordInput');
            var eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                passwordInput.type = "password";
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        }

        // PARTIKEL ANIMASI (Dipaksa muncul)
        const canvas = document.getElementById('canvas-bg');
        const ctx = canvas.getContext('2d');
        let width, height, particles = [];

        function resize() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 1.5; 
                this.vy = (Math.random() - 0.5) * 1.5;
                this.radius = Math.random() * 2 + 1;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > width) this.vx *= -1;
                if (this.y < 0 || this.y > height) this.vy *= -1;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(96, 165, 250, 1)'; // Titik biru terang solid
                ctx.fill();
            }
        }

        const particleCount = Math.min(150, Math.floor(width * height / 10000)); 
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            particles.forEach(p => { p.update(); p.draw(); });

            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < 180) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(59, 130, 246, ${1 - distance / 180})`;
                        ctx.lineWidth = 1.5;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>
</html><?php /**PATH C:\laragon\www\kursusku\resources\views/auth/login.blade.php ENDPATH**/ ?>