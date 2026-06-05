<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <h4 class="fw-bold mb-4">Edit Reservasi</h4>
            
            <form action="<?= base_url('ormawa/reservations/update/' . $reservation['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="<?= esc($reservation['nama_kegiatan']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $reservation['tanggal'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?= substr($reservation['jam_mulai'], 0, 5) ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="<?= substr($reservation['jam_selesai'], 0, 5) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Surat Permohonan (PDF)</label>
                    <input type="file" name="surat_permohonan" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rundown (PDF)</label>
                    <input type="file" name="rundown" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file.</small>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('ormawa/reservations/detail/' . $reservation['id']) ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>