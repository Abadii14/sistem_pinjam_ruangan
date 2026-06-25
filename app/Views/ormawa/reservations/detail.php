<?php
/**
 * @var array $reservation
 */
$isFinished = ($reservation['status'] === 'selesai') || ($reservation['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($reservation['tanggal'] . ' ' . $reservation['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('ormawa/reservations') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
        <h4 class="fw-bold mb-1">Detail Reservasi Ruangan</h4>
        <p class="text-muted mb-0 small">Berikut adalah informasi lengkap mengenai pengajuan peminjaman ruangan Anda.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Main Details Card -->
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-calendar-check text-primary me-2"></i>Detail Kegiatan</h5>
                
                <?php if ($reservation['status'] === 'menunggu') : ?>
                    <span class="badge badge-status bg-warning text-dark px-3 py-2"><i class="fa-solid fa-clock me-1"></i> Menunggu Persetujuan</span>
                <?php elseif ($isFinished) : ?>
                    <span class="badge badge-status bg-info text-white px-3 py-2"><i class="fa-solid fa-flag-checkered me-1"></i> Selesai Peminjaman</span>
                <?php elseif ($reservation['status'] === 'disetujui') : ?>
                    <span class="badge badge-status bg-success text-white px-3 py-2"><i class="fa-solid fa-circle-check me-1"></i> Disetujui</span>
                <?php else : ?>
                    <span class="badge badge-status bg-danger text-white px-3 py-2"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small d-block">Nama Kegiatan</label>
                    <span class="fw-semibold text-dark fs-5"><?= esc($reservation['nama_kegiatan']) ?></span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Organisasi Pemohon</label>
                    <span class="fw-semibold text-dark fs-5"><?= esc($reservation['nama_ormawa']) ?></span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Penanggung Jawab (PJ)</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['penanggung_jawab']) ?></span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Email Kontak</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['email']) ?></span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Ruangan Kampus</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-door-open me-1 text-muted"></i> <?= esc($reservation['nama_ruangan']) ?> (<?= esc($reservation['gedung']) ?>)</span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Kapasitas Ruangan</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['kapasitas']) ?> Kursi (Tipe: <?= esc($reservation['tipe_ruangan']) ?>)</span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Tanggal Pelaksanaan</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-calendar me-1 text-muted"></i> <?= date('d F Y', strtotime($reservation['tanggal'])) ?></span>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small d-block">Waktu Kegiatan</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-clock me-1 text-muted"></i> <?= substr($reservation['jam_mulai'], 0, 5) ?> s.d. <?= substr($reservation['jam_selesai'], 0, 5) ?> WITA</span>
                </div>
            </div>

            <h5 class="fw-bold text-dark mb-3 mt-4 border-bottom pb-2"><i class="fa-solid fa-file-pdf text-danger me-2"></i>Dokumen Lampiran</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card p-3 border border-1 d-flex flex-row align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-file-lines fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Surat Permohonan</h6>
                                <small class="text-muted">Format: PDF (Maks. 2MB)</small>
                            </div>
                        </div>
                        <div>
                            <?php if ($reservation['surat_permohonan']) : ?>
                                <a href="<?= base_url('uploads/surat_permohonan/' . $reservation['surat_permohonan']) ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i> Lihat</a>
                            <?php else : ?>
                                <span class="badge bg-secondary text-white small">Tidak Ada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3 border border-1 d-flex flex-row align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-clock fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Rundown Kegiatan</h6>
                                <small class="text-muted">Format: PDF (Maks. 2MB)</small>
                            </div>
                        </div>
                        <div>
                            <?php if ($reservation['rundown']) : ?>
                                <a href="<?= base_url('uploads/rundown/' . $reservation['rundown']) ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa-solid fa-download"></i> Lihat</a>
                            <?php else : ?>
                                <span class="badge bg-secondary text-white small">Tidak Ada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Response Card -->
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary border-bottom pb-2"><i class="fa-solid fa-reply text-info me-2"></i>Umpan Balik Admin</h5>
            
            <?php if ($reservation['status'] === 'menunggu') : ?>
                <div class="text-center py-4">
                    <div class="spinner-border text-warning mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h6>Sedang Ditinjau</h6>
                    <p class="text-muted small mb-0">Permohonan Anda sedang diperiksa oleh administrator kampus.</p>
                </div>
                
                <!-- TOMBOL EDIT DITAMBAHKAN DI SINI -->
                <div class="d-grid gap-2 mt-4">
                    <a href="<?= base_url('ormawa/reservations/edit/' . $reservation['id']) ?>" class="btn btn-warning text-dark fw-semibold shadow-sm">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Pengajuan
                    </a>
                    <form action="<?= base_url('ormawa/reservations/delete/' . $reservation['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus pengajuan ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger text-white fw-semibold shadow-sm w-100">
                            <i class="fa-solid fa-trash me-1"></i> Batalkan & Hapus
                        </button>
                    </form>
                </div>
            <?php else : ?>
                <div class="p-3 bg-light rounded-3">
                    <label class="fw-bold text-muted small d-block mb-1">Catatan dari Admin:</label>
                    <p class="text-dark mb-0 fs-6 italic">
                        <?= esc($reservation['catatan_admin']) ?: 'Tidak ada catatan admin.' ?>
                    </p>
                </div>
                
                <?php if ($reservation['status'] === 'disetujui' && !$isFinished) : ?>
                    <div class="alert alert-success mt-4 mb-3 border-0 small" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> <strong>Selamat!</strong> Ruangan berhasil dipesan.
                    </div>
                    <div class="d-grid mt-2">
                        <form action="<?= base_url('ormawa/reservations/finish/' . $reservation['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda sudah selesai menggunakan ruangan dan ingin menyelesaikan peminjaman ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-info text-white fw-semibold shadow-sm w-100 py-2">
                                <i class="fa-solid fa-flag-checkered me-1"></i> Selesai Meminjam
                            </button>
                        </form>
                    </div>
                <?php elseif ($reservation['status'] === 'selesai' || $isFinished) : ?>
                    <div class="alert alert-info mt-4 mb-0 border-0 small text-white" role="alert" style="background-color: #0dcaf0;">
                        <i class="fa-solid fa-circle-check me-2"></i> Peminjaman ruangan telah selesai dilaksanakan.
                    </div>
                <?php else : ?>
                    <div class="alert alert-danger mt-4 mb-0 border-0 small" role="alert">
                        <i class="fa-solid fa-circle-xmark me-2"></i> <strong>Mohon Maaf!</strong> Pengajuan ditolak.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>