<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<style>
  .anom-item{border:1px solid #e6e8eb;border-radius:10px;padding:14px;margin-bottom:12px;background:#fff8e6}
  .anom-item.is-answered{background:#eefbf3;border-color:#95d5b2}
  .anom-item.is-saved{background:#eefbf3;border-color:#95d5b2}
  .badge-soft-warn{background:#fef3c7;color:#92400e}
  .badge-soft-ok{background:#dcfce7;color:#166534}
  .kv-table td{padding:4px 6px;font-size:.82rem;vertical-align:top;border-color:#f1f5f9}
  .kv-key{color:#0369A1;white-space:nowrap;width:35%;font-weight:600}
  .kv-key-inline{color:#0369A1;font-weight:600}
  .sticky-filters{position:sticky;top:0;z-index:2;background:#fff;padding-bottom:8px}
</style>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <div class="text-muted small mb-1">Anomali</div>
    <h2 class="mb-1">Konfirmasi Anomali Desktop</h2>
    <div class="text-muted small">Kegiatan: <?= esc($namaKegiatan ?? '-') ?>. Klik baris/<b>Buka</b> untuk melihat data assignment & konfirmasi.</div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h3 class="card-title mb-0">Filter</h3>
      <div class="text-muted small">Saring daftar anomali</div>
    </div>
    <button class="btn btn-sm btn-outline-secondary d-md-none app-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterBody" aria-expanded="false" aria-controls="filterBody">
      <i class="bi bi-funnel me-1"></i>Tampilkan Filter
    </button>
  </div>
  <div id="filterBody" class="collapse app-filter-collapse">
    <div class="card-body">
      <div class="row g-2 align-items-end">
        <div class="col-12 col-md-3">
          <label class="form-label small mb-1">Jenis Anomali</label>
          <select id="fKategori" class="form-select form-select-sm">
            <option value="">Semua Jenis Anomali</option>
            <?php foreach (($listKategori ?? []) as $k): ?>
              <option value="<?= esc($k['id']) ?>" <?= ((string)$filterKategori === (string)$k['id']) ? 'selected' : '' ?>><?= esc(($k['nama'] ?? '') . ' (' . ($k['level'] ?? '') . ')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1">Status Konfirmasi</label>
          <select id="fStatusKonf" class="form-select form-select-sm">
            <option value="belum" <?= $filterStatusKonfirmasi==='belum'?'selected':'' ?>>Belum dikonfirmasi</option>
            <option value="sudah" <?= $filterStatusKonfirmasi==='sudah'?'selected':'' ?>>Sudah dikonfirmasi</option>
            <option value="semua" <?= $filterStatusKonfirmasi==='semua'?'selected':'' ?>>Semua</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1">Status Data</label>
          <select id="fStatusData" class="form-select form-select-sm">
            <option value="1" <?= (string)$filterStatusData==='1'?'selected':'' ?>>Aktif</option>
            <option value="0" <?= (string)$filterStatusData==='0'?'selected':'' ?>>Clean</option>
            <option value="semua" <?= (string)$filterStatusData==='semua'?'selected':'' ?>>Semua</option>
          </select>
        </div>
        <div class="col-12 col-md-2">
          <label class="form-label small mb-1">Wilayah</label>
          <select id="fWilayah" class="form-select form-select-sm">
            <option value="">Semua Wilayah</option>
            <?php foreach (($listWilayah ?? []) as $w): $wid = (string)($w['id'] ?? ''); ?>
              <option value="<?= esc($wid) ?>" <?= ((string)$filterWilayah === $wid) ? 'selected' : '' ?>><?= esc($wid . ' - ' . ($w['nama'] ?? '')) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-2">
          <label class="form-label small mb-1">Cari</label>
          <input id="fQ" class="form-control form-control-sm" value="<?= esc($filterQ) ?>" placeholder="Nama/Kode assignment/anomali">
        </div>
        <div class="col-12 col-md-1 d-grid">
          <button id="btnFilter" class="btn btn-primary btn-sm">Tampilkan</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
    <div>
      <h3 class="card-title mb-0">Daftar Anomali</h3>
      <div class="small text-muted" id="listInfo">Memuat...</div>
    </div>
    <div class="small text-muted">Klik baris/tombol <b>Buka</b> untuk konfirmasi.</div>
  </div>
  <div class="table-responsive d-none d-md-block">
    <table class="table table-hover align-middle" style="font-size:.85rem;">
      <thead>
        <tr>
          <th>#</th>
          <th>Wilayah</th>
          <th>Assignment / KRT</th>
          <th>Jenis Anomali</th>
          <th>Data Isian (ringkas)</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tblBody"><tr><td colspan="7" class="text-muted">Memuat data...</td></tr></tbody>
    </table>
  </div>
  <div class="d-md-none p-3" id="mobileList">
    <div class="text-muted small">Memuat data...</div>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center">
    <button class="btn btn-outline-secondary btn-sm" id="btnPrev">Sebelumnya</button>
    <div class="small text-muted" id="pageInfo"></div>
    <button class="btn btn-outline-secondary btn-sm" id="btnNext">Berikutnya</button>
  </div>
</div>

<div class="modal modal-blur fade" id="modalDesktop" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title">Konfirmasi Anomali Assignment</h5>
          <div class="small text-muted" id="modalSub">-</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modalAlert"></div>
        <div class="card p-3 mb-3" id="assignmentInfo" style="box-shadow:none;">
          <div class="text-muted small">Memuat info assignment...</div>
        </div>
        <div class="mb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="fw-semibold">Daftar Anomali</div>
          <div class="small text-muted" id="anomSummary"></div>
        </div>
        <div id="anomList"></div>
      </div>
      <div class="modal-footer d-flex justify-content-between gap-2 flex-wrap">
        <div class="small text-muted" id="saveHint">Isi konfirmasi pada anomali yang ingin disimpan.</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-link" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="btnSimpan" disabled>Simpan</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  const csrfName = '<?= csrf_token() ?>';
  let csrfHash = '<?= csrf_hash() ?>';
  const base = '<?= base_url() ?>';
  let page = 1, total = 0, limit = 20;
  let currentAssigment = null;

  function esc(s){ return String(s??'').replace(/[&<>"']/g, m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m])); }
  function val(id){ return document.getElementById(id).value; }
  function params(){
    const p = new URLSearchParams();
    p.set('status_konfirmasi', val('fStatusKonf'));
    p.set('status_data', val('fStatusData'));
    p.set('id_kategori', val('fKategori'));
    p.set('wilayah', val('fWilayah'));
    p.set('q', val('fQ'));
    p.set('page', page);
    return p.toString();
  }

  async function loadList(){
    document.getElementById('tblBody').innerHTML = '<tr><td colspan="7" class="text-muted">Memuat data...</td></tr>';
    document.getElementById('mobileList').innerHTML = '<div class="text-muted small">Memuat data...</div>';
    const res = await fetch(base + '/anomali/desktop/data?' + params(), {headers:{'Accept':'application/json'}});
    const j = await res.json();
    total = j.total || 0; limit = j.limit || 20; page = j.page || 1;
    document.getElementById('listInfo').textContent = `Total: ${total} anomali`;
    const maxPage = Math.max(1, Math.ceil(total/limit));
    document.getElementById('pageInfo').textContent = `Halaman ${page} / ${maxPage}`;
    const rows = j.rows || [];
    if(!rows.length){
      document.getElementById('tblBody').innerHTML = '<tr><td colspan="7" class="text-muted">Tidak ada data.</td></tr>';
      document.getElementById('mobileList').innerHTML = '<div class="text-muted small">Tidak ada data.</div>';
      return;
    }
    document.getElementById('tblBody').innerHTML = rows.map((r,i)=>{
      const wil = [r.nm_kab,r.nm_kec,r.nm_des,r.nm_sls].filter(Boolean).join(' / ');
      const isi = ringkasIsi(r.isi_fasih);
      const sudah = r.konfirmasi && String(r.konfirmasi).trim().length>0;
      const badge = sudah ? '<span class="badge badge-soft-ok">Sudah</span>' : '<span class="badge badge-soft-warn">Belum</span>';
      const nama = r.nm_krt || r.nm_art || '-';
      return `<tr class="row-open" data-open-row="${esc(r.id_assigment)}" style="cursor:pointer;">
        <td>${(page-1)*limit+i+1}</td>
        <td><div>${esc(wil||'-')}</div><div class="text-muted small">${esc(r.id_wilayah||'')}</div></td>
        <td><div class="fw-semibold" style="color:#2563eb;">${esc(r.kd_assigment||'-')}</div><div class="fw-semibold">${esc(nama)}</div></td>
        <td><span class="badge bg-red-lt text-red me-1">${esc(r.kode_anomali||'-')}</span><div class="text-muted small mt-1">${esc((r.detil_anomali||'').slice(0,60))}</div></td>
        <td class="small">${isi}</td>
        <td>${badge}</td>
        <td><button class="btn btn-sm btn-outline-primary" data-open="${esc(r.id_assigment)}">Buka</button></td>
      </tr>`;
    }).join('');

    document.getElementById('mobileList').innerHTML = rows.map((r,i)=>{
      const wil = [r.nm_kab,r.nm_kec,r.nm_des,r.nm_sls].filter(Boolean).join(' / ');
      const isi = ringkasIsi(r.isi_fasih);
      const sudah = r.konfirmasi && String(r.konfirmasi).trim().length>0;
      const badge = sudah ? '<span class="badge badge-soft-ok">Sudah</span>' : '<span class="badge badge-soft-warn">Belum</span>';
      const nama = r.nm_krt || r.nm_art || '-';
      return `<div class="app-mobile-card" data-open-row="${esc(r.id_assigment)}" style="cursor:pointer;">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
          <div>
            <div class="fw-semibold" style="color:#2563eb;">${esc(r.kd_assigment||'-')}</div>
            <div class="fw-semibold">${esc(nama)}</div>
            <div class="text-muted small">${esc(wil||'-')} • ${esc(r.id_wilayah||'')}</div>
          </div>
          ${badge}
        </div>
        <div class="mb-2"><span class="badge bg-red-lt text-red me-1">${esc(r.kode_anomali||'-')}</span><span class="small text-muted">${esc((r.detil_anomali||'').slice(0,70))}</span></div>
        <div class="small mb-2">${isi}</div>
        <button class="btn btn-sm btn-outline-primary w-100" data-open="${esc(r.id_assigment)}">Buka Konfirmasi</button>
      </div>`;
    }).join('');

    document.querySelectorAll('[data-open]').forEach(btn=>btn.addEventListener('click', (e)=>{ e.stopPropagation(); openModal(btn.getAttribute('data-open')); }));
    document.querySelectorAll('[data-open-row]').forEach(el=>el.addEventListener('click', ()=>openModal(el.getAttribute('data-open-row'))));
  }

  function ringkasIsi(raw){
    if(!raw) return '<span class="text-muted">-</span>';
    try{
      const obj = JSON.parse(raw);
      if(obj && typeof obj==='object' && !Array.isArray(obj)){
        const parts = Object.entries(obj).slice(0,3).map(([k,v])=>`<span class="kv-key-inline">${esc(k)}:</span> <span>${esc(String(v??''))}</span>`);
        return parts.length ? parts.join('<span class="text-muted"> | </span>') : '<span class="text-muted">-</span>';
      }
    }catch(e){}
    return esc(String(raw).slice(0,80));
  }

  function normalizeKeys(items){
    const keys=[]; const seen=new Set();
    items.forEach(it=>{ let obj={}; try{ obj=JSON.parse(it.isi_fasih||'{}')||{}; }catch(e){ obj={}; }
      if(obj && typeof obj==='object' && !Array.isArray(obj)){
        Object.keys(obj).forEach(k=>{ if(!seen.has(k)){ seen.add(k); keys.push(k);} });
      }
    });
    return keys;
  }

  async function openModal(idAssigment){
    currentAssigment = idAssigment;
    document.getElementById('modalAlert').innerHTML='';
    document.getElementById('assignmentInfo').innerHTML='<div class="text-muted small">Memuat info assignment...</div>';
    document.getElementById('anomList').innerHTML='';
    const modalEl = document.getElementById('modalDesktop');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
    try {
      const p = new URLSearchParams(); p.set('id_kategori', val('fKategori'));
      const res = await fetch(base + '/anomali/desktop/detail/' + idAssigment + '?' + p.toString(), {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
      const j = await res.json().catch(()=>null);
      if(!res.ok || !j || j.status!=='ok'){
        const msg = (j && j.message) ? j.message : ('Gagal memuat detail (HTTP '+res.status+').');
        document.getElementById('assignmentInfo').innerHTML='<div class="text-danger">'+esc(msg)+'</div>';
        document.getElementById('anomList').innerHTML='';
        return;
      }
      const a = j.assignment || {};
      const items = j.anomali || [];
      document.getElementById('modalSub').textContent = (a.kd_assigment||'-') + ' — ' + (a.nm_krt||a.nm_art||'-');
      const wilayah = [a.nm_kab,a.nm_kec,a.nm_des,a.nm_sls].filter(Boolean).join(' / ');
      document.getElementById('assignmentInfo').innerHTML = `
        <div class="row g-2 small">
          <div class="col-md-4"><div class="text-muted">Kode Assignment</div><div class="fw-semibold">${esc(a.kd_assigment||'-')}</div></div>
          <div class="col-md-8"><div class="text-muted">Wilayah</div><div class="fw-semibold">${esc(wilayah||'-')}</div><div class="text-muted">${esc(a.id_wilayah||'')}</div></div>
          <div class="col-md-4"><div class="text-muted">Nama KRT / ART</div><div class="fw-semibold">${esc(a.nm_krt||'-')}${a.nm_art?(' / '+esc(a.nm_art)) : ''}</div></div>
          <div class="col-md-4"><div class="text-muted">NRT / Kode KRT</div><div>${esc(a.nm_nrt||a.kd_krt||'-')}</div></div>
          <div class="col-md-4"><div class="text-muted">ID BS</div><div>${esc(a.id_bs||'-')}</div></div>
        </div>`;
      renderAnomali(items);
    } catch (e) {
      document.getElementById('assignmentInfo').innerHTML='<div class="text-danger">Gagal memuat detail assignment.</div>';
      document.getElementById('anomList').innerHTML='<div class="text-muted small">'+esc(String(e&&e.message||e))+'</div>';
    }
  }

  function renderAnomali(items){
    const keys = normalizeKeys(items);
    const kat = val('fKategori');
    const katNote = kat ? ' (sesuai filter Jenis Anomali terpilih)' : ' (semua jenis anomali)';
    document.getElementById('anomSummary').textContent = `Total tampil: ${items.length} anomali` + katNote;
    if(!items.length){ document.getElementById('anomList').innerHTML='<div class="text-muted small">Tidak ada anomali untuk filter ini.</div>'; updateSaveBtn(); return; }
    document.getElementById('anomList').innerHTML = items.map(it=>{
      let obj={}; try{ obj=JSON.parse(it.isi_fasih||'{}')||{}; }catch(e){ obj=null; }
      let kv='';
      if(obj && typeof obj==='object' && !Array.isArray(obj)){
        kv = '<table class="table table-sm kv-table mb-0"><tbody>' + keys.map(k=>{
          const v = (obj[k]===undefined || obj[k]===null || obj[k]==='') ? '-' : obj[k];
          return `<tr><td class="kv-key">${esc(k)}</td><td>${esc(String(v))}</td></tr>`;
        }).join('') + '</tbody></table>';
      } else {
        kv = `<div class="small p-2">${esc(it.isi_fasih||'-')}</div>`;
      }
      const sudah = it.konfirmasi && String(it.konfirmasi).trim().length>0;
      const isLap = String(it.is_lap||'0')==='1';
      return `<div class="anom-item ${sudah?'is-saved':''}" data-item="${it.id}" data-was-saved="${sudah?1:0}" data-orig-konfirmasi="${esc(it.konfirmasi||'')}" data-orig-islap="${isLap?1:0}">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
          <div>
            <span class="badge bg-red-lt text-red me-1">${esc(it.kode_anomali||'-')}</span>
            <span class="fw-semibold">${esc(it.flag||it.kode_anomali||'')}</span>
            <div class="text-muted small mt-1">${it.level_anomali?('Level: '+esc(it.level_anomali)) : ''}</div>
          </div>
          <span class="badge ${sudah?'badge-soft-ok':'badge-soft-warn'}" data-badge="${it.id}">${sudah?'Sudah dikonfirmasi':'Belum dijawab'}</span>
        </div>
        <div class="mb-2">
          <div class="text-muted small fw-semibold mb-1">Deskripsi Anomali</div>
          <div class="small" style="white-space:pre-wrap; line-height:1.55;">${esc(it.detil_anomali||'-')}</div>
        </div>
        <div class="mb-3">
          <div class="text-muted small fw-semibold mb-1">Data Isian (Fasih)</div>
          <div class="border rounded bg-white p-1">${kv}</div>
        </div>
        <div class="row g-2 align-items-end">
          <div class="col-md-9">
            <label class="form-label small mb-1">Catatan Konfirmasi</label>
            <textarea class="form-control" rows="2" data-konfirmasi="${it.id}" placeholder="Tulis konfirmasi (wajib min. 5 karakter jika disimpan)">${esc(it.konfirmasi||'')}</textarea>
          </div>
          <div class="col-md-3">
            <label class="form-label small mb-1">Kondisi Lapangan</label>
            <div class="form-check form-switch mt-1">
              <input class="form-check-input" type="checkbox" data-islap="${it.id}" ${isLap?'checked':''}>
              <label class="form-check-label small">Sesuai Lapangan</label>
            </div>
            ${it.date_konfirmasi ? `<div class="text-muted small mt-2">Terakhir: ${esc(it.date_konfirmasi)}</div>` : ''}
          </div>
        </div>
      </div>`;
    }).join('');

    document.querySelectorAll('[data-konfirmasi]').forEach(el=>{
      el.addEventListener('input', ()=>{ syncItemState(el.getAttribute('data-konfirmasi')); updateSaveBtn(); });
    });
    updateSaveBtn();
  }

  function syncItemState(id){
    const ta = document.querySelector('[data-konfirmasi="'+id+'"]');
    const card = document.querySelector('[data-item="'+id+'"]');
    const badge = document.querySelector('[data-badge="'+id+'"]');
    if(!ta||!card||!badge) return;
    const filled = ta.value.trim().length > 0;
    const wasSaved = card.getAttribute('data-was-saved') === '1';
    card.classList.toggle('is-saved', wasSaved && filled);
    card.classList.toggle('is-answered', !wasSaved && filled);
    if(!filled){ badge.className='badge badge-soft-warn'; badge.textContent='Belum dijawab'; card.classList.remove('is-saved','is-answered'); }
    else if(wasSaved){ badge.className='badge badge-soft-ok'; badge.textContent='Sudah dikonfirmasi'; }
    else { badge.className='badge bg-primary-lt text-primary'; badge.textContent='Siap disimpan'; }
  }

  function getAnsweredItems(){
    const items=[];
    document.querySelectorAll('[data-item]').forEach(card=>{
      const id = parseInt(card.getAttribute('data-item'),10);
      const ta = card.querySelector('[data-konfirmasi="'+id+'"]');
      const v = (ta?.value||'').trim();
      if(v.length===0) return;
      const isLap = card.querySelector('[data-islap="'+id+'"]')?.checked ? 1 : 0;
      const origK = (card.getAttribute('data-orig-konfirmasi')||'').trim();
      const origL = card.getAttribute('data-orig-islap') === '1' ? 1 : 0;
      const wasSaved = card.getAttribute('data-was-saved') === '1';
      // simpan yang baru diisi atau yang diubah
      if(!wasSaved || v !== origK || isLap !== origL){
        items.push({id:id, konfirmasi:v, is_lap:isLap});
      }
    });
    return items;
  }

  function updateSaveBtn(){
    const totalShown = document.querySelectorAll('[data-konfirmasi]').length;
    const answered = getAnsweredItems().length;
    const btn = document.getElementById('btnSimpan');
    const hint = document.getElementById('saveHint');
    if(answered===0){ btn.disabled=true; btn.textContent='Simpan'; hint.textContent='Isi/ubah minimal 1 konfirmasi untuk bisa menyimpan.'; }
    else if(answered===totalShown){ btn.disabled=false; btn.textContent='Simpan Semua Anomali ('+answered+')'; hint.textContent='Semua anomali yang tampil akan disimpan (1x simpan).'; }
    else { btn.disabled=false; btn.textContent='Simpan '+answered+'/'+totalShown+' Anomali'; hint.textContent='Hanya anomali yang diisi/diubah yang akan disimpan (1x simpan).'; }
  }

  async function simpan(){
    const items = getAnsweredItems();
    if(!items.length) return;
    const btn = document.getElementById('btnSimpan');
    btn.disabled=true; btn.textContent='Menyimpan...';
    document.getElementById('modalAlert').innerHTML='';
    try{
      const fd = new FormData();
      fd.append(csrfName, csrfHash);
      fd.append('id_assigment', currentAssigment);
      items.forEach((it,idx)=>{
        fd.append(`items[${idx}][id]`, it.id);
        fd.append(`items[${idx}][konfirmasi]`, it.konfirmasi);
        fd.append(`items[${idx}][is_lap]`, it.is_lap);
      });
      const res = await fetch(base + '/anomali/desktop/simpan', {method:'POST', body:fd, headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
      const j = await res.json();
      if(j.csrf) csrfHash = j.csrf;
      if(j.status==='ok'){
        document.getElementById('modalAlert').innerHTML='<div class="alert alert-success py-2">'+esc(j.message||'Tersimpan')+' ('+(j.updated_count||0)+' anomali)</div>';
        await openModal(currentAssigment);
        await loadList();
      } else {
        document.getElementById('modalAlert').innerHTML='<div class="alert alert-danger py-2">'+esc(j.message||'Gagal menyimpan')+'</div>';
        updateSaveBtn();
      }
    }catch(e){
      document.getElementById('modalAlert').innerHTML='<div class="alert alert-danger py-2">Gagal menyimpan (jaringan/server).</div>';
      updateSaveBtn();
    }
  }

  // filter collapse handled globally by .app-filter-collapse

  document.getElementById('btnFilter').addEventListener('click', ()=>{ page=1; loadList(); });
  document.getElementById('btnPrev').addEventListener('click', ()=>{ if(page>1){ page--; loadList(); } });
  document.getElementById('btnNext').addEventListener('click', ()=>{ const maxPage=Math.max(1,Math.ceil(total/limit)); if(page<maxPage){ page++; loadList(); } });
  document.getElementById('btnSimpan').addEventListener('click', simpan);
  loadList();
})();
</script>

<?= $this->endSection(); ?>