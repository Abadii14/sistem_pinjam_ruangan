<?php
/**
 * @var array $reservation
 * @var array $rooms
 * @var array $reservations
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4 align-items-center">
    <div class="col-sm-6">
        <h4 class="fw-bold mb-1">Riwayat Pengajuan Reservasi</h4>
        <p class="text-muted mb-0 small">Berikut adalah riwayat permohonan reservasi ruangan yang pernah diajukan.</p>
    </div>
    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
        <a href="<?= base_url('ormawa/reservations/new') ?>" class="btn btn-primary fw-semibold px-4">
            <i class="fa-solid fa-calendar-plus me-1"></i> Ajukan Baru
        </a>
    </div>
</div>

<div class="card card-custom bg-white p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatables w-100">
            <thead class="table-light text-secondary small">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kegiatan</th>
                    <th>Ruangan</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th>Waktu (WITA)</th>
                    <th class="text-center">Status</th>
                    <th style="width: 100px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php $i = 1; foreach ($reservations as $res) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td class="fw-semibold text-dark"><?= esc($res['nama_kegiatan']) ?></td>
                        <td><?= esc($res['nama_ruangan']) ?> <br><small class="text-muted"><?= esc($res['gedung']) ?></small></td>
                        <td><?= date('d F Y', strtotime($res['tanggal'])) ?></td>
                        <td><?= substr($res['jam_mulai'], 0, 5) ?> - <?= substr($res['jam_selesai'], 0, 5) ?></td>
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
                            <a href="<?= base_url('ormawa/reservations/detail/' . $res['id']) ?>" class="btn btn-sm btn-info text-white" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
