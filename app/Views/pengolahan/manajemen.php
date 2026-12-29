<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-1">Manajemen Pengolahan</h2>
        <div class="text-muted small">Kegiatan: <?= esc($namaKegiatan ?? '-') ?>. Halaman ini khusus admin untuk menyiapkan data sebelum petugas melakukan input progres.</div>
    </div>
    <a href="<?= base_url('pengolahan') ?>" class="btn btn-outline-secondary btn-sm">Ke Input Progres</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Jenis Dokumen</h5>
        <div class="text-muted small mb-3">Definisikan jenis dokumen per kegiatan (mis. SE2026, SPKRT-L). Kode unik per kegiatan. "Jumlah maks" = batas nomor sampel maksimal (1..N). Digunakan saat generate/tambah sampel.</div>
        <form method="post" action="<?= base_url('pengolahan/jenis/store') ?>" class="row g-2 mb-3">
            <?= csrf_field() ?>
            <div class="col-12 col-md-3">
                <label class="form-label small">Kode</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: SE2026" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small">Nama jenis</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama dokumen" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small">Jumlah maks</label>
                <input type="number" name="jumlah_maks" class="form-control" placeholder="mis. 50" min="1" required>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Tambah Jenis</button>
            </div>
        </form>
        <?php if (!empty($listJenis)): ?>
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Jumlah maks</th></tr></thead>
                    <tbody>
                        <?php foreach ($listJenis as $j): ?>
                            <tr><td><?= esc($j['kode']) ?></td><td><?= esc($j['nama']) ?></td><td><?= esc($j['jumlah_maks']) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-muted small">Belum ada jenis dokumen. Tambahkan minimal satu jenis sebelum menyiapkan sampel.</div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Petugas Pengolahan</h5>
        <div class="text-muted small mb-3">Daftarkan akun (email) yang boleh melakukan input progres pada kegiatan ini. Petugas yang tidak terdaftar tidak dapat mengakses halaman input progres.</div>
        <form method="post" action="<?= base_url('pengolahan/petugas/store') ?>" class="row g-2 mb-3">
            <?= csrf_field() ?>
            <div class="col-12 col-md-6">
                <label class="form-label small">Email petugas (akun terdaftar)</label>
                <input type="email" name="email" class="form-control" placeholder="nama@bps.go.id" required>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Tambah Petugas</button>
            </div>
        </form>
        <?php if (!empty($listPetugas)): ?>
            <div class="table-responsive">
                <table class="table table-sm table-vcenter card-table">
                    <thead><tr><th>Nama</th><th>Email</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($listPetugas as $p): ?>
                            <tr>
                                <td><?= esc($p['name'] ?? '-') ?></td>
                                <td><?= esc($p['email'] ?? '-') ?></td>
                                <td>
                                    <form method="post" action="<?= base_url('pengolahan/petugas/delete') ?>" class="d-inline" onsubmit="return confirm('Hapus petugas ini dari kegiatan?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= esc($p['id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-muted small">Belum ada petugas pengolahan terdaftar.</div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Siapkan Sampel Dokumen</h5>
        <div class="text-muted small mb-3">Buat daftar sampel per jenis dokumen dan wilayah (Sub SLS). Gunakan <b>Generate</b> untuk membuat nomor 1..N sekaligus, <b>Tambah satuan</b> manual, atau <b>Upload Excel</b> dari template.</div>
        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-2">Generate (1..N)</div>
                    <form method="post" action="<?= base_url('pengolahan/sampel/generate') ?>" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-12">
                            <label class="form-label small">Jenis</label>
                            <select name="id_jenis" class="form-select" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($listJenis ?? []) as $j): ?>
                                    <option value="<?= esc($j['id']) ?>"><?= esc($j['kode']) ?> (maks <?= esc($j['jumlah_maks']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Wilayah (Sub SLS)</label>
                            <select name="id_wilayah" class="form-select" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($listWilayah ?? []) as $w): ?>
                                    <?php $wid = $w['id'] ?? $w['id_wilayah'] ?? ''; ?>
                                    <option value="<?= esc($wid) ?>"><?= esc($wid . ' - ' . ($w['nm_sls'] ?? '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">N</label>
                            <input type="number" name="n" class="form-control" min="1" value="10" required>
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">Generate</button>
                        </div>
                    </form>
                    <div class="text-muted small mt-2">Hanya menambah nomor yang belum ada. N tidak boleh melebihi jumlah maks jenis.</div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-2">Tambah Sampel Satuan</div>
                    <form method="post" action="<?= base_url('pengolahan/sampel/tambah') ?>" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-12">
                            <label class="form-label small">Jenis</label>
                            <select name="id_jenis" class="form-select" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($listJenis ?? []) as $j): ?>
                                    <option value="<?= esc($j['id']) ?>"><?= esc($j['kode']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Wilayah (Sub SLS)</label>
                            <select name="id_wilayah" class="form-select" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($listWilayah ?? []) as $w): ?>
                                    <?php $wid = $w['id'] ?? $w['id_wilayah'] ?? ''; ?>
                                    <option value="<?= esc($wid) ?>"><?= esc($wid . ' - ' . ($w['nm_sls'] ?? '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">No sampel</label>
                            <input type="number" name="no_sampel" class="form-control" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">No bangunan</label>
                            <input type="text" name="no_bangunan" class="form-control">
                        </div>
                        <div class="col-4">
                            <label class="form-label small">No RT</label>
                            <input type="text" name="no_rt" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Nama KRT</label>
                            <input type="text" name="nama_krt" class="form-control">
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-outline-primary">Tambah Sampel</button>
                        </div>
                    </form>
                    <div class="text-muted small mt-2">Nomor sampel harus unik per jenis+wilayah.</div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-2">Upload Excel (Template)</div>
                    <form method="post" action="<?= base_url('pengolahan/sampel/upload') ?>" enctype="multipart/form-data" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-12">
                            <label class="form-label small">Jenis</label>
                            <select name="id_jenis" class="form-select" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($listJenis ?? []) as $j): ?>
                                    <option value="<?= esc($j['id']) ?>"><?= esc($j['kode']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">File Excel (.xlsx)</label>
                            <input type="file" name="file_sampel" class="form-control" accept=".xlsx,.xls" required>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Header kolom: <code>idsubsls</code>, <code>nomor_bangunan</code>, <code>nomor_ruta</code>, <code>nama_krt</code>. <code>nama_krt</code> wajib. No sampel di-assign otomatis per wilayah (lanjut dari nomor terakhir).</div>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-outline-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Edit Data Sampel (Admin)</h5>
        <div class="text-muted small mb-3">Perbaiki <b>No Bangunan</b>, <b>No RT</b>, atau <b>Nama KRT</b> jika salah input. Pilih jenis dan wilayah lalu simpan per baris.</div>
        <form method="get" action="<?= base_url('pengolahan/manajemen') ?>" class="row g-2 mb-3">
            <div class="col-12 col-md-4">
                <label class="form-label small">Jenis</label>
                <select name="edit_jenis" class="form-select" required>
                    <option value="">- Pilih -</option>
                    <?php foreach (($listJenis ?? []) as $j): ?>
                        <option value="<?= esc($j['id']) ?>" <?= ((int)($editJenis ?? 0) === (int)$j['id']) ? 'selected' : '' ?>><?= esc($j['kode']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label class="form-label small">Wilayah (Sub SLS)</label>
                <select name="edit_wilayah" class="form-select" required>
                    <option value="">- Pilih -</option>
                    <?php foreach (($listWilayah ?? []) as $w): ?>
                        <?php $wid = $w['id'] ?? $w['id_wilayah'] ?? ''; ?>
                        <option value="<?= esc($wid) ?>" <?= (($editWilayah ?? '') === (string)$wid) ? 'selected' : '' ?>><?= esc($wid . ' - ' . ($w['nm_sls'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
        <?php if (($editJenis ?? 0) > 0 && ($editWilayah ?? '') !== ''): ?>
            <?php if (!empty($listDokumenEdit)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-vcenter card-table align-middle">
                        <thead><tr><th>No</th><th>No Bangunan</th><th>No RT</th><th>Nama KRT</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($listDokumenEdit as $d): ?>
                            <tr>
                                <form method="post" action="<?= base_url('pengolahan/sampel/update') ?>" class="js-sampel-edit">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= esc($d['id']) ?>">
                                    <td><?= esc($d['no_sampel']) ?></td>
                                    <td><input type="text" name="no_bangunan" class="form-control form-control-sm" value="<?= esc($d['no_bangunan'] ?? '') ?>"></td>
                                    <td><input type="text" name="no_rt" class="form-control form-control-sm" value="<?= esc($d['no_rt'] ?? '') ?>"></td>
                                    <td><input type="text" name="nama_krt" class="form-control form-control-sm" value="<?= esc($d['nama_krt'] ?? '') ?>"></td>
                                    <td><button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button></td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-muted small">Tidak ada data sampel untuk filter ini.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('submit', function(e){
  var f = e.target.closest('.js-sampel-edit');
  if(!f) return;
  e.preventDefault();
  var btn = f.querySelector('button[type="submit"]');
  if(btn) btn.disabled = true;
  fetch(f.action, {method:'POST', body:new FormData(f), headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(function(r){ return r.json(); })
    .then(function(res){ showToast(res.msg || (res.ok?'Tersimpan.':'Gagal menyimpan.'), !!res.ok); })
    .catch(function(){ showToast('Gagal menyimpan data sampel.', false); })
    .finally(function(){ if(btn) btn.disabled = false; });
});
</script>

<?= $this->endSection(); ?>