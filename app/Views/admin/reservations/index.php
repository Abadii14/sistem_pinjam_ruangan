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

<div class="card card-custom bg-white p-4 mb-4" style="border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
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
                    <button type="submit" class="btn btn-primary w-100 fw-semibold" style="border-radius: 8px;"><i class="fa-solid fa-search"></i> Cari</button>
                    <a href="<?= base_url('admin/reservations') ?>" class="btn btn-outline-secondary" title="Reset Filter" style="border-radius: 8px;"><i class="fa-solid fa-sync"></i></a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card card-custom bg-white p-4" style="border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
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
                            <?php 
                            $isFinished = ($res['status'] === 'selesai') || ($res['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($res['tanggal'] . ' ' . $res['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));
                            if ($isFinished) : ?>
                                <span class="badge bg-info text-white px-3 py-2" style="border-radius: 20px; font-weight: 500;">Selesai</span>
                            <?php elseif ($res['status'] === 'menunggu') : ?>
                                <span class="badge bg-warning text-dark px-3 py-2" style="border-radius: 20px; font-weight: 500;">Menunggu</span>
                            <?php elseif ($res['status'] === 'disetujui') : ?>
                                <span class="badge bg-success text-white px-3 py-2" style="border-radius: 20px; font-weight: 500;">Disetujui</span>
                            <?php else : ?>
                                <span class="badge bg-danger text-white px-3 py-2" style="border-radius: 20px; font-weight: 500;">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/reservations/detail/' . $res['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Tinjau" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; line-height: 32px;">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            
                            <?php if ($res['status'] === 'disetujui' && !$isFinished) : ?>
                                <form action="<?= base_url('admin/reservations/reject/' . $res['id']) ?>" method="POST" class="d-inline form-tolak-disetujui">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="catatan_admin" class="catatan-tolak-val">
                                    <button type="submit" class="btn btn-sm btn-danger text-white" title="Batalkan & Tolak Peminjaman" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; line-height: 32px;">
                                        <i class="fa-solid fa-ban"></i>
                                    </button>
                                </form>
                            <?php else : ?>
                                <form action="<?= base_url('admin/reservations/delete/' . $res['id']) ?>" method="POST" class="d-inline form-hapus">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; line-height: 32px;">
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

<!-- JavaScript Modifikasi UI SweetAlert2 (Cara Terjamin Pasti Berubah) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.form-hapus').on('submit', function(e) {
            e.preventDefault();
            
            const form = this;

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data reservasi ini akan dihapus secara permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-trash-can me-1"></i> Ya, Hapus Data',
                cancelButtonText: 'Batalkan',
                reverseButtons: true,
                
                // LANGKAH UTAMA: Matikan styling bawaan SweetAlert2 agar mau membaca Class Bootstrap kita
                buttonsStyling: false, 
                
                // Terapkan class Bootstrap secara eksplisit ke tombolnya
                customClass: {
                    popup: 'border-radius-16 p-4 shadow-lg text-center',
                    confirmButton: 'btn btn-danger btn-lg px-4 mx-2 fw-semibold fallback-btn',
                    cancelButton: 'btn btn-secondary btn-lg px-4 mx-2 fw-semibold fallback-btn',
                    title: 'fw-bold text-dark pt-3 fs-4',
                    htmlContainer: 'text-muted small pb-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        $('.form-tolak-disetujui').on('submit', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Batalkan & Tolak Peminjaman',
                text: 'Masukkan alasan pembatalan peminjaman ruangan (wajib):',
                input: 'textarea',
                inputPlaceholder: 'Tulis alasan pembatalan di sini...',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Kembali',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'border-radius-16 p-4 shadow-lg text-center',
                    confirmButton: 'btn btn-danger btn-lg px-4 mx-2 fw-semibold fallback-btn',
                    cancelButton: 'btn btn-secondary btn-lg px-4 mx-2 fw-semibold fallback-btn',
                    title: 'fw-bold text-dark pt-3 fs-4',
                    input: 'form-control border-1 mt-2 mx-auto w-100'
                },
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'Alasan pembatalan wajib diisi!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $(form).find('.catatan-tolak-val').val(result.value);
                    form.submit();
                }
            });
        });
    });
</script>

<style>
    /* CSS Tambahan Khusus untuk Memaksa Perubahan Radius & Layout Tombol */
    .border-radius-16 {
        border-radius: 16px !important;
    }
    .fallback-btn {
        min-width: 130px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
    }
</style>

<?= $this->endSection() ?>