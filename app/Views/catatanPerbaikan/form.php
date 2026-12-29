<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title"><?= esc($title); ?></h2>
                <div class="text-muted mt-1">Catatan ini akan tampil untuk PPL di wilayah tugas yang sama.</div>
                <?php if (session()->has('errors')) : ?>
                    <div class="alert alert-danger mt-2 mb-0">
                        <ul class="mb-0">
                            <?php foreach (session('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger mt-2 mb-0"><?= session()->getFlashdata('error'); ?></div>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-md-8">
            <form action="<?= base_url('/catatan-perbaikan/store'); ?>" method="post" class="card shadow-sm">
                <?= csrf_field(); ?>
                <div class="card-header">
                    <h3 class="card-title mb-0">Buat Catatan</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($wilayah)): ?>
                        <div class="alert alert-warning mb-0">
                            Anda belum ditugaskan sebagai PML/Koseka pada kegiatan aktif ini.
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Wilayah Tugas</label>
                                <select id="idWilayah" name="id_wilayah" class="form-select <?= session('errors.id_wilayah') ? 'is-invalid' : '' ?>" required>
                                    <option value="">-- Pilih Wilayah --</option>
                                    <?php foreach ($wilayah as $wil) : ?>
                                        <option value="<?= esc($wil['id_wilayah']); ?>" <?= (old('id_wilayah') === $wil['id_wilayah']) ? 'selected' : '' ?>>
                                            [<?= esc($wil['id_wilayah']); ?>] <?= esc($wil['nm_sls'] ?? '-'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= session('errors.id_wilayah') ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Nama KRT</label>
                                <input type="text" id="nmKrt" name="nm_krt" list="krtOptions" autocomplete="off"
                                    class="form-control <?= session('errors.nm_krt') ? 'is-invalid' : '' ?>"
                                    placeholder="Ketik nama KRT..." value="<?= old('nm_krt') ?>" maxlength="255" required>
                                <datalist id="krtOptions"></datalist>
                                <div class="invalid-feedback"><?= session('errors.nm_krt') ?></div>
                                <small class="text-muted">Pilih dari saran pada subsls yang sama agar tidak typo dan tersambung ke KRT yang sama.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Kode Catatan</label>
                                <input type="text" name="kode_catatan" class="form-control <?= session('errors.kode_catatan') ? 'is-invalid' : '' ?>"
                                    placeholder="contoh: 1.30" value="<?= old('kode_catatan') ?>" maxlength="50" required>
                                <div class="invalid-feedback"><?= session('errors.kode_catatan') ?></div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Uraian Catatan</label>
                                <textarea name="catatan" rows="5" class="form-control <?= session('errors.catatan') ? 'is-invalid' : '' ?>"
                                    placeholder="Tulis hal yang harus diperbaiki" required><?= old('catatan') ?></textarea>
                                <div class="invalid-feedback"><?= session('errors.catatan') ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer text-end">
                    <div class="d-flex">
                        <a href="<?= base_url('/catatan-perbaikan'); ?>" class="btn btn-link">Batal</a>
                        <?php if (!empty($wilayah)): ?>
                            <button type="submit" class="btn btn-primary ms-auto">
                                <i class="fas fa-save me-1"></i> Simpan Catatan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card bg-primary-lt">
                <div class="card-body">
                    <h3 class="card-title text-primary">Alur Catatan</h3>
                    <ul class="list-unstyled space-y-1 mb-0">
                        <li><strong>PML/Koseka</strong> membuat catatan untuk KRT di wilayah tugasnya.</li>
                        <hr class="my-2">
                        <li>Kalau nama KRT belum ada, sistem membuat KRT baru berstatus pending sampai data KRT diimpor admin.</li>
                        <hr class="my-2">
                        <li><strong>PPL</strong> melihat catatan ini dan mengonfirmasi perbaikannya.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wilayah = document.getElementById('idWilayah');
    const nmKrt = document.getElementById('nmKrt');
    const list = document.getElementById('krtOptions');
    if (!wilayah || !nmKrt || !list) return;

    let timer = null;
    let controller = null;

    function render(items) {
        list.innerHTML = '';
        items.forEach(function (item) {
            const opt = document.createElement('option');
            opt.value = item.nm_krt;
            opt.label = item.has_kd ? item.nm_krt + ' (sudah ada)' : item.nm_krt + ' (pending)';
            list.appendChild(opt);
        });
    }

    async function load() {
        const idWilayah = wilayah.value;
        const q = nmKrt.value.trim();
        if (!idWilayah) {
            render([]);
            return;
        }
        if (controller) controller.abort();
        controller = new AbortController();
        try {
            const url = new URL('<?= base_url('/catatan-perbaikan/search-krt'); ?>', window.location.origin);
            url.searchParams.set('id_wilayah', idWilayah);
            if (q) url.searchParams.set('q', q);
            const res = await fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal
            });
            if (!res.ok) return;
            render(await res.json());
        } catch (e) {
            if (e.name !== 'AbortError') render([]);
        }
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(load, 250);
    }

    wilayah.addEventListener('change', function () {
        render([]);
        schedule();
    });
    nmKrt.addEventListener('input', schedule);
    nmKrt.addEventListener('focus', schedule);
});
</script>
<?= $this->endSection(); ?>
