<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>SIPERMAWA UM Balikpapan</title>
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }
        
        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 100;
            transition: all 0.3s;
        }
        .sidebar .brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            text-align: center;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.8rem 1.5rem;
            font-weight: 500;
            border-radius: 0.375rem;
            margin: 0.2rem 1rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.05);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #3b82f6;
        }
        .sidebar .nav-link i {
            margin-right: 0.75rem;
            width: 1.25rem;
            text-align: center;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            padding: 1rem 1.5rem;
        }

        /* Content Area */
        .content-wrapper {
            padding: 2rem;
        }

        /* Card Custom Styling */
        .card-custom {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -2px rgba(0,0,0,0.04);
        }

        /* Status Badges */
        .badge-status {
            padding: 0.5em 0.8em;
            font-weight: 600;
            border-radius: 0.5rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="brand">
                <i class="fa-solid fa-building-circle-check fa-2x mb-2 text-primary"></i>
                <h6 class="mb-0 fw-bold">SIPERMAWA</h6>
                <small class="text-muted">Univ. Mulia Balikpapan</small>
            </div>
            
            <div class="nav flex-column mt-4">
                <?php if (session()->get('role') === 'admin') : ?>
                    <!-- Menu Admin -->
                    <a class="nav-link <?= (url_is('admin/dashboard') ? 'active' : '') ?>" href="<?= base_url('admin/dashboard') ?>">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link <?= (url_is('admin/organizations*') ? 'active' : '') ?>" href="<?= base_url('admin/organizations') ?>">
                        <i class="fa-solid fa-users"></i> Data ORMAWA
                    </a>
                    <a class="nav-link <?= (url_is('admin/rooms*') ? 'active' : '') ?>" href="<?= base_url('admin/rooms') ?>">
                        <i class="fa-solid fa-door-open"></i> Data Ruangan
                    </a>
                    <a class="nav-link <?= (url_is('admin/reservations*') ? 'active' : '') ?>" href="<?= base_url('admin/reservations') ?>">
                        <i class="fa-solid fa-calendar-check"></i> Data Reservasi
                    </a>
                <?php else : ?>
                    <!-- Menu ORMAWA -->
                    <a class="nav-link <?= (url_is('ormawa/dashboard') ? 'active' : '') ?>" href="<?= base_url('ormawa/dashboard') ?>">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link <?= (url_is('ormawa/reservations/new') ? 'active' : '') ?>" href="<?= base_url('ormawa/reservations/new') ?>">
                        <i class="fa-solid fa-calendar-plus"></i> Ajukan Reservasi
                    </a>
                    <a class="nav-link <?= (url_is('ormawa/reservations') && !url_is('ormawa/reservations/new') ? 'active' : '') ?>" href="<?= base_url('ormawa/reservations') ?>">
                        <i class="fa-solid fa-history"></i> Riwayat Reservasi
                    </a>
                <?php endif; ?>
                
                <hr class="mx-3 my-2 border-secondary">
                
                <a class="nav-link text-danger" href="<?= base_url('logout') ?>">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-9 col-lg-10 ms-auto">
            <!-- Header Navbar -->
            <nav class="navbar navbar-expand navbar-light">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    
                    <span class="navbar-text fw-semibold text-secondary">
                        <i class="fa-solid fa-calendar-days text-primary me-1"></i> Sistem Informasi Reservasi Ruangan ORMAWA
                    </span>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <div class="text-end me-3 d-none d-sm-block">
                            <h6 class="mb-0 fw-bold"><?= esc(session()->get('username')) ?></h6>
                            <small class="text-muted text-capitalize"><?= esc(session()->get('role')) ?></small>
                        </div>
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Wrapper -->
            <div class="content-wrapper">
                <!-- Session Alert Notification -->
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Render Section Content -->
                <?= $this->renderSection('content') ?>
            </div>
            
            <!-- Footer -->
            <footer class="text-center py-3 text-muted border-top bg-white mt-auto">
                <small>&copy; <?= date('Y') ?> Universitas Mulia Balikpapan. All rights reserved.</small>
            </footer>
        </div>
    </div>
</div>

<!-- JS Libraries -->
<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTables automatically on any table with .datatables class
        if ($('.datatables').length) {
            $('.datatables').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                }
            });
        }
    });
</script>
</body>
</html>
