<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title"><?= esc($title); ?></h2>
                <div class="text-muted mt-1">Mengubah nama KRT tidak mengubah kd_assigment maupun relasi catatan/anomali.</div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('duplikat')): ?>
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation me-2"></i><?= esc(session()->getFlashdata('duplikat')); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($row['kd_assigment'] !== null): ?>
        <div class="alert alert-warning">
            <i class="fas fa-circle-info me-2"></i>
            Baris ini sudah <strong>Match</strong> dengan kd_assigment <strong><?= esc($row['kd_assigment']); ?></strong>.
            Nama resmi dari data impor bisa berbeda; perubahan nama hanya mengganti label tampilan.
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-circle-info me-2"></i>
            Baris ini masih <strong>Unmatch</strong>. Setelah nama benar, gunakan tombol <strong>Cocokkan</strong> di daftar untuk menggabungkannya ke KRT Match.
        </div>
    <?php endif; ?>

    <div class="row row-cards">
        <div class="col-md-8">
            <form action="<?= base_url('/assigment/update/' . $row['id']); ?>" method="post" class="card shadow-sm">
                <?= csrf_field(); ?>
                <div class="card-header">
                    <h3 class="card-title mb-0">Edit Nama KRT</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Wilayah</label>
                        <input type="text" class="form-control" value="[<?= esc($row['id_wilayah']); ?>] <?= esc($row['nm_sls'] ?? '-'); ?>" disabled>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kd KRT</label>
                            <input type="text" class="form-control" value="<?= esc($row['kd_krt'] ?? '-'); ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kd Assigment</label>
                            <input type="text" class="form-control" value="<?= esc($row['kd_assigment'] ?? '-'); ?>" disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Nama KRT</label>
                        <input type="text" name="nm_krt" class="form-control <?= session('errors.nm_krt') ? 'is-invalid' : ''; ?>"
                            value="<?= old('nm_krt', $row['nm_krt']); ?>" maxlength="255" required>
                        <div class="invalid-feedback"><?= session('errors.nm_krt'); ?></div>
                    </div>

                    <?php if (session()->getFlashdata('duplikat')): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="confirm_duplikat" value="1" id="confirmDuplikat"
                                <?= old('confirm_duplikat') ? 'checked' : ''; ?> required>
                            <label class="form-check-label" for="confirmDuplikat">
                                Saya mengerti nama ini sama dengan KRT lain di wilayah yang sama dan tetap ingin menyimpan.
                            </label>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="<?= base_url('/assigment'); ?>" class="btn btn-link">Batal</a>
                        <button type="submit" class="btn btn-primary ms-auto">
                            <i class="fas fa-save me-1"></i> Simpan Nama
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card bg-primary-lt">
                <div class="card-body">
                    <h3 class="card-title text-primary">Relasi Saat Ini</h3>
                    <ul class="list-unstyled space-y-1 mb-0">
                        <li><strong><?= (int) $relasi['catatan']; ?></strong> catatan perbaikan</li>
                        <li><strong><?= (int) $relasi['anomali']; ?></strong> anomali aktif</li>
                    </ul>
                    <hr class="my-2">
                    <p class="small text-muted mb-0">
                        Nama dobel diperbolehkan, tetapi membuat pencocokan otomatis berdasarkan nama menjadi ambigu.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
