<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('admin/organizations') ?>" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mb-1">Tambah ORMAWA</h4>
        <p class="text-muted mb-0 small">Masukkan kredensial akun dan data profil organisasi mahasiswa baru.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <form action="<?= base_url('admin/organizations/new') ?>" method="POST">
                <?= csrf_field() ?>
                
                <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary">Kredensial Akun</h5>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" placeholder="Contoh: bem_um" value="<?= old('username') ?>" required>
                        <div class="invalid-feedback"><?= $errors['username'] ?? '' ?></div>
                        <div class="form-text small">Hanya huruf, angka, garis bawah, dan strip.</div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Minimal 6 karakter" required>
                        <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 mt-4 border-bottom pb-2 text-primary">Profil Organisasi</h5>
                
                <div class="mb-3">
                    <label for="nama_ormawa" class="form-label small fw-semibold">Nama ORMAWA <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ormawa" id="nama_ormawa" class="form-control <?= isset($errors['nama_ormawa']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Badan Eksekutif Mahasiswa" value="<?= old('nama_ormawa') ?>" required>
                    <div class="invalid-feedback"><?= $errors['nama_ormawa'] ?? '' ?></div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="ketua" class="form-label small fw-semibold">Nama Ketua <span class="text-danger">*</span></label>
                        <input type="text" name="ketua" id="ketua" class="form-control <?= isset($errors['ketua']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Ahmad Prasetyo" value="<?= old('ketua') ?>" required>
                        <div class="invalid-feedback"><?= $errors['ketua'] ?? '' ?></div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-semibold">Email Resmi <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" placeholder="Contoh: bem@universitasmulia.ac.id" value="<?= old('email') ?>" required>
                        <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary me-2 px-4">Reset</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary">Ketentuan Data</h5>
            <ol class="small text-muted ps-3">
                <li class="mb-2"><strong>Username</strong> harus unik dan tidak boleh sama dengan ormawa lain yang telah terdaftar.</li>
                <li class="mb-2"><strong>Password</strong> disarankan menggunakan kombinasi huruf dan angka minimal 6 karakter.</li>
                <li class="mb-2"><strong>Email Resmi</strong> digunakan untuk mengirim notifikasi permohonan reservasi atau kontak admin.</li>
                <li class="mb-2">Setelah disimpan, akun dapat langsung digunakan login oleh organisasi yang bersangkutan.</li>
            </ol>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
