<?php
/**
 * @var array $reservation
 * @var array $room
 * @var array $reservations
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/rooms') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Detail Ruangan</h4>
        <p class="text-muted mb-0 small">Informasi terperinci dan riwayat penggunaan ruangan.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Room Info Card -->
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <div class="text-center mb-4 pb-3 border-bottom">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-door-open fa-3x"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?= esc($room['nama_ruangan']) ?></h5>
                <span class="badge bg-secondary text-white"><?= esc($room['gedung']) ?></span>
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Tipe Ruangan</label>
                <span class="fw-semibold text-dark"><?= esc($room['tipe_ruangan']) ?></span>
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Kapasitas Maksimal</label>
                <span class="fw-semibold text-dark"><i class="fa-solid fa-users me-1 text-muted"></i> <?= esc($room['kapasitas']) ?> Kursi</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Status Saat Ini</label>
                <?php if ($room['status'] === 'tersedia') : ?>
                    <span class="badge bg-success text-white">Tersedia</span>
                <?php else : ?>
                    <span class="badge bg-danger text-white">Tidak Tersedia</span>
                <?php endif; ?>
            </div>

            <div class="d-grid mt-4">
                <a href="<?= base_url('admin/rooms/edit/' . $room['id']) ?>" class="btn btn-warning text-dark fw-semibold">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Ruangan
                </a>
            </div>
        </div>
    </div>

    <!-- Usage History Card -->
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Penggunaan Ruangan</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle datatables w-100">
                    <thead class="table-light text-secondary small">
                        <tr>
                            <th>Kegiatan</th>
                            <th>Penyelenggara (ORMAWA)</th>
                            <th>Tanggal & Waktu</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($reservations as $res) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($res['nama_kegiatan']) ?></td>
                                <td><?= esc($res['nama_ormawa']) ?></td>
                                <td>
                                    <?= date('d M Y', strtotime($res['tanggal'])) ?><br>
                                    <small class="text-muted"><?= substr($res['jam_mulai'], 0, 5) ?> - <?= substr($res['jam_selesai'], 0, 5) ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if ($res['status'] === 'menunggu') : ?>
                                        <span class="badge badge-status bg-warning text-dark">Menunggu</span>
                                    <?php elseif ($res['status'] === 'disetujui') : ?>
                                        <span class="badge badge-status bg-success text-white">Disetujui</span>
                                    <?php else : ?>
                                        <span class="badge badge-status bg-danger text-white">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/reservations/detail/' . $res['id']) ?>" class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="fa-solid fa-circle-info"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
