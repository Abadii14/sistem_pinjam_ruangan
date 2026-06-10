<?php
/**
 * @var array $rooms
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4 align-items-center">
    <div class="col-sm-6">
        <h4 class="fw-bold mb-1">Data Ruangan</h4>
        <p class="text-muted mb-0 small">Kelola seluruh ruangan kampus yang tersedia untuk reservasi ORMAWA.</p>
    </div>
    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
        <a href="<?= base_url('admin/rooms/new') ?>" class="btn btn-primary fw-semibold px-4">
            <i class="fa-solid fa-plus-circle me-1"></i> Tambah Ruangan
        </a>
    </div>
</div>

<div class="card card-custom bg-white p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatables w-100">
            <thead class="table-light text-secondary small">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Ruangan</th>
                    <th>Gedung</th>
                    <th>Tipe Ruangan</th>
                    <th>Kapasitas</th>
                    <th class="text-center">Status</th>
                    <th style="width: 180px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php $i = 1; foreach ($rooms as $room) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td class="fw-semibold text-dark"><?= esc($room['nama_ruangan']) ?></td>
                        <td><?= esc($room['gedung']) ?></td>
                        <td><?= esc($room['tipe_ruangan']) ?></td>
                        <td><?= esc($room['kapasitas']) ?> Kursi</td>
                        <td class="text-center">
                            <?php if ($room['status'] === 'tersedia') : ?>
                                <span class="badge bg-success text-white">Tersedia</span>
                            <?php elseif ($room['status'] === 'sedang digunakan') : ?>
                                <span class="badge bg-warning text-dark">Sedang Digunakan</span>
                            <?php else : ?>
                                <span class="badge bg-danger text-white">Tidak Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/rooms/detail/' . $room['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="<?= base_url('admin/rooms/edit/' . $room['id']) ?>" class="btn btn-sm btn-warning text-dark me-1" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="<?= base_url('admin/rooms/delete/' . $room['id']) ?>" class="btn btn-sm btn-danger text-white btn-hapus" title="Hapus">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>