<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-1">Input Progres Pengolahan</h2>
        <div class="text-muted small">Kegiatan: <?= esc($namaKegiatan ?? '-') ?>. Pilih jenis dan wilayah, lalu perbarui status dokumen (SM, IPDS, Diolah, Clean).</div>
    </div>
    <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
        <a href="<?= base_url('pengolahan/manajemen') ?>" class="btn btn-outline-secondary btn-sm">Ke Manajemen</a>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="card-title mb-0">Filter</h3>
            <div class="text-muted small">Pilih jenis dokumen dan wilayah kerja</div>
        </div>
        <button class="btn btn-sm btn-outline-secondary d-md-none app-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterBodyPengolahan" aria-expanded="false" aria-controls="filterBodyPengolahan">
            <i class="bi bi-funnel me-1"></i>Tampilkan Filter
        </button>
    </div>
    <div id="filterBodyPengolahan" class="collapse app-filter-collapse">
        <div class="card-body">
            <form method="get" action="<?= base_url('pengolahan') ?>" class="row g-2">
                <div class="col-12 col-md-4">
                    <label class="form-label small">Jenis Dokumen</label>
                    <select name="id_jenis" class="form-select" required>
                        <option value="">- Pilih -</option>
                        <?php foreach (($listJenis ?? []) as $j): ?>
                            <option value="<?= esc($j['id']) ?>" <?= ((int)($filterJenis ?? 0) === (int)$j['id']) ? 'selected' : '' ?>><?= esc($j['kode']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label small">Wilayah (Sub SLS)</label>
                    <select name="id_wilayah" class="form-select" required>
                        <option value="">- Pilih -</option>
                        <?php foreach (($listWilayah ?? []) as $w): ?>
                            <?php $wid = $w['id'] ?? $w['id_wilayah'] ?? ''; ?>
                            <option value="<?= esc($wid) ?>" <?= (($filterWilayah ?? '') === (string)$wid) ? 'selected' : '' ?>><?= esc($wid . ' - ' . ($w['nm_sls'] ?? '')) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title mb-0">Kerja Status Dokumen</h3>
        <div class="text-muted small mt-1">Gunakan tombol pada kolom status untuk mengubah progres. Aturan: <b>IPDS</b> otomatis menandakan <b>SM</b> sudah diterima; <b>Diolah</b> menandakan sudah masuk proses entri; <b>Clean</b> menandakan selesai dibersihkan.</div>
    </div>
    <div class="card-body">
        <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
            <div class="mb-3 p-3 rounded border">
                <label class="form-label small fw-semibold">Petugas yang melakukan aksi (untuk admin)</label>
                <select id="petugasAksiSelect" class="form-select form-select-sm" style="max-width:400px;">
                    <?php $myId = (int) auth()->id(); foreach (($listPetugas ?? []) as $p): ?>
                        <option value="<?= esc($p['id_user']) ?>" <?= ((int)$p['id_user'] === $myId) ? 'selected' : '' ?>><?= esc($p['name'] ?? ('ID '.$p['id_user'])) ?></option>
                    <?php endforeach; ?>
                    <?php if (empty($listPetugas)): ?>
                        <option value="<?= $myId ?>">Saya (<?= esc(auth()->user()->username ?? 'admin') ?>)</option>
                    <?php endif; ?>
                </select>
                <div class="text-muted small mt-1">Pilih nama petugas yang akan dicatat sebagai pelaku Entri/Clean saat menekan tombol status.</div>
            </div>
        <?php endif; ?>

        <?php if (($filterJenis ?? 0) > 0 && ($filterWilayah ?? '') !== ''): ?>
            <?php if (!empty($listDokumen)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-vcenter card-table align-middle">
                        <thead class="text-center"><tr>
                            <th>No</th><th>No Bangunan</th><th>No RT</th><th>Nama KRT</th>
                            <th>SM</th><th>IPDS</th><th>Diolah</th><th>Clean</th><th>Info</th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($listDokumen as $d): ?>
                            <tr data-dok-row="<?= esc($d['id']) ?>">
                                <td><?= esc($d['no_sampel']) ?></td>
                                <td><?= esc($d['no_bangunan'] ?? '') ?></td>
                                <td><?= esc($d['no_rt'] ?? '') ?></td>
                                <td><?= esc($d['nama_krt'] ?? '') ?></td>
                                <td>
                                    <form method="post" action="<?= base_url('pengolahan/status/toggle') ?>" class="d-inline js-status-toggle">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= esc($d['id']) ?>">
                                        <input type="hidden" name="field" value="diterima_sm">
                                        <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
                                            <input type="hidden" name="id_petugas_aksi" class="petugas-aksi-input" value="<?= esc(auth()->id()) ?>">
                                        <?php endif; ?>
                                        <button type="submit" data-status-btn="diterima_sm" class="btn btn-sm <?= ((int)($d['diterima_sm']??0)===1)?'btn-success':'btn-outline-secondary' ?>" title="SM">SM</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="<?= base_url('pengolahan/status/toggle') ?>" class="d-inline js-status-toggle">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= esc($d['id']) ?>">
                                        <input type="hidden" name="field" value="diterima_ipds">
                                        <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
                                            <input type="hidden" name="id_petugas_aksi" class="petugas-aksi-input" value="<?= esc(auth()->id()) ?>">
                                        <?php endif; ?>
                                        <button type="submit" data-status-btn="diterima_ipds" class="btn btn-sm <?= ((int)($d['diterima_ipds']??0)===1)?'btn-success':'btn-outline-secondary' ?>" title="IPDS">IP</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="<?= base_url('pengolahan/status/toggle') ?>" class="d-inline js-status-toggle">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= esc($d['id']) ?>">
                                        <input type="hidden" name="field" value="diolah">
                                        <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
                                            <input type="hidden" name="id_petugas_aksi" class="petugas-aksi-input" value="<?= esc(auth()->id()) ?>">
                                        <?php endif; ?>
                                        <button type="submit" data-status-btn="diolah" class="btn btn-sm <?= ((int)($d['diolah']??0)===1)?'btn-success':'btn-outline-secondary' ?>" title="Diolah/Entri">D</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="<?= base_url('pengolahan/status/toggle') ?>" class="d-inline js-status-toggle">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= esc($d['id']) ?>">
                                        <input type="hidden" name="field" value="clean">
                                        <?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
                                            <input type="hidden" name="id_petugas_aksi" class="petugas-aksi-input" value="<?= esc(auth()->id()) ?>">
                                        <?php endif; ?>
                                        <button type="submit" data-status-btn="clean" class="btn btn-sm <?= ((int)($d['clean']??0)===1)?'btn-success':'btn-outline-secondary' ?>" title="Clean">C</button>
                                    </form>
                                </td>
                                <td class="small text-muted">
                                    <?php if (!empty($d['id_petugas_entri'])): ?>Entri:#<?= esc($d['id_petugas_entri']) ?> <?= esc($d['waktu_entri'] ?? '') ?><?php endif; ?>
                                    <?php if (!empty($d['id_petugas_clean'])): ?><br>Clean:#<?= esc($d['id_petugas_clean']) ?> <?= esc($d['waktu_clean'] ?? '') ?><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-muted small">Belum ada sampel untuk filter ini. Minta admin menyiapkan sampel di halaman Manajemen Pengolahan.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-muted small">Pilih jenis dan wilayah lalu klik "Tampilkan".</div>
        <?php endif; ?>
    </div>
</div>

<?php if (in_array(($role ?? ''), ['superadmin', 'admin'], true)): ?>
<script>
(function(){
    var sel = document.getElementById('petugasAksiSelect');
    if (!sel) return;
    function sync() {
        var v = sel.value;
        document.querySelectorAll('.petugas-aksi-input').forEach(function(inp){ inp.value = v; });
    }
    sel.addEventListener('change', sync);
    sync();
})();
</script>
<?php endif; ?>
<script>
document.addEventListener('submit', function(e){
  var f = e.target.closest('.js-status-toggle');
  if(!f) return;
  e.preventDefault();
  var row = f.closest('tr[data-dok-row]');
  var btn = f.querySelector('button[type="submit"]');
  if(btn) btn.disabled = true;
  fetch(f.action, {method:'POST', body:new FormData(f), headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(function(r){ return r.json().then(function(j){ return {okHttp:r.ok, j:j}; }); })
    .then(function(res){
      var j = res.j || {};
      if(!res.okHttp || !j.ok){
        showToast(j.msg || 'Gagal menyimpan status.', false);
        setTimeout(function(){ location.reload(); }, 800);
        return;
      }
      if(row && j.data){
        ['diterima_sm','diterima_ipds','diolah','clean'].forEach(function(k){
          var b = row.querySelector('[data-status-btn="'+k+'"]');
          if(!b) return;
          var on = parseInt(j.data[k],10) === 1;
          b.classList.toggle('btn-success', on);
          b.classList.toggle('btn-outline-secondary', !on);
        });
      }
      showToast(j.msg || 'Status diperbarui.', true);
    })
    .catch(function(){
      showToast('Gagal menyimpan status.', false);
      setTimeout(function(){ location.reload(); }, 800);
    })
    .finally(function(){ if(btn) btn.disabled = false; });
});
</script>

<?= $this->endSection(); ?>