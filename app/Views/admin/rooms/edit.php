<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/rooms') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Edit Ruangan</h4>
        <p class="text-muted mb-0 small">Perbarui data detail ruangan.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <form action="<?= base_url('admin/rooms/edit/' . $room['id']) ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama_ruangan" class="form-label small fw-semibold">Nama Ruangan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control <?= isset($errors['nama_ruangan']) ? 'is-invalid' : '' ?>" value="<?= old('nama_ruangan', $room['nama_ruangan']) ?>" required>
                    <div class="invalid-feedback"><?= $errors['nama_ruangan'] ?? '' ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="gedung" class="form-label small fw-semibold">Nama Gedung <span class="text-danger">*</span></label>
                        <input type="text" name="gedung" id="gedung" class="form-control <?= isset($errors['gedung']) ? 'is-invalid' : '' ?>" value="<?= old('gedung', $room['gedung']) ?>" required>
                        <div class="invalid-feedback"><?= $errors['gedung'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="tipe_ruangan" class="form-label small fw-semibold">Tipe Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="tipe_ruangan" id="tipe_ruangan" class="form-control <?= isset($errors['tipe_ruangan']) ? 'is-invalid' : '' ?>" value="<?= old('tipe_ruangan', $room['tipe_ruangan']) ?>" required>
                        <div class="invalid-feedback"><?= $errors['tipe_ruangan'] ?? '' ?></div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="kapasitas" class="form-label small fw-semibold">Kapasitas (Kursi) <span class="text-danger">*</span></label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control <?= isset($errors['kapasitas']) ? 'is-invalid' : '' ?>" value="<?= old('kapasitas', $room['kapasitas']) ?>" min="1" required>
                        <div class="invalid-feedback"><?= $errors['kapasitas'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="status" class="form-label small fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" required>
                            <option value="tersedia" <?= old('status', $room['status']) === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                            <option value="tidak tersedia" <?= old('status', $room['status']) === 'tidak tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                        </select>
                        <div class="invalid-feedback"><?= $errors['status'] ?? '' ?></div>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary">Catatan Perubahan</h5>
            <p class="small text-muted mb-0">
                Perubahan pada data kapasitas atau status ketersediaan tidak akan memengaruhi reservasi yang telah disetujui sebelumnya, namun akan memengaruhi reservasi baru yang akan diajukan ke depannya.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
