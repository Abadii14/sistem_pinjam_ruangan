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
    <div class="col-12">
        <h4 class="fw-bold mb-1">Riwayat Reservasi</h4>
        <p class="text-muted mb-0 small">Daftar permohonan peminjaman ruangan yang telah Anda ajukan.</p>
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
                    <th>Tanggal</th>
                    <th class="text-center">Status</th>
                    <th style="width: 80px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php $i = 1; foreach ($reservations as $res) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <span class="fw-semibold text-dark d-block"><?= esc($res['nama_kegiatan']) ?></span>
                        </td>
                        <td><?= esc($res['nama_ruangan']) ?></td>
                        <td><?= date('d M Y', strtotime($res['tanggal'])) ?></td>
                        <td class="text-center">
                            <?php 
                            $isFinished = ($res['status'] === 'selesai') || ($res['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($res['tanggal'] . ' ' . $res['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));
                            if ($isFinished) : ?>
                                <span class="badge bg-info text-white">Selesai</span>
                            <?php elseif ($res['status'] === 'menunggu') : ?>
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            <?php elseif ($res['status'] === 'disetujui') : ?>
                                <span class="badge bg-success text-white">Disetujui</span>
                            <?php else : ?>
                                <span class="badge bg-danger text-white">Ditolak</span>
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