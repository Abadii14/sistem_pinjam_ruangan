<?php
/**
 * @var array $reservation
 * @var array $rooms
 * @var array $organization
 * @var array $reservations
 * @var array $user
 */
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/organizations') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Edit ORMAWA</h4>
        <p class="text-muted mb-0 small">Perbarui data profil dan informasi akun login ORMAWA.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <form action="<?= base_url('admin/organizations/edit/' . $organization['id']) ?>" method="POST">
                <?= csrf_field() ?>
                
                <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary">Kredensial Akun</h5>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username', $user['username']) ?>" required>
                        <div class="invalid-feedback"><?= $errors['username'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="password" class="form-label small fw-semibold">Password Baru (Opsional)</label>
                        <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Kosongkan jika tidak diganti">
                        <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
                        <div class="form-text small text-muted">Isi kolom ini jika ingin mengubah password akun ORMAWA.</div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 mt-4 border-bottom pb-2 text-primary">Profil Organisasi</h5>
                
                <div class="mb-3">
                    <label for="nama_ormawa" class="form-label small fw-semibold">Nama ORMAWA <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ormawa" id="nama_ormawa" class="form-control <?= isset($errors['nama_ormawa']) ? 'is-invalid' : '' ?>" value="<?= old('nama_ormawa', $organization['nama_ormawa']) ?>" required>
                    <div class="invalid-feedback"><?= $errors['nama_ormawa'] ?? '' ?></div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="ketua" class="form-label small fw-semibold">Nama Ketua <span class="text-danger">*</span></label>
                        <input type="text" name="ketua" id="ketua" class="form-control <?= isset($errors['ketua']) ? 'is-invalid' : '' ?>" value="<?= old('ketua', $organization['ketua']) ?>" required>
                        <div class="invalid-feedback"><?= $errors['ketua'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-semibold">Email Resmi <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email', $organization['email']) ?>" required>
                        <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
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
            <h5 class="fw-bold mb-3 text-secondary">Catatan</h5>
            <p class="small text-muted mb-0">
                Mengubah username atau password akan berdampak pada hak login ORMAWA yang bersangkutan. Beritahukan informasi kredensial yang baru ke ketua atau pengurus organisasi setelah disimpan.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
