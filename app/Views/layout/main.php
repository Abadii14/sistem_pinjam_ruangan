<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) . ' - ' : '' ?>SIPERMAWA UM Balikpapan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); box-shadow: 4px 0 10px rgba(0,0,0,0.1); z-index: 100; transition: all 0.3s; }
        .sidebar .brand { padding: 1.5rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); color: #fff; text-align: center; }
        .sidebar .nav-link { color: #94a3b8; padding: 0.8rem 1.5rem; font-weight: 500; border-radius: 0.375rem; margin: 0.2rem 1rem; transition: all 0.2s; }
        .sidebar .nav-link:hover { color: #fff; background-color: rgba(255,255,255,0.05); }
        .sidebar .nav-link.active { color: #fff; background-color: #3b82f6; }
        .sidebar .nav-link i { margin-right: 0.75rem; width: 1.25rem; text-align: center; }

        /* Navbar & Content */
        .navbar { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); padding: 1rem 1.5rem; }
        .content-wrapper { padding: 2rem; }
        
        /* Utility */
        .card-custom { border: none; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        
        /* SweetAlert Customization */
        .swal2-sipermawa-popup { border-radius: 16px !important; padding: 2rem 1.5rem !important; }
        .swal2-sipermawa-title { font-weight: 700 !important; color: #1e293b !important; }
        .swal2-sipermawa-toast { border-radius: 12px !important; background: #ffffff !important; border-left: 5px solid #3b82f6 !important; }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="brand">
                <i class="fa-solid fa-building-circle-check fa-2x mb-2 text-primary"></i>
                <h6 class="mb-0 fw-bold">SIPERMAWA</h6>
                <small class="text-muted">Univ. Mulia Balikpapan</small>
            </div>
            
            <div class="nav flex-column mt-4">
                <?php if (session()->get('role') === 'admin') : ?>
                    <a class="nav-link <?= url_is('admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    <a class="nav-link <?= url_is('admin/organizations*') ? 'active' : '' ?>" href="<?= base_url('admin/organizations') ?>"><i class="fa-solid fa-users"></i> Data ORMAWA</a>
                    <a class="nav-link <?= url_is('admin/rooms*') ? 'active' : '' ?>" href="<?= base_url('admin/rooms') ?>"><i class="fa-solid fa-door-open"></i> Data Ruangan</a>
                    <a class="nav-link <?= url_is('admin/reservations*') ? 'active' : '' ?>" href="<?= base_url('admin/reservations') ?>"><i class="fa-solid fa-calendar-check"></i> Data Reservasi</a>
                <?php else : ?>
                    <a class="nav-link <?= url_is('ormawa/dashboard') ? 'active' : '' ?>" href="<?= base_url('ormawa/dashboard') ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    <a class="nav-link <?= url_is('ormawa/reservations/new') ? 'active' : '' ?>" href="<?= base_url('ormawa/reservations/new') ?>"><i class="fa-solid fa-calendar-plus"></i> Ajukan Reservasi</a>
                    <a class="nav-link <?= (url_is('ormawa/reservations') && !url_is('ormawa/reservations/new')) ? 'active' : '' ?>" href="<?= base_url('ormawa/reservations') ?>"><i class="fa-solid fa-history"></i> Riwayat Reservasi</a>
                <?php endif; ?>
                
                <hr class="mx-3 my-2 border-secondary">
                <a class="nav-link text-danger" href="<?= base_url('logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 ms-auto">
            <nav class="navbar navbar-expand navbar-light">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"><i class="fa-solid fa-bars"></i></button>
                    <span class="navbar-text fw-semibold"><i class="fa-solid fa-calendar-days text-primary me-1"></i> Sistem Informasi Reservasi</span>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="text-end me-3 d-none d-sm-block">
                            <h6 class="mb-0 fw-bold"><?= esc(session()->get('username')) ?></h6>
                            <small class="text-muted text-capitalize"><?= esc(session()->get('role')) ?></small>
                        </div>
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fa-solid fa-user"></i></div>
                    </div>
                </div>
            </nav>

            <div class="content-wrapper">
                <?= $this->renderSection('content') ?>
            </div>
            
            <footer class="text-center py-3 text-muted border-top bg-white mt-auto">
                <small>&copy; <?= date('Y') ?> Universitas Mulia Balikpapan. All rights reserved.</small>
            </footer>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Init DataTables globally
        if ($('.datatables').length) {
            $('.datatables').DataTable({ "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" } });
        }

        // Global Toast Notification
        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true,
            customClass: { popup: 'swal2-sipermawa-toast' }
        });

        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({ icon: 'success', title: '<?= session()->getFlashdata('success') ?>' });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({ icon: 'error', title: '<?= session()->getFlashdata('error') ?>' });
        <?php endif; ?>
    });
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>