<?php
/**
 * @var array $reservation
 * @var array $rooms
 * @var array $reservations
 * @var int $total_res
 * @var int $res_menunggu
 * @var int $res_disetujui
 * @var int $res_ditolak
 * @var int $res_selesai
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1">Dashboard ORMAWA</h4>
        <p class="text-muted mb-0">Selamat datang di Panel Kegiatan Organisasi Mahasiswa Universitas Mulia Balikpapan.</p>
    </div>
</div>

<!-- ORMAWA Stats Cards -->
<div class="row g-3 mb-4">
    <!-- Total Pengajuan -->
    <div class="col">
        <div class="card card-custom h-100 border-start border-4 border-primary bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2" style="font-size: 13px;">Total Pengajuan</h6>
                    <h2 class="fw-bold mb-0"><?= esc($total_res) ?></h2>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                    <i class="fa-solid fa-list-check fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menunggu Persetujuan -->
    <div class="col">
        <div class="card card-custom h-100 border-start border-4 border-warning bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2" style="font-size: 13px;">Menunggu</h6>
                    <h2 class="fw-bold mb-0"><?= esc($res_menunggu) ?></h2>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                    <i class="fa-solid fa-clock fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Disetujui -->
    <div class="col">
        <div class="card card-custom h-100 border-start border-4 border-success bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2" style="font-size: 13px;">Disetujui</h6>
                    <h2 class="fw-bold mb-0"><?= esc($res_disetujui) ?></h2>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                    <i class="fa-solid fa-circle-check fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Selesai -->
    <div class="col">
        <div class="card card-custom h-100 border-start border-4 border-info bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2" style="font-size: 13px;">Selesai</h6>
                    <h2 class="fw-bold mb-0"><?= esc($res_selesai ?? 0) ?></h2>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-2">
                    <i class="fa-solid fa-flag-checkered fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Ditolak -->
    <div class="col">
        <div class="card card-custom h-100 border-start border-4 border-danger bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-2" style="font-size: 13px;">Ditolak</h6>
                    <h2 class="fw-bold mb-0"><?= esc($res_ditolak) ?></h2>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2">
                    <i class="fa-solid fa-circle-xmark fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Guidelines -->
<div class="row g-4">
    <!-- Quick Actions -->
    <div class="col-md-6">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-bolt text-primary me-2"></i>Aktivitas Cepat</h5>
            <p class="text-muted small mb-4">Mulai membuat pengajuan peminjaman ruangan baru untuk agenda kegiatan organisasi Anda.</p>
            <div class="d-grid gap-2">
                <a href="<?= base_url('ormawa/reservations/new') ?>" class="btn btn-primary py-2.5 fw-semibold">
                    <i class="fa-solid fa-calendar-plus me-1"></i> Ajukan Reservasi Ruangan
                </a>
                <a href="<?= base_url('ormawa/reservations') ?>" class="btn btn-outline-secondary py-2.5 fw-semibold">
                    <i class="fa-solid fa-history me-1"></i> Lihat Riwayat Pengajuan
                </a>
            </div>
        </div>
    </div>

    <!-- Guidelines -->
    <div class="col-md-6">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-circle-question me-2"></i>Aturan Peminjaman Ruangan</h5>
            <ol class="small text-muted ps-3 mb-0">
                <li class="mb-2">Pastikan ruangan yang akan dipilih berstatus <strong>"Tersedia"</strong>.</li>
                <li class="mb-2">Lakukan pengecekan jadwal di riwayat agar tidak bertabrakan dengan ormawa lain.</li>
                <li class="mb-2">Persiapkan berkas <strong>Surat Permohonan</strong> dan <strong>Rundown Kegiatan</strong> dalam format <strong>PDF</strong> (maksimal 2MB per berkas).</li>
                <li class="mb-2">Admin akan memproses pengajuan. Status pengajuan dapat dilihat di halaman riwayat reservasi.</li>
            </ol>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
