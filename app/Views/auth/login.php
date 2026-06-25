<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPERMAWA UM Balikpapan</title>
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        /* Sliding Background Image container */
        .bg-image-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-image {
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transform: scale(1.05);
            animation: bgFadeIn 1.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes bgFadeIn {
            0% {
                transform: scale(1.05);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 0.16;
            }
        }

        /* Overlay with radial dark blue gradient */
        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(30, 41, 59, 0.3) 0%, rgba(15, 23, 42, 0.92) 80%);
            z-index: -1;
            pointer-events: none;
        }

        /* Abstract grid overlay layer */
        .grid-layer {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
            pointer-events: none;
        }
        
        .login-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 30px rgba(59, 130, 246, 0.1);
            background-color: #ffffff;
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: cardSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.2s;
            z-index: 10;
        }

        @keyframes cardSlideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background-color: #3b82f6;
            color: #ffffff;
            padding: 3rem 2rem 2rem;
            text-align: center;
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1.5rem;
            background-color: #ffffff;
            clip-path: ellipse(60% 100% at 50% 100%);
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background-color: #ffffff;
            color: #3b82f6;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .login-body {
            padding: 2.5rem 2.25rem;
        }

        .form-control-icon {
            position: relative;
        }

        .form-control-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .form-control-icon .form-control {
            padding-left: 2.75rem;
            height: 3rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
        }

        .form-control-icon .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        }

        .btn-login {
            height: 3rem;
            border-radius: 0.5rem;
            font-weight: 600;
            background-color: #3b82f6;
            border: none;
            transition: all 0.2s;
        }

        .btn-login:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="bg-image-container">
    <img src="<?= base_url('assets/images/sipermawa_bg.png') ?>" alt="University Space" class="bg-image">
</div>
<div class="bg-overlay"></div>
<div class="grid-layer"></div>

<div class="login-card">
    <div class="login-header">
        <div class="brand-icon">
            <i class="fa-solid fa-building-circle-check fa-2x"></i>
        </div>
        <h4 class="fw-bold mb-1">SIPERMAWA</h4>
        <p class="mb-0 text-white-50 small">Sistem Reservasi Ruangan ORMAWA UM Balikpapan</p>
    </div>
    
    <div class="login-body">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show border-0 small" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 small" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="username" class="form-label text-secondary small fw-semibold">Username</label>
                <div class="form-control-icon">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" value="<?= old('username') ?>" required>
                </div>
                <?php if (isset($errors['username'])): ?>
                    <div class="text-danger small mt-1"><?= $errors['username'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-secondary small fw-semibold">Password</label>
                <div class="form-control-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <?php if (isset($errors['password'])): ?>
                    <div class="text-danger small mt-1"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem
            </button>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
