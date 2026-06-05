<?php
/**
 * @var array $reservation
 * @var array $rooms
 * @var array $organization
 * @var array $reservations
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/organizations') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Detail ORMAWA</h4>
        <p class="text-muted mb-0 small">Profil lengkap dan riwayat reservasi organisasi mahasiswa.</p>
    </div>
</div>

<div class="row g-4">
    <!-- ORMAWA Profile Info -->
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <div class="text-center mb-4 pb-3 border-bottom">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-users fa-3x"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?= esc($organization['nama_ormawa']) ?></h5>
                <span class="badge bg-secondary text-white">Username: <?= esc($organization['username']) ?></span>
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Ketua Organisasi</label>
                <span class="fw-semibold text-dark"><?= esc($organization['ketua']) ?></span>
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Email Resmi</label>
                <span class="fw-semibold text-dark"><?= esc($organization['email']) ?></span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Terdaftar Pada</label>
                <span class="fw-semibold text-dark"><?= date('d F Y H:i', strtotime($organization['created_at'])) ?></span>
            </div>

            <div class="d-grid mt-4">
                <a href="<?= base_url('admin/organizations/edit/' . $organization['id']) ?>" class="btn btn-warning text-dark fw-semibold">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Reservation History -->
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-history me-2"></i>Riwayat Pengajuan Ruangan</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle datatables w-100">
                    <thead class="table-light text-secondary small">
                        <tr>
                            <th>Kegiatan</th>
                            <th>Ruangan</th>
                            <th>Tanggal & Waktu</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($reservations as $res) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($res['nama_kegiatan']) ?></td>
                                <td><?= esc($res['nama_ruangan']) ?> <br><small class="text-muted"><?= esc($res['gedung']) ?></small></td>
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
