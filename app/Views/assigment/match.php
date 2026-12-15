<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title"><?= esc($title); ?></h2>
                <div class="text-muted mt-1">Pilih KRT Match (sistem/anomali) yang benar. Nama/KRT target yang dipakai; baris Unmatch (ketikan manual) akan digabungkan lalu dihapus.</div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')); ?>
        </div>
    <?php endif; ?>

    <div class="row row-cards">
        <div class="col-md-8">
            <form action="<?= base_url('/assigment/match/' . $row['id']); ?>" method="post" class="card shadow-sm" style="border-radius: 12px;"
                onsubmit="return confirm('Gabungkan KRT ini ke target yang dipilih? Baris Unmatch akan dihapus.');">
                <?= csrf_field(); ?>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Wilayah</label>
                        <input type="text" class="form-control" value="[<?= esc($row['id_wilayah']); ?>] <?= esc($row['nm_sls'] ?? '-'); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">KRT Unmatch (sumber)</label>
                        <input type="text" class="form-control" value="<?= esc($row['nm_krt'] ?? '-'); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">KRT Match (target)</label>
                        <select name="target_id" class="form-select" required <?= empty($targets) ? 'disabled' : ''; ?>>
                            <option value="">-- Pilih KRT Match --</option>
                            <?php foreach ($targets as $target): ?>
                                <option value="<?= (int) $target['id']; ?>">
                                    [<?= esc($target['kd_assigment']); ?>] <?= esc($target['nm_krt'] ?? '-'); ?>
                                    <?= ! empty($target['kd_krt']) ? ' - kd_krt ' . esc($target['kd_krt']) : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($targets)): ?>
                            <small class="text-danger">Belum ada KRT Match di wilayah ini. Impor/selesaikan pencocokan otomatis dulu.</small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-footer text-end bg-light">
                    <div class="d-flex">
                        <a href="<?= base_url('/assigment'); ?>" class="btn btn-link">Batal</a>
                        <button type="submit" class="btn btn-success ms-auto" <?= empty($targets) ? 'disabled' : ''; ?>>
                            <i class="fas fa-link me-1"></i> Gabungkan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning-lt">
                <div class="card-body">
                    <h3 class="card-title text-warning">Dampak Penggabungan</h3>
                    <ul class="list-unstyled space-y-1">
                        <li><strong><?= (int) $relasi['catatan']; ?></strong> catatan perbaikan dipindahkan</li>
                        <li><strong><?= (int) $relasi['anomali']; ?></strong> anomali aktif dipindahkan</li>
                        <li>Baris Unmatch <strong>dihapus</strong> setelah relasi pindah</li>
                    </ul>
                    <hr class="my-2">
                    <p class="small text-muted mb-0">
                        Identitas KRT setelah ini mengikuti kd_assigment target. Nama KRT sumber tidak dipertahankan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
