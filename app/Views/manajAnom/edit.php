<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <h2 class="page-title">Edit Anomali</h2>
    </div>
    <?php
    $errors['kode_anomali'] = '';
    $errors = session()->getFlashdata('kode_anomali');
    ?>
    <?php if (session()->getFlashdata('message_errors')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('message_errors'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="card shadow-sm">
        <div class="card-header"><h3 class="card-title mb-0">Form Edit Anomali</h3></div>
        <div class="card-body">
                <form action="<?= base_url('/manajemen-anomali/updateKategori'); ?>" method="post">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <!-- Simpan URL asal (filter + pagination) -->
                    <input type="hidden" name="back_url" value="<?= esc($backUrl); ?>">

                    <div class="mb-3">
                        <label for="kdAnom" class="form-label">Kode Anomali</label>
                        <input type="text" name="kode_anomali" class="form-control <?= (session()->getFlashdata('kode_anomali')) ? 'is-invalid' : ''; ?>"
                            id="kdAnom" aria-describedby="kdAnomHelp"
                            value="<?= (old('kode_anomali')) ? old('kode_anomali') : $data['kode_anomali']; ?>"
                            <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>>
                        <div class="invalid-feedback">
                            <?= session()->getFlashdata('kode_anomali'); ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <select class="form-control"
                            name="flag"
                            aria-label="Default select example"
                            <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>>
                            <option value="1" <?= ($data['flag'] == '1') ? 'selected' : ''; ?>>1</option>
                            <option value="2" <?= ($data['flag'] == '2') ? 'selected' : ''; ?>>2</option>
                            <option value="3" <?= ($data['flag'] == '3') ? 'selected' : ''; ?>>3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="hidden"
                                name="is_show" value="not_show_id_<?= $data['id']; ?>"
                                <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>>
                            <input
                                class="form-check-input" type="checkbox"
                                role="switch" id="is_show_checkbox" name="is_show"
                                value="show_id_<?= $data['id']; ?>" <?= ($data['is_show']) ? 'checked' : ''; ?>
                                <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>>
                            <label class="form-check-label" for="is_show_checkbox">
                                <i class="bi <?= ($data['is_show']) ? 'bi-eye-fill text-success' : 'bi-eye-slash-fill text-warning'; ?>"></i> Is <?= ($data['is_show']) ? '' : 'Not'; ?> Show
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="defAnom" class="form-label">Definisi Anomali</label>
                        <textarea class="form-control" id="defAnom"
                            aria-describedby="defAnomHelp"
                            name="definisi_anomali"
                            rows="4"
                            <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>><?= $data['definisi_anomali']; ?></textarea>
                        <div id="defAnomHelp" class="form-text"></div>
                    </div>
                    <div class="mb-3">
                        <label for="detAnom" class="form-label">Detil Anomali</label>
                        <textarea
                            class="form-control"
                            id="detAnom"
                            name="detil_anomali"
                            aria-describedby="detAnomHelp"
                            rows="3"
                            <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>><?= $data['detil_anomali']; ?></textarea>
                        <div id="detAnomHelp" class="form-text"></div>
                    </div>

                    <button type="submit" class="btn btn-primary"
                        <?= ($data['level_anomali'] != auth()->user()->wilayah_kerja) ? 'disabled' : ''; ?>>Submit</button>

                    <!-- Tombol Batal/Kembali ke Halaman Filter Asal -->
                    <a href="<?= esc($backUrl); ?>" class="btn btn-secondary ms-2">Batal</a>
                </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>