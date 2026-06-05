<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/rooms') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Tambah Ruangan</h4>
        <p class="text-muted mb-0 small">Masukkan data ruangan baru yang dapat digunakan oleh ORMAWA.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <form action="<?= base_url('admin/rooms/new') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama_ruangan" class="form-label small fw-semibold">Nama Ruangan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control <?= isset($errors['nama_ruangan']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Lab Komputer 1 / A101" value="<?= old('nama_ruangan') ?>" required>
                    <div class="invalid-feedback"><?= $errors['nama_ruangan'] ?? '' ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="gedung" class="form-label small fw-semibold">Nama Gedung <span class="text-danger">*</span></label>
                        <input type="text" name="gedung" id="gedung" class="form-control <?= isset($errors['gedung']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Gedung Cheng Ho / Gedung Putih" value="<?= old('gedung') ?>" required>
                        <div class="invalid-feedback"><?= $errors['gedung'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="tipe_ruangan" class="form-label small fw-semibold">Tipe Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="tipe_ruangan" id="tipe_ruangan" class="form-control <?= isset($errors['tipe_ruangan']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Laboratorium / Ruang Kelas / Aula" value="<?= old('tipe_ruangan') ?>" required>
                        <div class="invalid-feedback"><?= $errors['tipe_ruangan'] ?? '' ?></div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="kapasitas" class="form-label small fw-semibold">Kapasitas (Kursi) <span class="text-danger">*</span></label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control <?= isset($errors['kapasitas']) ? 'is-invalid' : '' ?>" placeholder="Contoh: 40" value="<?= old('kapasitas') ?>" min="1" required>
                        <div class="invalid-feedback"><?= $errors['kapasitas'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="status" class="form-label small fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" required>
                            <option value="tersedia" <?= old('status') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                            <option value="tidak tersedia" <?= old('status') === 'tidak tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                        </select>
                        <div class="invalid-feedback"><?= $errors['status'] ?? '' ?></div>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary me-2 px-4">Reset</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Ruangan</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary">Panduan Pengisian</h5>
            <ul class="small text-muted ps-3">
                <li class="mb-2"><strong>Nama Ruangan</strong> harus ditulis dengan jelas agar mudah dikenali oleh ORMAWA.</li>
                <li class="mb-2"><strong>Tipe Ruangan</strong> membantu organisasi menyesuaikan ruangan dengan jenis kegiatan (misal: Rapat, Seminar, Praktikum).</li>
                <li class="mb-2"><strong>Status "Tidak Tersedia"</strong> dapat dipilih jika ruangan sedang dalam masa perbaikan/renovasi, sehingga ruangan tersebut tidak dapat dipilih di form reservasi.</li>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
