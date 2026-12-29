<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title"><?= esc($title); ?></h2>
                <div class="text-muted mt-1">Kegiatan dipakai sebagai konteks aktif monitoring/anomali.</div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?php if (! empty(session('errors')) && is_array(session('errors'))): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errors') as $err): ?>
                <div><?= esc($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row row-cards">
        <div class="col-md-8">
            <form action="<?= esc($action); ?>" method="post" class="card shadow-sm">
                <?= csrf_field(); ?>
                <div class="card-header">
                    <h3 class="card-title mb-0"><?= esc($title); ?></h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label required" for="kode_kegiatan">Kode Kegiatan</label>
                        <input type="text" id="kode_kegiatan" name="kode_kegiatan" class="form-control <?= session('errors.kode_kegiatan') ? 'is-invalid' : ''; ?>"
                            value="<?= old('kode_kegiatan', $kegiatan['kode_kegiatan'] ?? ''); ?>" maxlength="50" required>
                        <?php if (session('errors.kode_kegiatan')): ?><div class="invalid-feedback"><?= esc(session('errors.kode_kegiatan')); ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required" for="nama_kegiatan">Nama Kegiatan</label>
                        <input type="text" id="nama_kegiatan" name="nama_kegiatan" class="form-control <?= session('errors.nama_kegiatan') ? 'is-invalid' : ''; ?>"
                            value="<?= old('nama_kegiatan', $kegiatan['nama_kegiatan'] ?? ''); ?>" maxlength="255" required>
                        <?php if (session('errors.nama_kegiatan')): ?><div class="invalid-feedback"><?= esc(session('errors.nama_kegiatan')); ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="detil_kegiatan">Detil Kegiatan</label>
                        <textarea id="detil_kegiatan" name="detil_kegiatan" rows="3" class="form-control <?= session('errors.detil_kegiatan') ? 'is-invalid' : ''; ?>"><?= old('detil_kegiatan', $kegiatan['detil_kegiatan'] ?? ''); ?></textarea>
                        <?php if (session('errors.detil_kegiatan')): ?><div class="invalid-feedback"><?= esc(session('errors.detil_kegiatan')); ?></div><?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required" for="is_rt">Kegiatan RT/ART?</label>
                            <?php $isRt = (string) old('is_rt', isset($kegiatan['is_rt']) ? (string) $kegiatan['is_rt'] : '0'); ?>
                            <select id="is_rt" name="is_rt" class="form-select <?= session('errors.is_rt') ? 'is-invalid' : ''; ?>" required>
                                <option value="0" <?= $isRt === '0' ? 'selected' : ''; ?>>Tidak</option>
                                <option value="1" <?= $isRt === '1' ? 'selected' : ''; ?>>Ya</option>
                            </select>
                            <?php if (session('errors.is_rt')): ?><div class="invalid-feedback"><?= esc(session('errors.is_rt')); ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required" for="level_wilayah">Level Wilayah</label>
                            <?php
                            $levelWilayah = (string) old('level_wilayah', isset($kegiatan['level_wilayah']) ? (string) $kegiatan['level_wilayah'] : '');
                            $opsiLevel = [
                                '4'  => 'Kabupaten/Kota (4)',
                                '7'  => 'Kecamatan (7)',
                                '10' => 'Desa (10)',
                                '14' => 'SLS (14)',
                                '16' => 'Sub SLS (16)',
                            ];
                            ?>
                            <select id="level_wilayah" name="level_wilayah" class="form-select <?= session('errors.level_wilayah') ? 'is-invalid' : ''; ?>" required>
                                <option value="">-- Pilih Level Wilayah --</option>
                                <?php foreach ($opsiLevel as $val => $label): ?>
                                    <option value="<?= esc($val); ?>" <?= $levelWilayah === $val ? 'selected' : ''; ?>><?= esc($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Panjang kode wilayah untuk level utama kegiatan.</small>
                            <?php if (session('errors.level_wilayah')): ?><div class="invalid-feedback"><?= esc(session('errors.level_wilayah')); ?></div><?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="<?= base_url('/manajemen-kegiatan'); ?>" class="btn btn-link">Batal</a>
                        <button type="submit" class="btn btn-primary ms-auto">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <div class="card bg-azure-lt">
                <div class="card-body">
                    <h3 class="card-title text-azure">Catatan</h3>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Hanya superadmin atau admin provinsi (wilayah kerja 1300) yang dapat mengelola kegiatan.</li>
                        <li>Perubahan nama/level berlaku pada session user setelah kegiatan dipilih ulang.</li>
                        <li>Penghapusan kegiatan tidak disediakan untuk mencegah data assigment/anomali/wilayah tugas jadi yatim.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
