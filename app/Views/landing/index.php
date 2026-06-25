<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERMAWA - Sistem Reservasi Ruangan ORMAWA</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Custom CSS styling matching the Navy/Blue Color Palette of Login & Dashboard -->
    <style>
        :root {
            --bg-dark-start: #1e293b;
            --bg-dark-end: #0f172a;
            --bg-card: rgba(15, 23, 42, 0.8);
            --primary-blue: #3b82f6;
            --primary-blue-hover: #2563eb;
            --primary-glow: rgba(59, 130, 246, 0.35);
            --text-muted: #94a3b8;
            --font-family: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-family);
            background: linear-gradient(135deg, var(--bg-dark-start) 0%, var(--bg-dark-end) 100%);
            color: #ffffff;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Hero Wrapper */
        .hero-wrapper {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1;
            overflow: hidden;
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

        /* Slide-in animation from right screen edge to left */
        .bg-image {
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transform: translateX(100%) scale(1.05);
            animation: bgSlideIn 2.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes bgSlideIn {
            0% {
                transform: translateX(100%) scale(1.05);
                opacity: 0;
            }
            100% {
                transform: translateX(0) scale(1);
                opacity: 0.16; /* Subtle transparency so background text remains perfectly readable */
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

        /* Navbar Styling */
        .navbar-custom {
            padding: 1.5rem 2rem;
            background: transparent;
            z-index: 10;
        }

        .navbar-brand-custom {
            font-weight: 850;
            font-size: 1.8rem;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform 0.3s ease;
        }

        .navbar-brand-custom:hover {
            transform: scale(1.02);
            color: #ffffff;
        }

        .navbar-brand-custom span {
            color: var(--primary-blue);
        }

        .btn-navbar-login {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-weight: 600;
            border: none;
            padding: 0.6rem 1.8rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px var(--primary-glow);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn-navbar-login:hover {
            background-color: var(--primary-blue-hover);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
        }

        /* Hero Content Styling */
        .hero-content {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            z-index: 5;
        }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 4rem;
            max-width: 820px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), 0 0 25px rgba(59, 130, 246, 0.05);
            text-align: center;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hero-title {
            font-weight: 800;
            font-size: 2.8rem;
            line-height: 1.25;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 60%, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.1rem;
            }
            .glass-card {
                padding: 2rem 1.5rem;
            }
            .navbar-custom {
                padding: 1rem;
            }
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.65;
            margin-bottom: 1.5rem;
            font-weight: 400;
        }

        .hero-support-text {
            font-size: 0.9rem;
            color: #60a5fa;
            margin-bottom: 2.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .btn-cta {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 700;
            border: none;
            padding: 1rem 3rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px var(--primary-glow);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-cta:hover {
            background-color: var(--primary-blue-hover);
            color: #ffffff;
            transform: scale(1.03) translateY(-2px);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.7);
        }

        .btn-cta i {
            transition: transform 0.3s ease;
        }

        .btn-cta:hover i {
            transform: translateX(5px);
        }

        /* Footer Styling */
        .footer-custom {
            padding: 1.5rem;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.25);
            border-top: 1px solid rgba(255, 255, 255, 0.02);
            z-index: 10;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <div class="hero-wrapper">
        <!-- Background image slide-in element -->
        <div class="bg-image-container">
            <img src="<?= base_url('assets/images/sipermawa_bg.png') ?>" alt="University Space" class="bg-image">
        </div>
        <div class="bg-overlay"></div>
        <div class="grid-layer"></div>

        <!-- Navigation bar -->
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a class="navbar-brand-custom" href="<?= base_url() ?>">
                    <i class="fa-solid fa-building-circle-check text-primary me-1"></i>SIPER<span>MAWA</span>
                </a>
                <div>
                    <a href="<?= base_url('login') ?>" class="btn btn-navbar-login">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk
                    </a>
                </div>
            </div>
        </nav>

        <!-- Hero content center card -->
        <div class="hero-content">
            <div class="glass-card">
                <div class="mb-3">
                    <span class="badge bg-primary bg-opacity-25 text-primary px-3 py-2 border border-primary border-opacity-50 small fw-bold">
                        <i class="fa-solid fa-bolt me-1"></i> Portal Mahasiswa & Admin
                    </span>
                </div>
                <h1 class="hero-title">Reservasi Ruangan ORMAWA Jadi Lebih Mudah</h1>
                
                <p class="hero-subtitle">
                    SIPERMAWA membantu organisasi mahasiswa Universitas Mulia Balikpapan dalam mengajukan peminjaman ruangan, memantau status pengajuan, dan mengurangi risiko bentrok jadwal kegiatan.
                </p>
                
                <p class="hero-support-text">
                    <i class="fa-solid fa-circle-check me-1"></i> Digital • Terstruktur • Transparan
                </p>
                
                <a href="<?= base_url('login') ?>" class="btn btn-cta">
                    Masuk ke Sistem <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer-custom">
            &copy; 2026 Universitas Mulia Balikpapan. All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
