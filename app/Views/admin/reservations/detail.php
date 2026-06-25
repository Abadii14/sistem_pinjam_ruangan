<?php
/**
 * @var array $reservation
 * @var array $rooms
 */
$isFinished = ($reservation['status'] === 'selesai') || ($reservation['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($reservation['tanggal'] . ' ' . $reservation['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/reservations') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Detail Pengajuan Reservasi</h4>
        <p class="text-muted mb-0 small">Tinjau berkas permohonan, jadwal kegiatan, dan ambil tindakan persetujuan.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Detail Peminjaman -->
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-circle-info text-primary me-2"></i>Informasi Kegiatan</h5>
                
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
                    <label class="text-muted small d-block">Penyelenggara (ORMAWA)</label>
                    <span class="fw-semibold text-dark fs-5"><?= esc($reservation['nama_ormawa']) ?></span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Penanggung Jawab (PJ)</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['penanggung_jawab']) ?></span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Kontak Email ORMAWA</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['email']) ?></span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Ruangan Kampus</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-door-open me-1 text-muted"></i> <?= esc($reservation['nama_ruangan']) ?> (<?= esc($reservation['gedung']) ?>)</span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Kapasitas Ruangan</label>
                    <span class="fw-semibold text-dark"><?= esc($reservation['kapasitas']) ?> Kursi</span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Tanggal Pelaksanaan</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-calendar me-1 text-muted"></i> <?= date('d F Y', strtotime($reservation['tanggal'])) ?></span>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small d-block">Jam Pelaksanaan</label>
                    <span class="fw-semibold text-dark"><i class="fa-solid fa-clock me-1 text-muted"></i> <?= substr($reservation['jam_mulai'], 0, 5) ?> s.d. <?= substr($res = $reservation['jam_selesai'], 0, 5) ?> WITA</span>
                </div>
            </div>
            
            <h5 class="fw-bold text-dark mb-3 mt-4 border-bottom pb-2"><i class="fa-solid fa-file-pdf text-danger me-2"></i>Dokumen Lampiran</h5>
            <div class="row g-3">
                <!-- Surat Permohonan -->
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
                                <a href="<?= base_url('uploads/surat_permohonan/' . $reservation['surat_permohonan']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-download"></i> Lihat
                                </a>
                            <?php else : ?>
                                <span class="badge bg-secondary text-white small">Tidak Ada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Rundown Kegiatan -->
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
                                <a href="<?= base_url('uploads/rundown/' . $reservation['rundown']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-download"></i> Lihat
                                </a>
                            <?php else : ?>
                                <span class="badge bg-secondary text-white small">Tidak Ada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($reservation['status'] !== 'menunggu') : ?>
                <!-- Catatan Admin Terdahulu -->
                <div class="mt-4 p-3 bg-light rounded-3">
                    <label class="fw-bold text-secondary small d-block">Catatan Admin</label>
                    <span class="text-dark italic"><?= esc($reservation['catatan_admin']) ?: 'Tidak ada catatan admin.' ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Panel Persetujuan -->
    <div class="col-lg-4">
        <?php if ($reservation['status'] === 'menunggu') : ?>
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="fw-bold mb-3 text-dark border-bottom pb-2"><i class="fa-solid fa-gavel text-warning me-2"></i>Tindakan Persetujuan</h5>
                
                <div class="mb-3">
                    <label for="catatan_input" class="form-label small fw-semibold">Catatan Admin / Alasan Penolakan</label>
                    <textarea id="catatan_input" rows="4" class="form-control" placeholder="Masukkan alasan jika ditolak, atau pesan untuk ormawa jika disetujui..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <!-- Approve Form -->
                    <form action="<?= base_url('admin/reservations/approve/' . $reservation['id']) ?>" method="POST" id="approveForm" class="w-100">
                        <?= csrf_field() ?>
                        <input type="hidden" name="catatan_admin" id="approve_catatan">
                        <button type="button" class="btn btn-success w-100 py-2 fw-semibold" onclick="submitAction('approve')">
                            <i class="fa-solid fa-circle-check me-1"></i> Setujui Pengajuan
                        </button>
                    </form>

                    <!-- Reject Form -->
                    <form action="<?= base_url('admin/reservations/reject/' . $reservation['id']) ?>" method="POST" id="rejectForm" class="w-100">
                        <?= csrf_field() ?>
                        <input type="hidden" name="catatan_admin" id="reject_catatan">
                        <button type="button" class="btn btn-danger w-100 py-2 fw-semibold" onclick="submitAction('reject')">
                            <i class="fa-solid fa-circle-xmark me-1"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        <?php elseif ($reservation['status'] === 'disetujui' && !$isFinished) : ?>
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="fw-bold mb-3 text-danger border-bottom pb-2"><i class="fa-solid fa-circle-xmark me-2"></i>Batalkan & Tolak</h5>
                <p class="text-muted small">Anda dapat membatalkan peminjaman ruangan yang sudah disetujui ini. Alasan pembatalan <strong>wajib</strong> diisi.</p>
                
                <div class="mb-3">
                    <label for="catatan_input_cancel" class="form-label small fw-semibold">Alasan Pembatalan</label>
                    <textarea id="catatan_input_cancel" rows="4" class="form-control" placeholder="Masukkan alasan pembatalan peminjaman ruangan yang valid..."></textarea>
                </div>

                <form action="<?= base_url('admin/reservations/reject/' . $reservation['id']) ?>" method="POST" id="cancelForm" class="w-100">
                    <?= csrf_field() ?>
                    <input type="hidden" name="catatan_admin" id="cancel_catatan">
                    <button type="button" class="btn btn-danger w-100 py-2 fw-semibold" onclick="submitCancelAction()">
                        <i class="fa-solid fa-ban me-1"></i> Batalkan & Tolak Peminjaman
                    </button>
                </form>
            </div>
        <?php else : ?>
            <div class="card card-custom bg-white p-4 h-100 text-center d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="fa-solid fa-lock fa-2x text-muted"></i>
                </div>
                <h6 class="fw-bold mb-1">Pengajuan Dikunci</h6>
                <p class="text-muted small">
                    <?php if ($isFinished) : ?>
                        Peminjaman ruangan ini telah selesai dilaksanakan.
                    <?php else : ?>
                        Tindakan penolakan telah diambil dan status tidak dapat diubah kembali.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function submitAction(action) {
    var note = document.getElementById('catatan_input').value;
    if (action === 'approve') {
        if (confirm('Apakah Anda yakin ingin MENYETUJUI permohonan reservasi ini?')) {
            document.getElementById('approve_catatan').value = note;
            document.getElementById('approveForm').submit();
        }
    } else if (action === 'reject') {
        if (!note.trim()) {
            alert('Catatan admin (alasan penolakan) harus diisi jika menolak pengajuan.');
            return;
        }
        if (confirm('Apakah Anda yakin ingin MENOLAK permohonan reservasi ini?')) {
            document.getElementById('reject_catatan').value = note;
            document.getElementById('rejectForm').submit();
        }
    }
}

function submitCancelAction() {
    var note = document.getElementById('catatan_input_cancel').value;
    if (!note.trim()) {
        alert('Alasan pembatalan/penolakan wajib diisi.');
        return;
    }
    if (confirm('Apakah Anda yakin ingin MEMBATALKAN & MENOLAK permohonan reservasi yang sudah disetujui ini?')) {
        document.getElementById('cancel_catatan').value = note;
        document.getElementById('cancelForm').submit();
    }
}
</script>
<?= $this->endSection() ?>
