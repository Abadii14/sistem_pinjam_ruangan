<?php
/**
 * @var int $total_ormawa
 * @var int $total_ruangan
 * @var int $total_reservasi
 * @var int $res_menunggu
 * @var int $res_disetujui
 * @var int $res_ditolak
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-muted mb-0">Selamat datang kembali! Berikut adalah ikhtisar dari sistem reservasi ruangan.</p>
    </div>
</div>

<!-- Statistic Cards Row -->
<div class="row g-4 mb-4">
    <!-- Total ORMAWA -->
    <div class="col-md-4">
        <div class="card card-custom h-100 border-start border-4 border-primary bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2">Total ORMAWA</h6>
                    <h2 class="fw-bold mb-0"><?= esc($total_ormawa) ?></h2>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="fa-solid fa-users fa-2x"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= base_url('admin/organizations') ?>" class="small text-decoration-none fw-semibold">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Total Ruangan -->
    <div class="col-md-4">
        <div class="card card-custom h-100 border-start border-4 border-success bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2">Total Ruangan</h6>
                    <h2 class="fw-bold mb-0"><?= esc($total_ruangan) ?></h2>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="fa-solid fa-door-open fa-2x"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= base_url('admin/rooms') ?>" class="small text-decoration-none fw-semibold text-success">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Total Reservasi -->
    <div class="col-md-4">
        <div class="card card-custom h-100 border-start border-4 border-info bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2">Total Reservasi</h6>
                    <h2 class="fw-bold mb-0"><?= esc($total_reservasi) ?></h2>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                    <i class="fa-solid fa-calendar-check fa-2x"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= base_url('admin/reservations') ?>" class="small text-decoration-none fw-semibold text-info">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Menunggu Persetujuan -->
    <div class="col-md-3">
        <div class="card card-custom border-0 bg-warning bg-opacity-10 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2">Menunggu</span>
                <i class="fa-solid fa-clock fa-2x text-warning"></i>
            </div>
            <h5 class="fw-semibold mb-1 text-dark">Reservasi Menunggu</h5>
            <h1 class="fw-bold mb-0 text-dark"><?= esc($res_menunggu) ?></h1>
            <p class="text-muted small mt-2 mb-0">Memerlukan tinjauan dan konfirmasi admin.</p>
        </div>
    </div>

    <!-- Disetujui -->
    <div class="col-md-3">
        <div class="card card-custom border-0 bg-success bg-opacity-10 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge bg-success text-white fw-bold px-3 py-2">Disetujui</span>
                <i class="fa-solid fa-circle-check fa-2x text-success"></i>
            </div>
            <h5 class="fw-semibold mb-1 text-dark">Reservasi Disetujui</h5>
            <h1 class="fw-bold mb-0 text-dark"><?= esc($res_disetujui) ?></h1>
            <p class="text-muted small mt-2 mb-0">Ruangan telah dijadwalkan secara sah.</p>
        </div>
    </div>

    <!-- Selesai -->
    <div class="col-md-3">
        <div class="card card-custom border-0 bg-info bg-opacity-10 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge bg-info text-white fw-bold px-3 py-2">Selesai</span>
                <i class="fa-solid fa-flag-checkered fa-2x text-info"></i>
            </div>
            <h5 class="fw-semibold mb-1 text-dark">Reservasi Selesai</h5>
            <h1 class="fw-bold mb-0 text-dark"><?= esc($res_selesai ?? 0) ?></h1>
            <p class="text-muted small mt-2 mb-0">Peminjaman yang telah selesai terlaksana.</p>
        </div>
    </div>

    <!-- Ditolak -->
    <div class="col-md-3">
        <div class="card card-custom border-0 bg-danger bg-opacity-10 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge bg-danger text-white fw-bold px-3 py-2">Ditolak</span>
                <i class="fa-solid fa-circle-xmark fa-2x text-danger"></i>
            </div>
            <h5 class="fw-semibold mb-1 text-dark">Reservasi Ditolak</h5>
            <h1 class="fw-bold mb-0 text-dark"><?= esc($res_ditolak) ?></h1>
            <p class="text-muted small mt-2 mb-0">Ditolak atau dibatalkan karena suatu alasan.</p>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6 mb-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Akses Pintar Admin</h5>
            <p class="text-muted small mb-4">Gunakan tautan di bawah ini untuk mengakses modul manajemen sistem dengan cepat.</p>
            <div class="row g-2">
                <div class="col-6">
                    <a href="<?= base_url('admin/rooms/new') ?>" class="btn btn-outline-primary w-100 py-2 fw-semibold small">
                        <i class="fa-solid fa-plus-circle me-1"></i> Tambah Ruangan
                    </a>
                </div>
                <div class="col-6">
                    <a href="<?= base_url('admin/organizations/new') ?>" class="btn btn-outline-primary w-100 py-2 fw-semibold small">
                        <i class="fa-solid fa-plus-circle me-1"></i> Tambah ORMAWA
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-question text-info me-2"></i>Panduan Sistem</h5>
            <p class="text-muted small mb-0">
                Persetujuan reservasi harus dicek secara berkala. Sistem secara otomatis menolak persetujuan jika terjadi konflik jadwal pada waktu yang sama. Jika ada permohonan yang ditolak, pastikan memberikan alasan yang jelas pada kolom catatan admin.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
