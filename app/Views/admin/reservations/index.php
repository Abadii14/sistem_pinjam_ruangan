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
        <h4 class="fw-bold mb-1">Kelola Reservasi</h4>
        <p class="text-muted mb-0 small">Lihat, saring, dan kelola permohonan peminjaman ruangan dari seluruh ORMAWA.</p>
    </div>
</div>

<!-- Filters Card -->
<div class="card card-custom bg-white p-4 mb-4">
    <h6 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-filter me-1"></i> Filter Pencarian</h6>
    <form action="<?= base_url('admin/reservations') ?>" method="GET">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tanggal" class="form-label small fw-semibold">Tanggal Kegiatan</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= esc($filter_vals['tanggal'] ?? '') ?>">
            </div>
            
            <div class="col-md-4">
                <label for="room_id" class="form-label small fw-semibold">Pilih Ruangan</label>
                <select name="room_id" id="room_id" class="form-select">
                    <option value="">-- Semua Ruangan --</option>
                    <?php foreach ($rooms as $room) : ?>
                        <option value="<?= $room['id'] ?>" <?= (isset($filter_vals['room_id']) && $filter_vals['room_id'] == $room['id']) ? 'selected' : '' ?>>
                            <?= esc($room['nama_ruangan']) ?> (<?= esc($room['gedung']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status Reservasi</label>
                <select name="status" id="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="menunggu" <?= (isset($filter_vals['status']) && $filter_vals['status'] === 'menunggu') ? 'selected' : '' ?>>Menunggu</option>
                    <option value="disetujui" <?= (isset($filter_vals['status']) && $filter_vals['status'] === 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
                    <option value="ditolak" <?= (isset($filter_vals['status']) && $filter_vals['status'] === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <div class="w-100 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold"><i class="fa-solid fa-search"></i> Cari</button>
                    <a href="<?= base_url('admin/reservations') ?>" class="btn btn-outline-secondary" title="Reset Filter"><i class="fa-solid fa-sync"></i></a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- List Reservations Card -->
<div class="card card-custom bg-white p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatables w-100">
            <thead class="table-light text-secondary small">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kegiatan</th>
                    <th>ORMAWA</th>
                    <th>Ruangan</th>
                    <th>Tanggal & Waktu</th>
                    <th class="text-center">Status</th>
                    <th style="width: 100px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php $i = 1; foreach ($reservations as $res) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <span class="fw-semibold text-dark d-block"><?= esc($res['nama_kegiatan']) ?></span>
                            <small class="text-muted">PJ: <?= esc($res['penanggung_jawab']) ?></small>
                        </td>
                        <td><?= esc($res['nama_ormawa']) ?></td>
                        <td>
                            <?= esc($res['nama_ruangan']) ?>
                            <br><small class="text-muted"><?= esc($res['gedung']) ?></small>
                        </td>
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
                            <a href="<?= base_url('admin/reservations/detail/' . $res['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Tinjau">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            
                            <?php if ($res['status'] === 'disetujui') : ?>
                                <button type="button" class="btn btn-sm btn-danger text-white" style="opacity: 0.4; cursor: not-allowed;" title="Data disetujui tidak dapat dihapus" disabled>
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            <?php else : ?>
                                <form action="<?= base_url('admin/reservations/delete/' . $res['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus reservasi ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
