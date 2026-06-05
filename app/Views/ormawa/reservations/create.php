<?php
/**
 * @var array $reservation
 * @var array $rooms
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('ormawa/dashboard') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        <h4 class="fw-bold mb-1">Ajukan Reservasi Ruangan</h4>
        <p class="text-muted mb-0 small">Lengkapi formulir di bawah ini untuk meminjam ruangan kampus.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <form action="<?= base_url('ormawa/reservations/new') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Organisasi Pemohon</label>
                    <input type="text" class="form-control bg-light text-dark fw-semibold" value="<?= esc(session()->get('nama_ormawa')) ?>" disabled readonly>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama_kegiatan" class="form-label small fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control <?= isset($errors['nama_kegiatan']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Seminar Nasional Teknologi" value="<?= old('nama_kegiatan') ?>" required>
                        <div class="invalid-feedback"><?= $errors['nama_kegiatan'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="penanggung_jawab" class="form-label small fw-semibold">Penanggung Jawab (PJ) <span class="text-danger">*</span></label>
                        <input type="text" name="penanggung_jawab" id="penanggung_jawab" class="form-control <?= isset($errors['penanggung_jawab']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Rian Prasetya (08123456789)" value="<?= old('penanggung_jawab') ?>" required>
                        <div class="invalid-feedback"><?= $errors['penanggung_jawab'] ?? '' ?></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="room_id" class="form-label small fw-semibold">Pilih Ruangan Kampus <span class="text-danger">*</span></label>
                        <select name="room_id" id="room_id" class="form-select <?= isset($errors['room_id']) ? 'is-invalid' : '' ?>" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach ($rooms as $room) : ?>
                                <option value="<?= $room['id'] ?>" <?= old('room_id') == $room['id'] ? 'selected' : '' ?>>
                                    <?= esc($room['nama_ruangan']) ?> (<?= esc($room['gedung']) ?>) - Kapasitas: <?= esc($room['kapasitas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= $errors['room_id'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label small fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control <?= isset($errors['tanggal']) ? 'is-invalid' : '' ?>" min="<?= date('Y-m-d') ?>" value="<?= old('tanggal') ?>" required>
                        <div class="invalid-feedback"><?= $errors['tanggal'] ?? '' ?></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" name="jam_mulai" id="jam_mulai" class="form-control <?= isset($errors['jam_mulai']) ? 'is-invalid' : '' ?>" value="<?= old('jam_mulai') ?>" required>
                        <div class="invalid-feedback"><?= $errors['jam_mulai'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" name="jam_selesai" id="jam_selesai" class="form-control <?= isset($errors['jam_selesai']) ? 'is-invalid' : '' ?>" value="<?= old('jam_selesai') ?>" required>
                        <div class="invalid-feedback"><?= $errors['jam_selesai'] ?? '' ?></div>
                    </div>
                </div>

                <h5 class="fw-bold text-primary mb-3 mt-4 border-bottom pb-2"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Unggah Dokumen Pendukung</h5>
                
                <div class="row mb-4">
                    <!-- Surat Permohonan -->
                    <div class="col-md-6">
                        <label for="surat_permohonan" class="form-label small fw-semibold">Surat Permohonan <span class="text-danger">*</span></label>
                        <input type="file" name="surat_permohonan" id="surat_permohonan" class="form-control <?= isset($errors['surat_permohonan']) ? 'is-invalid' : '' ?>" accept=".pdf">
                        <div class="invalid-feedback"><?= $errors['surat_permohonan'] ?? '' ?></div>
                        <div class="form-text small">Ekstensi berkas: .pdf (Maks. 2MB)</div>
                    </div>

                    <!-- Rundown Kegiatan -->
                    <div class="col-md-6">
                        <label for="rundown" class="form-label small fw-semibold">Rundown Kegiatan <span class="text-danger">*</span></label>
                        <input type="file" name="rundown" id="rundown" class="form-control <?= isset($errors['rundown']) ? 'is-invalid' : '' ?>" accept=".pdf">
                        <div class="invalid-feedback"><?= $errors['rundown'] ?? '' ?></div>
                        <div class="form-text small">Ekstensi berkas: .pdf (Maks. 2MB)</div>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary me-2 px-4">Reset</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Ajukan Reservasi</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary">Ketentuan Penting</h5>
            <ol class="small text-muted ps-3 mb-0">
                <li class="mb-2"><strong>Validasi Bentrok Jadwal</strong>: Sistem akan otomatis menolak permohonan jika ada kegiatan lain yang menggunakan ruangan tersebut pada tanggal dan jam yang sama.</li>
                <li class="mb-2"><strong>Waktu Kegiatan</strong>: Harap mengisi jam mulai dan jam selesai dengan benar. Berikan jeda persiapan (loading barang/dekorasi) di jam mulai Anda.</li>
                <li class="mb-2"><strong>Dokumen PDF</strong>: Pastikan dokumen permohonan resmi ber-tandatangan ketua organisasi dan pembina ormawa untuk mempercepat persetujuan admin.</li>
            </ol>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
