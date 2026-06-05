<?php
/**
 * @var array $reservation
 * @var array $rooms
 * @var array $organization
 * @var array $reservations
 * @var array $user
 * @var array $organizations
 */
?>


<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4 align-items-center">
    <div class="col-sm-6">
        <h4 class="fw-bold mb-1">Data ORMAWA</h4>
        <p class="text-muted mb-0 small">Kelola seluruh data organisasi mahasiswa dan akun login mereka.</p>
    </div>
    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
        <a href="<?= base_url('admin/organizations/new') ?>" class="btn btn-primary fw-semibold px-4">
            <i class="fa-solid fa-plus-circle me-1"></i> Tambah ORMAWA
        </a>
    </div>
</div>

<div class="card card-custom bg-white p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatables w-100">
            <thead class="table-light text-secondary small">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama ORMAWA</th>
                    <th>Username</th>
                    <th>Ketua</th>
                    <th>Email</th>
                    <th style="width: 180px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php $i = 1; foreach ($organizations as $org) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td class="fw-semibold text-dark"><?= esc($org['nama_ormawa']) ?></td>
                        <td><span class="badge bg-secondary text-white fw-medium"><?= esc($org['username']) ?></span></td>
                        <td><?= esc($org['ketua']) ?></td>
                        <td><?= esc($org['email']) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/organizations/detail/' . $org['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="<?= base_url('admin/organizations/edit/' . $org['id']) ?>" class="btn btn-sm btn-warning text-dark me-1" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="<?= base_url('admin/organizations/delete/' . $org['id']) ?>" class="btn btn-sm btn-danger text-white" onclick="return confirm('Apakah Anda yakin ingin menghapus ORMAWA ini? Semua data reservasi terkait juga akan terhapus.');" title="Hapus">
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
