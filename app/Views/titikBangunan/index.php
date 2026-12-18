<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<meta name="csrf-token" content="<?= esc($csrfToken ?? '') ?>" data-header="<?= esc($csrfHeader ?? 'X-CSRF-TOKEN') ?>" />

<style>
    /* Mobile-first: peta butuh tinggi yang nyaman di HP. */
    #map-tbk {
        width: 100%;
        height: calc(100vh - 240px);
        min-height: 420px;
        border-radius: 12px;
    }
    @media (max-width: 575.98px) {
        #map-tbk { height: 68vh; min-height: 360px; }
    }
    .tbk-btn {
        min-height: 44px;
        font-weight: 600;
    }
    .tbk-chip {
        display: inline-block;
        padding: 4px 10px;
        background: #eef3ff;
        color: #1e3a8a;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .tbk-readonly-banner {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #9a3412;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 14px;
    }
    .tbk-list-item {
        padding: 10px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 8px;
        background: #fff;
        cursor: pointer;
        font-family: inherit;
        font-size: 1rem;
    }
    .tbk-list-item:hover { background: #f9fafb; }
    .tbk-list-item strong { color: #1e40af; font-weight: 600; }
    /* Samakan font/size agar konsisten dengan dropdown + modal */
    #sel-subsls, #modalTitik .form-control, #modalTitik .form-label,
    .tbk-list-item strong, #badge-jumlah {
        font-family: inherit;
    }
    #modalTitik .form-label { font-size: 0.95rem; font-weight: 600; }
    /* T6b: status ekspor gambar */
    .tbk-export-status {
        background: #eef2f7;
        color: #1e293b;
        padding: 8px 10px;
        border-radius: 8px;
        margin-top: 8px;
        font-size: 13px;
        font-family: inherit;
        word-break: break-word;
    }
    .tbk-export-status.is-error { background: #fee2e2; color: #991b1b; }
    .tbk-export-status.is-ok    { background: #d1fae5; color: #065f46; }
    /* HP: urutan kartu = filter -> peta -> ekspor -> daftar titik.
       Column di-flatten agar order kartu bebas; kartu harus dibuat full-width
       karena selector `.row > *` Bootstrap tidak ikut ke anak display:contents. */
    @media (max-width: 767.98px) {
        .tbk-layout { margin-left: 0; margin-right: 0; margin-top: 0; }
        .tbk-layout > [class*="col-"] { display: contents; }
        .tbk-layout > [class*="col-"] > .card {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding-left: 0;
            padding-right: 0;
            margin-top: 0 !important;
            margin-bottom: 1rem;
        }
        #tbk-kartu-kontrol { order: 1; }
        #tbk-kartu-peta    { order: 2; }
        #tbk-kartu-ekspor  { order: 3; }
        #tbk-kartu-daftar  { order: 4; }
    }
    .tbk-pager-btn { min-height: 44px; }
</style>

<div class="container-fluid px-3 px-md-4 mt-3 mt-md-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="<?= base_url('/titik-bangunan') ?>">Titik Bangunan</a></li>
            <li class="breadcrumb-item active">Peta Kerja PPL</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h1 class="h4 mb-0">Titik Bangunan per Kegiatan</h1>
        <span class="tbk-chip">Halo, <?= esc($namaUser ?? 'Pengguna') ?></span>
    </div>

    <?php if (! ($bolehKelola ?? false)): ?>
        <div class="tbk-readonly-banner mb-3">
            Mode pantau: Anda tidak dapat menambah, mengubah, atau menghapus titik bangunan. Hanya PPL yang ditugaskan pada wilayah ini.
        </div>
    <?php endif; ?>

    <div class="row g-3 tbk-layout">
        <div class="col-12 col-lg-4">
            <div id="tbk-kartu-kontrol" class="card shadow-sm" style="border-radius: 12px;">
                <div class="card-body">
                    <label for="sel-subsls" class="form-label fw-semibold">Wilayah Tugas (Sub SLS)</label>
                    <select id="sel-subsls" class="form-select form-select-lg">
                        <option value="">— Pilih sub SLS —</option>
                        <?php if (! empty($listWilayah)): ?>
                            <?php foreach ($listWilayah as $w): ?>
                                <option value="<?= esc($w['id_wilayah']) ?>"
                                    data-kdsubsls="<?= esc($w['kd_subsls'] ?? '') ?>"
                                    data-nmsls="<?= esc($w['nm_sls'] ?? '') ?>"
                                    data-kdkab="<?= esc($w['kd_kab'] ?? '') ?>"
                                    data-nmkab="<?= esc($w['nm_kab'] ?? '') ?>"
                                    data-kdkec="<?= esc($w['kd_kec'] ?? '') ?>"
                                    data-nmkec="<?= esc($w['nm_kec'] ?? '') ?>"
                                    data-kddes="<?= esc($w['kd_des'] ?? '') ?>"
                                    data-nmdes="<?= esc($w['nm_des'] ?? '') ?>">
                                    [<?= esc($w['kd_subsls'] ?? $w['id_wilayah']) ?>] <?= esc($w['nm_sls'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div id="info-subsls" class="small text-muted mt-2">Pilih sub SLS untuk mulai menampilkan peta.</div>

                    <div class="d-grid gap-2 mt-3">
                        <button id="btn-lokasi-saya" class="btn btn-primary tbk-btn" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="3"></circle><circle cx="12" cy="12" r="8"></circle><path d="M12 2v2M12 20v2M2 12h2M20 12h2"></path></svg>
                            Lokasi Saya (Patokan)
                        </button>
                        <?php if ($bolehKelola ?? false): ?>
                            <button id="btn-mode-tambah" class="btn btn-success tbk-btn" type="button" data-mode="off">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M12 5v14M5 12h14"></path></svg>
                                Mode Tambah: OFF
                            </button>
                        <?php endif; ?>
                        <!-- Refresh selalu tersedia (PPL write, PML/Koseka pantau) -->
                        <button id="btn-segarkan" class="btn btn-outline-secondary tbk-btn" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M21 12a9 9 0 1 1-3-6.7"></path><polyline points="21 4 21 10 15 10"></polyline></svg>
                            Segarkan Titik
                        </button>
                    </div>

                    <div id="status-lokasi" class="small text-muted mt-3"></div>
                </div>
            </div>

            <div id="tbk-kartu-daftar" class="card shadow-sm mt-3" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Daftar Titik</strong>
                        <span id="badge-jumlah" class="badge bg-secondary">0</span>
                    </div>
                    <div id="list-titik"></div>
                    <div id="pager-titik" class="d-flex align-items-center justify-content-between gap-2 mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div id="tbk-kartu-peta" class="card shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-2 p-md-3">
                    <div id="map-tbk" role="region" aria-label="Peta titik bangunan"></div>
                    <div id="status-peta" class="small text-muted mt-2"></div>
                </div>
            </div>

            <?php if ($bolehEkspor ?? false): ?>
                <div id="tbk-kartu-ekspor" class="card shadow-sm mt-3" style="border-radius: 12px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Unduh untuk QGIS</strong>
                            <span class="badge bg-secondary">kegiatan aktif</span>
                        </div>
                        <div class="small text-muted mb-3">
                            Filter berlaku untuk sub SLS yang sedang dipilih di dropdown. Kosongkan pilihan (— Pilih sub SLS —) untuk mengunduh semua wilayah pada kegiatan aktif.
                        </div>
                        <div class="d-grid gap-2 d-md-flex">
                            <a id="btn-export-csv" class="btn btn-outline-primary tbk-btn" target="_blank" rel="noopener">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"></path></svg>
                                CSV
                            </a>
                            <a id="btn-export-geojson" class="btn btn-outline-primary tbk-btn" target="_blank" rel="noopener">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"></path></svg>
                                GeoJSON
                            </a>
                            <a id="btn-export-boundary" class="btn btn-outline-secondary tbk-btn" target="_blank" rel="noopener">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M21 21H3V3M5 21V9l4-4 4 4 7 7"></path></svg>
                                Batas SLS (GeoJSON)
                            </a>
                        </div>
                        <div class="form-text mt-2">
                            Langkah di QGIS: buka <code>docs/template peta.qgz</code> (layout <code>Layout WSS</code>) → arahkan sumber data ke file unduhan di atas.
                        </div>
                        <hr class="my-3">
                        <!-- T6b: ekspor gambar client-side -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Unduh Gambar (JPG/PNG)</strong>
                            <span class="badge bg-light text-secondary border">client-side</span>
                        </div>
                        <div class="d-grid gap-2 d-md-flex">
                            <button id="btn-export-jpg" type="button" class="btn btn-primary tbk-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="M21 15l-5-5L5 21"></path></svg>
                                JPG — Template WSS
                            </button>
                            <button id="btn-export-png2x" type="button" class="btn btn-outline-primary tbk-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="M21 15l-5-5L5 21"></path></svg>
                                PNG — Template WSS
                            </button>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 small text-muted">
                            <label for="sel-export-tile" class="form-label mb-0">Sumber tile ekspor:</label>
                            <select id="sel-export-tile" class="form-select form-select-sm w-auto">
                                <option value="esri" selected>Esri World Imagery (satelit)</option>
                                <option value="osm">OpenStreetMap (roadmap)</option>
                            </select>
                        </div>
                        <div id="status-ekspor" class="tbk-export-status mt-2">Siap. Ekspor mengikuti template <code>PETA WSS</code>: potret (297×420 mm) atau landscape (420×297 mm) otomatis sesuai panjang×tinggi extent. Basemap Esri atau OSM (CORS-friendly).</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal tambah / edit titik -->
<div class="modal fade" id="modalTitik" tabindex="-1" aria-labelledby="modalTitikLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitikLabel">Tambah Titik Bangunan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="form-titik">
                <div class="modal-body">
                    <input type="hidden" id="t-id" />
                    <div class="mb-3">
                        <label for="t-no" class="form-label">Nomor Bangunan <span class="text-danger">*</span></label>
                        <input type="text" id="t-no" class="form-control form-control-lg" maxlength="20" required autocomplete="off" />
                    </div>
                    <div class="mb-3">
                        <label for="t-krt" class="form-label">Nama KRT <span class="text-danger">*</span></label>
                        <input type="text" id="t-krt" class="form-control form-control-lg" maxlength="255" required autocomplete="off" />
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="t-lat" class="form-label">Latitude</label>
                            <input type="text" id="t-lat" class="form-control" readonly />
                        </div>
                        <div class="col-6">
                            <label for="t-lng" class="form-label">Longitude</label>
                            <input type="text" id="t-lng" class="form-control" readonly />
                        </div>
                    </div>
                    <div class="form-text">Geser marker pada peta agar presisi. Sumber akan dicatat sebagai <code>geser</code>.</div>
                    <div id="modal-error" class="text-danger small mt-2" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <?php if ($bolehKelola ?? false): ?>
                        <button type="button" id="btn-hapus-titik" class="btn btn-outline-danger me-auto" style="display:none;">
                            Hapus
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary tbk-btn" id="btn-simpan-titik">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    (function () {
        const BASE        = '<?= rtrim(base_url(), '/'); ?>';
        const BOLEH_KELOLA = <?= ($bolehKelola ?? false) ? 'true' : 'false' ?>;
        const CSRF_META   = document.querySelector('meta[name="csrf-token"]');
        const CSRF_TOKEN  = CSRF_META ? CSRF_META.getAttribute('content') : '';
        const CSRF_HEADER = CSRF_META ? CSRF_META.getAttribute('data-header') || 'X-CSRF-TOKEN' : 'X-CSRF-TOKEN';

        // HTML escape untuk teks/atribut — bukan CSS selector.
// Sebelumnya pakai CSS.escape() yang merusak angka: "1" jadi "\31 ".
const SAFE = (s) => String(s ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

        const StatusPeta    = document.getElementById('status-peta');
        const StatusLokasi  = document.getElementById('status-lokasi');
        const InfoSubSls    = document.getElementById('info-subsls');
        const BtnLokasi     = document.getElementById('btn-lokasi-saya');
        const BtnTambah     = document.getElementById('btn-mode-tambah');
        const BtnSegarkan   = document.getElementById('btn-segarkan');
        const SelSubSls     = document.getElementById('sel-subsls');
        const ListTitik     = document.getElementById('list-titik');
        const PagerTitik    = document.getElementById('pager-titik');
        const BadgeJumlah   = document.getElementById('badge-jumlah');
        const LIST_PER_PAGE = 10;
        let daftarTitikUrut = [];
        let halamanTitik    = 1;

        const map = L.map('map-tbk', { zoomControl: false }).setView([-0.9471, 100.4172], 13);
        L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0','mt1','mt2','mt3'],
            attribution: '&copy; Google Maps',
        }).addTo(map);

        // Hanya satu kontrol zoom tampil di peta.
        L.control.zoom({ position: 'topleft' }).addTo(map);

        const layerBatas    = L.layerGroup().addTo(map);
        const layerTitik    = L.layerGroup().addTo(map);
        const layerPengguna = L.layerGroup().addTo(map);

        let idWilayahAktif  = '';
        let modeTambahAktif = false;
        let markerBaru      = null; // marker provisional saat mode tambah
        const cacheTitik    = new Map();

        function setText(el, msg) {
            if (!el) return;
            el.textContent = msg;
        }

        function fetchJson(url, opts = {}) {
            opts.headers = Object.assign(
                { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                CSRF_TOKEN ? { [CSRF_HEADER]: CSRF_TOKEN } : {},
                opts.headers || {}
            );
            if (opts.body instanceof FormData && CSRF_TOKEN) {
                opts.body.append(CSRF_HEADER.replace(/^X-/, '').replace(/-/g, '_').toLowerCase(), CSRF_TOKEN);
                if (!opts.body.has('csrf_token')) opts.body.append('csrf_token', CSRF_TOKEN);
            }
            return fetch(url, opts).then(r => r.json().then(j => ({ ok: r.ok, status: r.status, body: j })));
        }

        function popupHtml(p) {
            return `
                <div class="p-1">
                    <div class="fw-bold mb-1 text-primary">No. Bangunan: ${SAFE(p.no_bangunan)}</div>
                    <div class="small mb-1"><strong>KRT:</strong> ${SAFE(p.nama_krt)}</div>
                    <div class="small text-muted mb-1">${SAFE(p.latitude)}, ${SAFE(p.longitude)}</div>
                    <div class="small text-muted mb-2">Sumber: ${SAFE(p.sumber_koordinat || 'manual')}</div>
                    ${BOLEH_KELOLA ? `<button class="btn btn-sm btn-outline-primary" data-edit="${p.id}">Edit</button>` : ''}
                </div>`;
        }

        function gambarTitik(rows) {
            layerTitik.clearLayers();
            cacheTitik.clear();
            rows.forEach(p => {
                const m = L.marker([parseFloat(p.latitude), parseFloat(p.longitude)], { draggable: BOLEH_KELOLA });
                m.bindPopup(popupHtml(p));
                m.on('popupopen', (ev) => {
                    const el = ev.popup.getElement();
                    if (!el) return;
                    const btn = el.querySelector('[data-edit]');
                    if (btn) btn.addEventListener('click', () => bukaModalEdit(p));
                });
                if (BOLEH_KELOLA) {
                    m.on('dragend', (ev) => {
                        const ll = ev.target.getLatLng();
                        p.latitude  = ll.lat.toFixed(7);
                        p.longitude = ll.lng.toFixed(7);
                        simpanGeser(p, m);
                    });
                }
                layerTitik.addLayer(m);
                cacheTitik.set(parseInt(p.id, 10), { marker: m, data: p });
            });
            renderList(rows);
        }

        // Urut natural: "9" < "9A" < "10"; bagian angka dibandingkan sebagai bilangan.
        function bandingNoBangunan(a, b) {
            const re = /(\d+|\D+)/g;
            const A = String(a ?? '').match(re) || [];
            const B = String(b ?? '').match(re) || [];
            for (let i = 0; i < Math.max(A.length, B.length); i++) {
                if (i >= A.length) return -1;
                if (i >= B.length) return 1;
                const ai = A[i], bi = B[i];
                const an = /^\d+$/.test(ai), bn = /^\d+$/.test(bi);
                if (an !== bn) return an ? -1 : 1;
                if (an) {
                    const d = parseInt(ai, 10) - parseInt(bi, 10);
                    if (d) return d;
                    if (ai.length !== bi.length) return ai.length - bi.length;
                } else {
                    const c = ai.localeCompare(bi, 'id', { sensitivity: 'base' });
                    if (c) return c;
                }
            }
            return 0;
        }
        function renderList(rows) {
            BadgeJumlah.textContent = rows.length;
            daftarTitikUrut = [...rows].sort((x, y) =>
                bandingNoBangunan(x.no_bangunan, y.no_bangunan)
                || String(x.nama_krt || '').localeCompare(String(y.nama_krt || ''), 'id')
            );
            const total = daftarTitikUrut.length;
            if (total === 0) {
                halamanTitik = 1;
                ListTitik.innerHTML = '<div class="small text-muted">Belum ada titik pada sub SLS ini.</div>';
                if (PagerTitik) PagerTitik.innerHTML = '';
                return;
            }
            const pageCount = Math.ceil(total / LIST_PER_PAGE);
            if (halamanTitik > pageCount) halamanTitik = pageCount;
            if (halamanTitik < 1) halamanTitik = 1;
            const mulai = (halamanTitik - 1) * LIST_PER_PAGE;
            const akhir = Math.min(mulai + LIST_PER_PAGE, total);

            ListTitik.innerHTML = daftarTitikUrut.slice(mulai, akhir).map(p => `
                <div class="tbk-list-item" data-id="${p.id}">
                    <div><strong>No. ${SAFE(p.no_bangunan)}</strong> · ${SAFE(p.nama_krt)}</div>
                    <div class="small text-muted">${SAFE(p.latitude)}, ${SAFE(p.longitude)}</div>
                </div>
            `).join('');
            ListTitik.querySelectorAll('.tbk-list-item').forEach(el => {
                el.addEventListener('click', () => {
                    const id = parseInt(el.dataset.id, 10);
                    const item = cacheTitik.get(id);
                    if (item && item.marker) {
                        map.setView(item.marker.getLatLng(), 18);
                        item.marker.openPopup();
                    }
                });
            });

            if (PagerTitik) {
                PagerTitik.innerHTML = `
                    <button type="button" class="btn btn-outline-secondary tbk-pager-btn" data-page="prev" ${halamanTitik === 1 ? 'disabled' : ''}>Sebelumnya</button>
                    <span class="small text-muted text-center">${mulai + 1}–${akhir} dari ${total} · halaman ${halamanTitik}/${pageCount}</span>
                    <button type="button" class="btn btn-outline-secondary tbk-pager-btn" data-page="next" ${halamanTitik === pageCount ? 'disabled' : ''}>Berikutnya</button>
                `;
                PagerTitik.querySelectorAll('[data-page]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        halamanTitik += btn.dataset.page === 'next' ? 1 : -1;
                        renderList(daftarTitikUrut);
                    });
                });
            }
        }

        function muatTitik() {
            if (!idWilayahAktif) return;
            setText(StatusPeta, 'Memuat titik...');
            fetchJson(BASE + '/titik-bangunan/points?id_wilayah=' + encodeURIComponent(idWilayahAktif))
                .then(({ ok, body }) => {
                    if (!ok || !body.success) {
                        setText(StatusPeta, body.message || 'Gagal memuat titik.');
                        return;
                    }
                    gambarTitik(body.data || []);
                    fitToContent();
                    const now = new Date();
                    setText(StatusPeta, 'Pembaruan terakhir: ' + now.toLocaleTimeString('id-ID', { hour12: false }));
                })
                .catch(() => setText(StatusPeta, 'Gagal memuat titik (jaringan).'));
        }

        function muatBatas() {
            if (!idWilayahAktif) return;
            layerBatas.clearLayers();
            fetchJson(BASE + '/titik-bangunan/boundary?id_wilayah=' + encodeURIComponent(idWilayahAktif))
                .then(({ ok, body }) => {
                    if (!ok || !body.success || !body.geojson) {
                        setText(StatusPeta, body.message || 'Batas wilayah tidak tersedia.');
                        return;
                    }
                    const gj = L.geoJSON(body.geojson, {
                        style: { color: '#0054a6', weight: 3, opacity: 0.9, fillColor: '#206bc4', fillOpacity: 0.15 }
                    }).addTo(layerBatas);
                    try { map.fitBounds(gj.getBounds(), { padding: [30, 30] }); } catch (e) { /* ignore */ }
                    setText(StatusPeta, '');
                })
                .catch(() => setText(StatusPeta, 'Batas wilayah tidak dapat dimuat.'));
        }

        function fitToContent() {
            const pts = [];
            layerTitik.eachLayer(l => pts.push(l.getLatLng()));
            if (layerBatas.getLayers().length > 0) {
                layerBatas.eachLayer(l => {
                    try { l.eachLayer(ll => pts.push(ll.getLatLng())); } catch (e) { /* ignore */ }
                });
            }
            if (pts.length === 0) return;
            const bounds = L.latLngBounds(pts);
            if (bounds.isValid()) map.fitBounds(bounds, { padding: [40, 40] });
        }

        SelSubSls.addEventListener('change', () => {
            idWilayahAktif = SelSubSls.value;
            halamanTitik = 1;
            const opt = SelSubSls.options[SelSubSls.selectedIndex];
            const nm  = opt ? opt.dataset.nmsls : '';
            const kd  = opt ? opt.dataset.kdsubsls : '';
            setText(InfoSubSls, idWilayahAktif ? (kd ? `[${kd}] ${nm || idWilayahAktif}` : idWilayahAktif) : 'Pilih sub SLS untuk mulai menampilkan peta.');
            muatBatas();
            muatTitik();
            // Pastikan link ekspor mengikuti pilihan sub SLS saat berubah.
            syncExportLinks();
        });

        // ====== T6: link unduhan ekspor ======
        const BtnExportCsv       = document.getElementById('btn-export-csv');
        const BtnExportGeojson   = document.getElementById('btn-export-geojson');
        const BtnExportBoundary  = document.getElementById('btn-export-boundary');
        function syncExportLinks() {
            const qs = idWilayahAktif ? ('?id_wilayah=' + encodeURIComponent(idWilayahAktif)) : '';
            if (BtnExportCsv)      BtnExportCsv.href      = BASE + '/titik-bangunan/export-csv' + qs;
            if (BtnExportGeojson)  BtnExportGeojson.href  = BASE + '/titik-bangunan/export-geojson' + qs;
            // Batas SLS hanya tersedia bila id_wilayah dipilih.
            if (BtnExportBoundary) {
                BtnExportBoundary.href = BASE + '/titik-bangunan/export-boundary?id_wilayah=' + encodeURIComponent(idWilayahAktif);
                BtnExportBoundary.classList.toggle('disabled', !idWilayahAktif);
            }
        }
        syncExportLinks();

        if (BOLEH_KELOLA && BtnTambah) BtnTambah.addEventListener('click', () => {
            modeTambahAktif = !modeTambahAktif;
            BtnTambah.dataset.mode = modeTambahAktif ? 'on' : 'off';
            BtnTambah.innerHTML = modeTambahAktif
                ? 'Mode Tambah: ON — ketuk peta'
                : 'Mode Tambah: OFF';
            setText(StatusPeta, modeTambahAktif
                ? 'Mode tambah aktif. Ketuk peta untuk meletakkan titik sementara.'
                : 'Mode tambah dimatikan.');
        });

        // Refresh manual + auto-poll (T5: PML/Koseka pantau)
        if (BtnSegarkan) BtnSegarkan.addEventListener('click', muatTitik);
        const POLL_MS    = 20000;
        let   pollPaused = false;
        let   pollTimer  = setInterval(() => {
            if (pollPaused) return;
            if (!idWilayahAktif) return;
            if (modalEl && modalEl.classList.contains('show')) return;
            muatTitik();
        }, POLL_MS);

        BtnLokasi.addEventListener('click', () => {
            if (!navigator.geolocation) {
                setText(StatusLokasi, 'Geolocation tidak didukung browser ini.');
                return;
            }
            BtnLokasi.disabled = true;
            setText(StatusLokasi, 'Mengambil lokasi...');
            navigator.geolocation.getCurrentPosition(pos => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const acc = pos.coords.accuracy;
                layerPengguna.clearLayers();
                L.circle([lat, lng], { radius: acc, color: '#206bc4', fillColor: '#206bc4', fillOpacity: 0.15 }).addTo(layerPengguna);
                L.circleMarker([lat, lng], {
                    radius: 8, color: '#ffffff', weight: 2, fillColor: '#d63939', fillOpacity: 1
                }).bindPopup('Lokasi Anda Saat Ini').addTo(layerPengguna);
                map.setView([lat, lng], 18);
                setText(StatusLokasi, 'Lokasi Anda (akurasi ~' + Math.round(acc) + ' m). Patokan saja — tidak otomatis menyimpan titik.');
                BtnLokasi.disabled = false;
            }, err => {
                setText(StatusLokasi, 'Gagal mengambil lokasi: ' + (err.message || 'ditolak.'));
                BtnLokasi.disabled = false;
            }, { enableHighAccuracy: true, timeout: 15000 });
        });

        map.on('click', (e) => {
            if (!BOLEH_KELOLA || !modeTambahAktif) return;
            if (!idWilayahAktif) {
                setText(StatusPeta, 'Pilih sub SLS dulu.');
                modeTambahAktif = false;
                if (BtnTambah) {
                    BtnTambah.dataset.mode = 'off';
                    BtnTambah.innerHTML = 'Mode Tambah: OFF';
                }
                return;
            }
            if (markerBaru) layerTitik.removeLayer(markerBaru);
            markerBaru = L.marker(e.latlng, { draggable: true }).addTo(layerTitik);
            bukaModalBaru(markerBaru);
        });

        // ===== Modal tambah / edit =====
        // Bootstrap baru tersedia setelah tabler.min.js dimuat oleh layout.
        // Buat modal lazily supaya script aman walau dieksekusi sebelum bootstrap.
        const modalEl    = document.getElementById('modalTitik');
        let _modal       = null;
        const getModal   = () => _modal || (_modal = new bootstrap.Modal(modalEl));
        const idInput    = document.getElementById('t-id');
        const noInput    = document.getElementById('t-no');
        const krtInput   = document.getElementById('t-krt');
        const latInput   = document.getElementById('t-lat');
        const lngInput   = document.getElementById('t-lng');
        const errBox     = document.getElementById('modal-error');
        const btnHapus   = document.getElementById('btn-hapus-titik');
        const formTitik  = document.getElementById('form-titik');
        const titleEl    = document.getElementById('modalTitikLabel');

        function bukaModalBaru(marker) {
            titleEl.textContent = 'Tambah Titik Bangunan';
            idInput.value = '';
            noInput.value = '';
            krtInput.value = '';
            latInput.value = marker.getLatLng().lat.toFixed(7);
            lngInput.value = marker.getLatLng().lng.toFixed(7);
            btnHapus.style.display = 'none';
            errBox.style.display = 'none';
            getModal().show();
            marker.on('dragend', () => {
                latInput.value = marker.getLatLng().lat.toFixed(7);
                lngInput.value = marker.getLatLng().lng.toFixed(7);
            });
        }

        function bukaModalEdit(p) {
            titleEl.textContent = 'Edit Titik Bangunan';
            idInput.value = p.id;
            noInput.value = p.no_bangunan;
            krtInput.value = p.nama_krt;
            latInput.value = p.latitude;
            lngInput.value = p.longitude;
            btnHapus.style.display = BOLEH_KELOLA ? 'inline-block' : 'none';
            errBox.style.display = 'none';
            getModal().show();
        }

        function simpanGeser(p, marker) {
            const fd = new FormData();
            fd.append('latitude', marker.getLatLng().lat.toFixed(7));
            fd.append('longitude', marker.getLatLng().lng.toFixed(7));
            fd.append('sumber_koordinat', 'geser');
            fetchJson(BASE + '/titik-bangunan/update/' + encodeURIComponent(p.id), { method: 'POST', body: fd })
                .then(({ ok, body }) => {
                    if (!ok || !body.success) {
                        alert(body.message || 'Gagal menyimpan posisi.');
                        muatTitik();
                    }
                });
        }

        formTitik.addEventListener('submit', (ev) => {
            ev.preventDefault();
            errBox.style.display = 'none';
            const id = idInput.value;
            const fd = new FormData();
            fd.append('id_wilayah', idWilayahAktif);
            fd.append('no_bangunan', noInput.value.trim());
            fd.append('nama_krt', krtInput.value.trim());
            if (markerBaru && !id) {
                fd.append('latitude', markerBaru.getLatLng().lat.toFixed(7));
                fd.append('longitude', markerBaru.getLatLng().lng.toFixed(7));
                fd.append('sumber_koordinat', 'gps');
            } else if (id) {
                fd.append('latitude', latInput.value);
                fd.append('longitude', lngInput.value);
                fd.append('sumber_koordinat', 'geser');
            }

            const url = id
                ? BASE + '/titik-bangunan/update/' + encodeURIComponent(id)
                : BASE + '/titik-bangunan/store';

            fetchJson(url, { method: 'POST', body: fd })
                .then(({ ok, body }) => {
                    if (!ok || !body.success) {
                        errBox.textContent = body.message || 'Gagal menyimpan.';
                        errBox.style.display = 'block';
                        return;
                    }
                    getModal().hide();
                    if (markerBaru) { layerTitik.removeLayer(markerBaru); markerBaru = null; }
                    muatTitik();
                });
        });

        if (BOLEH_KELOLA && btnHapus) btnHapus.addEventListener('click', () => {
            const id = idInput.value;
            if (!id) return;
            if (!confirm('Hapus titik ini?')) return;
            fetchJson(BASE + '/titik-bangunan/delete/' + encodeURIComponent(id), { method: 'POST' })
                .then(({ ok, body }) => {
                    if (!ok || !body.success) {
                        errBox.textContent = body.message || 'Gagal menghapus.';
                        errBox.style.display = 'block';
                        return;
                    }
                    getModal().hide();
                    muatTitik();
                });
        });

        // Invalidate ukuran peta setelah tampil (mobile rotation fix).
        setTimeout(() => map.invalidateSize(), 300);

        // ====== T6c: Ekspor gambar mengikuti template QGIS PETA WSS ======
        const BtnExportJpg   = document.getElementById('btn-export-jpg');
        const BtnExportPng2x = document.getElementById('btn-export-png2x');
        const SelExportTile  = document.getElementById('sel-export-tile');
        const StatusExport   = document.getElementById('status-ekspor');
        const NAMA_KEGIATAN  = <?= json_encode($namaKegiatan ?? '') ?>;
        const NAMA_PETUGAS   = <?= json_encode($namaUser ?? '') ?>;
        const PROVINSI       = <?= json_encode('[13] SUMATERA BARAT') ?>;
        const LOGO_URL       = <?= json_encode(base_url('img/bps.svg')) ?>;

        // Skala mm->px: sisi pendek A4 297 mm jadi 2339 px, sisi panjang 420 mm jadi ~3309 px.
        const PAGE_S = 2339 / 297;
        function mm(v) { return v * PAGE_S; }
        function pxRound(v) { return Math.round(v); }

        function setExportStatus(msg, kind = '') {
            if (!StatusExport) return;
            StatusExport.textContent = msg;
            StatusExport.classList.remove('is-error', 'is-ok');
            if (kind === 'error') StatusExport.classList.add('is-error');
            if (kind === 'ok')    StatusExport.classList.add('is-ok');
        }
        function loadTileImage(url) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload  = () => resolve(img);
                img.onerror = () => reject(new Error('CORS / gagal memuat tile: ' + url));
                img.src = url;
            });
        }
        function loadLogoImage() {
            return new Promise(resolve => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload  = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = LOGO_URL;
            });
        }
        function xyFromLngLat(lng, lat, z) {
            const x = ((lng + 180) / 360) * (1 << z);
            const r = lat * Math.PI / 180;
            const y = (0.5 - Math.log((1 + Math.sin(r)) / (1 - Math.sin(r))) / (4 * Math.PI)) * (1 << z);
            return [x, y];
        }
        function tileUrlPattern(src, z, x, y) {
            if (src === 'osm') return `https://tile.openstreetmap.org/${z}/${x}/${y}.png`;
            return `https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/${z}/${y}/${x}`;
        }
        function padBoundsAspect(b, aspect) {
            const sw = b.getSouthWest(), ne = b.getNorthEast();
            const midLat = (sw.lat + ne.lat) / 2;
            const midLng = (sw.lng + ne.lng) / 2;
            const latSpan = ne.lat - sw.lat;
            const lngSpan = ne.lng - sw.lng;
            const cur = lngSpan / latSpan || 1;
            let nLat = latSpan, nLng = lngSpan;
            if (cur > aspect) nLat = lngSpan / aspect; else nLng = latSpan * aspect;
            return L.latLngBounds([midLat - nLat/2, midLng - nLng/2], [midLat + nLat/2, midLng + nLng/2]);
        }
        function pickZoomMap(b, mapWPx, mapHPx, startZ) {
            let z = startZ;
            for (let i = 0; i < 8; i++) {
                const sx = xyFromLngLat(b.getWest(),  b.getNorth(), z);
                const ex = xyFromLngLat(b.getEast(),  b.getSouth(), z);
                const w = Math.abs(ex[0] - sx[0]) * 256;
                const h = Math.abs(ex[1] - sx[1]) * 256;
                if ((w <= mapWPx * 1.02 && h <= mapHPx * 1.02) || z === 0) return z;
                z--;
            }
            return z;
        }
        // Gambar SEMUA ring: outline per polygon (outer ring), lalu isi semua gabungan
        // dengan evenodd agar hole SLS tetap transparan di atas tile basemap.
        function drawGeometry(geom, ctx, wRef, hRef, z) {
            if (!geom) return;
            const polys = (geom.type === 'Polygon')
                ? [geom.coordinates]
                : (geom.type === 'MultiPolygon')
                    ? geom.coordinates
                    : null;
            if (!polys) return;

            // Stroke outer ring tiap polygon supaya outline tetap terlihat utuh.
            polys.forEach(poly => {
                const outer = poly && poly[0];
                if (!outer || !outer.length) return;
                ctx.beginPath();
                outer.forEach((c, i) => {
                    const [x, y] = xyFromLngLat(c[0], c[1], z);
                    const px = (x - wRef) * 256;
                    const py = (y - hRef) * 256;
                    if (i === 0) ctx.moveTo(px, py); else ctx.lineTo(px, py);
                });
                ctx.closePath();
                ctx.stroke();
            });

            // Gabungkan semua ring untuk fill dengan evenodd (outer terisi, hole kosong).
            ctx.beginPath();
            polys.forEach(poly => {
                poly.forEach(ring => {
                    if (!ring || !ring.length) return;
                    ring.forEach((c, i) => {
                        const [x, y] = xyFromLngLat(c[0], c[1], z);
                        const px = (x - wRef) * 256;
                        const py = (y - hRef) * 256;
                        if (i === 0) ctx.moveTo(px, py); else ctx.lineTo(px, py);
                    });
                    ctx.closePath();
                });
            });
            ctx.fill('evenodd');
        }
        async function fetchBoundaryJson() {
            if (!idWilayahAktif) return null;
            try {
                const r = await fetch(BASE + '/titik-bangunan/boundary?id_wilayah=' + encodeURIComponent(idWilayahAktif), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const j = await r.json();
                if (j && j.success && j.geojson) return j.geojson;
            } catch (e) { /* ignore */ }
            return null;
        }
        function drawWrappedText(ctx, text, x, y, maxW, lh) {
            const lines = String(text || '').split(/\r?\n/);
            for (const line of lines) {
                if (!line) { y += lh; continue; }
                const words = line.split(' ');
                let cur = '';
                for (const w of words) {
                    const test = cur ? cur + ' ' + w : w;
                    if (ctx.measureText(test).width > maxW && cur) {
                        ctx.fillText(cur, x, y);
                        y += lh;
                        cur = w;
                    } else {
                        cur = test;
                    }
                }
                if (cur) { ctx.fillText(cur, x, y); y += lh; }
            }
        }
        function selectedSubSls() {
            const opt = SelSubSls.options[SelSubSls.selectedIndex];
            if (!opt || opt.value === '') return null;
            return {
                value:     opt.value,
                kd_subsls: opt.dataset.kdsubsls || opt.value,
                nm_sls:    opt.dataset.nmsls || '',
                kd_kab:    opt.dataset.kdkab || '',
                nm_kab:    opt.dataset.nmkab || '',
                kd_kec:    opt.dataset.kdkec || '',
                nm_kec:    opt.dataset.nmkec || '',
                kd_des:    opt.dataset.kddes || '',
                nm_des:    opt.dataset.nmdes || '',
            };
        }
        function lowerKab(nm) {
            nm = String(nm || '').trim();
            if (!nm) return '';
            return /^(kota|kabupaten|provinsi)\s/i.test(nm) ? nm : ('Kabupaten ' + nm);
        }

        // === Layout: orientasi + posisi setiap blok di kertas A4 ===
        function layoutPortrait() {
            const Wmm = 297, Hmm = 420;
            return {
                orient: 'portrait', Wmm, Hmm,
                header: { titleX: 109, titleY: 8.5, frameW: 78.68, frameH: 9.33, marginRight: 8 },
                map: { x: 9.839, y: 15, w: 278, h: 315 },
                legend: { orient: 'bottom' },
                bottom: {
                    admin:    { lblX: 44, valX: 53, y0: 344, dy: 13, font: 2.6 },
                    kegiatan: { lblX: 220.5, valX: 257, y0: 345, font: 2.7 },
                    logo:     { y: 375, h: 18, ratio: 68/51 },
                    bpsTitle: { font: 3.2 },
                    north:    { x: 21, y: 400, s: 14, font: 2.6 },
                    scale:    { txtX: 53, txtY: 397, font: 3, bx: 56, by: 404, segW: 10, segH: 2.5 },
                    keter:    { x: 247, y: 402, w: 78.83, h: 28.5, font: 2.6 },
                    titleFont: 4.5,
                    frameText: 3.1,
                },
            };
        }
        function layoutLandscape() {
            const Wmm = 420, Hmm = 297;
            const legendW = 96, gap = 5;
            const mapW = Wmm - 9.839 * 2 - legendW - gap;
            return {
                orient: 'landscape', Wmm, Hmm,
                header: { titleX: 109, titleY: 8.5, frameW: 78.68, frameH: 9.33, marginRight: 8 },
                map: { x: 9.839, y: 15, w: mapW, h: 190 },
                legend: { orient: 'right', x: Wmm - 9.839 - legendW, y: 15, w: legendW, h: 190 },
                bottom: {
                    admin:    { lblX: 9.839, valX: 30, y0: 220, dy: 11, font: 2.6 },
                    kegiatan: { lblX: 145, valX: 175, y0: 220, font: 2.7 },
                    logo:     { y: 219, h: 16, ratio: 68/51 },
                    bpsTitle: { font: 2.8 },
                    north:    { x: 9.839, y: 270, s: 12, font: 2.4 },
                    scale:    { txtX: 28, txtY: 268, font: 2.6, bx: 31, by: 274, segW: 8, segH: 2 },
                    keter:    { x: 245, y: 220, w: Wmm - 245 - 9.839, h: 67, font: 2.6 },
                    titleFont: 4.5,
                    frameText: 3.1,
                },
            };
        }
        function chooseLayout(bounds) {
            if (!bounds) return layoutPortrait();
            const w = bounds.getEast() - bounds.getWest();
            const h = bounds.getNorth() - bounds.getSouth();
            const midLat = (bounds.getNorth() + bounds.getSouth()) / 2;
            const wMeters = w * 111320 * Math.cos(midLat * Math.PI / 180);
            const hMeters = h * 110540;
            return wMeters > hMeters ? layoutLandscape() : layoutPortrait();
        }
        function fitFontPx(ctx, text, maxSize, minSize, maxWidthPx, italic) {
            let sz = maxSize;
            for (let i = 0; i < 12; i++) {
                ctx.font = (italic ? 'italic ' : '') + sz + 'px Arial, sans-serif';
                if (ctx.measureText(text).width <= maxWidthPx || sz <= minSize) return sz;
                sz -= 0.4;
            }
            return sz;
        }

        // === Drawing per-bagian, semua patokan mm ===
        function drawHeader(ctx, layout, sls) {
            const h = layout.header;
            const frameX = layout.Wmm - h.frameW - h.marginRight;
            ctx.fillStyle = '#111'; ctx.textBaseline = 'top';
            const judul = 'PETA WSS : ' + (sls ? (sls.nm_sls || sls.kd_subsls || sls.value) : '') + ' - ' + (sls ? (sls.kd_subsls || sls.value) : '');
            const maxWpx = (frameX - h.titleX - 4) * PAGE_S;
            const sz = fitFontPx(ctx, judul.trim(), mm(layout.bottom.titleFont), mm(3), maxWpx, false);
            ctx.font = 'bold ' + sz + 'px "Segoe UI", Arial, sans-serif';
            ctx.fillText(judul.trim(), mm(h.titleX), mm(h.titleY));
            ctx.strokeStyle = '#000'; ctx.lineWidth = 0.8;
            ctx.strokeRect(mm(frameX), mm(h.titleY), mm(h.frameW), mm(h.frameH));
            ctx.font = 'bold ' + mm(layout.bottom.frameText) + 'px "Segoe UI", sans-serif';
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText(sls ? (sls.value || sls.kd_subsls || '') : '', mm(frameX + h.frameW / 2), mm(h.titleY + h.frameH / 2));
            ctx.textAlign = 'left'; ctx.textBaseline = 'top';
        }
        function drawLegend(ctx, layout) {
            ctx.save();
            ctx.fillStyle = '#111';
            if (layout.legend.orient === 'bottom') {
                // Potret: legenda dua kolom di bawah peta (koordinat tetap seperti template).
                ctx.font = 'bold ' + Math.round(mm(3.4)) + 'px sans-serif';
                ctx.fillText('LEGENDA', mm(122), mm(341.5));
                ctx.font = 'bold ' + Math.round(mm(2.7)) + 'px sans-serif';
                ctx.fillText('Batas Wilayah Kerja Statistik', mm(122), mm(346));
                ctx.font = mm(2.5) + 'px sans-serif';
                const items = [
                    { x: 100,   y: 351, label: ': Batas Provinsi *)',        dash: [6,3], stroke: '#cc1f1f' },
                    { x: 100,   y: 357, label: ': Batas Kabupaten/Kota *)',  dash: [4,2], stroke: '#cc1f1f' },
                    { x: 100,   y: 363, label: ': Batas Kecamatan *)',       dash: [2,2], stroke: '#cc1f1f' },
                    { x: 147.5, y: 351, label: ': Batas Desa/Kelurahan *)', dash: [1,1], stroke: '#cc1f1f' },
                    { x: 147.5, y: 357, label: ': Batas SLS/Sub SLS *',     dash: [],   stroke: '#0054a6' },
                    { x: 147.5, y: 363, label: ': Batas Blok Sensus',       dash: [1,2], stroke: '#0054a6' },
                ];
                ctx.lineWidth = 0.6;
                items.forEach(it => {
                    ctx.setLineDash(it.dash);
                    ctx.strokeStyle = it.stroke;
                    ctx.beginPath();
                    ctx.moveTo(mm(it.x), mm(it.y));
                    ctx.lineTo(mm(it.x + 9.114), mm(it.y));
                    ctx.stroke();
                    ctx.fillStyle = '#111';
                    ctx.fillText(it.label, mm(it.x + 11), mm(it.y) - mm(0.8));
                });
                ctx.setLineDash([]);
                ctx.beginPath();
                ctx.arc(mm(102), mm(370), mm(1.8), 0, 2*Math.PI);
                ctx.fillStyle = '#d63939'; ctx.fill();
                ctx.strokeStyle = '#fff'; ctx.lineWidth = 0.4; ctx.stroke();
                ctx.fillStyle = '#111';
                ctx.fillText(': Titik Bangunan', mm(106), mm(369.5));
                ctx.fillStyle = '#0054a6';
                ctx.fillRect(mm(148), mm(369), mm(1.5), mm(1.5));
                ctx.fillStyle = '#111';
                ctx.fillText(': Landmark Batas SLS', mm(151), mm(369.5));
            } else {
                // Landscape: legenda satu kolom di kanan peta.
                const rx = mm(layout.legend.x + 2);
                let y = layout.legend.y + 6;
                ctx.font = 'bold ' + Math.round(mm(3.2)) + 'px sans-serif';
                ctx.textBaseline = 'top';
                ctx.fillText('LEGENDA', rx, mm(y));
                y += 5;
                ctx.font = 'bold ' + Math.round(mm(2.5)) + 'px sans-serif';
                ctx.fillText('Batas Wilayah Kerja Statistik', rx, mm(y));
                y += 5.5;
                ctx.font = mm(2.3) + 'px sans-serif';
                const items = [
                    { label: 'Batas Provinsi *)',         dash: [6,3], stroke: '#cc1f1f' },
                    { label: 'Batas Kabupaten/Kota *)', dash: [4,2], stroke: '#cc1f1f' },
                    { label: 'Batas Kecamatan *)',        dash: [2,2], stroke: '#cc1f1f' },
                    { label: 'Batas Desa/Kelurahan *)', dash: [1,1], stroke: '#cc1f1f' },
                    { label: 'Batas SLS/Sub SLS *',       dash: [],   stroke: '#0054a6' },
                    { label: 'Batas Blok Sensus',         dash: [1,2], stroke: '#0054a6' },
                ];
                ctx.lineWidth = 0.6;
                items.forEach(it => {
                    y += 4.5;
                    ctx.setLineDash(it.dash); ctx.strokeStyle = it.stroke;
                    ctx.beginPath();
                    ctx.moveTo(rx, mm(y));
                    ctx.lineTo(rx + mm(layout.legend.w - 6), mm(y));
                    ctx.stroke();
                    ctx.setLineDash([]);
                    ctx.fillStyle = '#111';
                    ctx.fillText(': ' + it.label, rx + mm(0.6), mm(y - 0.7));
                });
                y += 5;
                ctx.beginPath();
                ctx.arc(rx + mm(1.5), mm(y), mm(1.6), 0, 2*Math.PI);
                ctx.fillStyle = '#d63939'; ctx.fill();
                ctx.strokeStyle = '#fff'; ctx.lineWidth = 0.4; ctx.stroke();
                ctx.fillStyle = '#111'; ctx.fillText(': Titik Bangunan', rx + mm(4.5), mm(y - 0.7));
                y += 4.5;
                ctx.fillStyle = '#0054a6';
                ctx.fillRect(rx + mm(1), mm(y - 1), mm(1.4), mm(1.4));
                ctx.fillStyle = '#111'; ctx.fillText(': Landmark Batas SLS', rx + mm(4.5), mm(y - 0.7));
            }
            ctx.restore();
        }
        function drawAdmin(ctx, layout, sls) {
            const a = layout.bottom.admin;
            ctx.fillStyle = '#111';
            ctx.font = mm(a.font) + 'px sans-serif';
            ctx.textBaseline = 'top';
            ctx.fillText('Provinsi :',         mm(a.lblX), mm(a.y0));
            ctx.fillText(PROVINSI,             mm(a.valX), mm(a.y0 + 4));
            ctx.fillText('Kabupaten/Kota :', mm(a.lblX), mm(a.y0 + a.dy));
            ctx.fillText(sls ? ('[' + sls.kd_kab + '] ' + sls.nm_kab) : '', mm(a.valX), mm(a.y0 + a.dy + 4));
            ctx.fillText('Kecamatan :',        mm(a.lblX), mm(a.y0 + a.dy * 2));
            ctx.fillText(sls ? ('[' + sls.kd_kec + '] ' + sls.nm_kec) : '', mm(a.valX), mm(a.y0 + a.dy * 2 + 4));
            ctx.fillText('Desa/Kelurahan :', mm(a.lblX), mm(a.y0 + a.dy * 3));
            ctx.fillText(sls ? ('[' + sls.kd_des + '] ' + sls.nm_des) : '', mm(a.valX), mm(a.y0 + a.dy * 3 + 4));
        }
        function drawKegiatan(ctx, layout) {
            const k = layout.bottom.kegiatan;
            ctx.fillStyle = '#111';
            ctx.font = mm(k.font) + 'px sans-serif';
            ctx.textBaseline = 'top';
            ctx.fillText('Nama Kegiatan', mm(k.lblX), mm(k.y0));
            ctx.fillText(NAMA_KEGIATAN || '—', mm(k.valX), mm(k.y0));
            ctx.fillText('Tahun/Periode', mm(k.lblX), mm(k.y0 + 8));
            ctx.fillText(String(new Date().getFullYear()), mm(k.valX), mm(k.y0 + 8));
            ctx.fillText('Nama Petugas',  mm(k.lblX), mm(k.y0 + 16));
            ctx.fillText(NAMA_PETUGAS  || '—', mm(k.valX), mm(k.y0 + 16));
        }
        function drawLogoBlock(ctx, layout, kabNama, logoImg) {
            const lb = layout.bottom.logo;
            const bt = layout.bottom.bpsTitle;
            const h = lb.h;
            const w = h * lb.ratio;
            const rightMargin = 8;
            const x = layout.Wmm - rightMargin - w;
            const y = lb.y;
            if (logoImg) {
                try { ctx.drawImage(logoImg, mm(x), mm(y), mm(w), mm(h)); } catch (e) {}
            }
            ctx.strokeStyle = '#000'; ctx.lineWidth = 0.6;
            ctx.strokeRect(mm(x), mm(y), mm(w), mm(h));
            if (!logoImg) {
                ctx.fillStyle = '#111'; ctx.font = mm(2.6) + 'px sans-serif';
                ctx.textBaseline = 'top';
                ctx.fillText('BADAN PUSAT STATISTIK', mm(x + 1), mm(y + 4));
                ctx.fillText('Logo tidak dimuat',   mm(x + 1), mm(y + 9));
            }
            // Judul BPS tepat di sebelah kiri logo, dua baris italic Arial.
            const line1 = 'Badan Pusat Statistik';
            const line2 = lowerKab(kabNama);
            const maxWpx = (x - rightMargin - 4) * PAGE_S;
            const sz1 = line2 ? fitFontPx(ctx, line1, mm(bt.font), mm(1.8), maxWpx, true) : mm(bt.font);
            const sz2 = line2 ? fitFontPx(ctx, line2, mm(bt.font), mm(1.8), maxWpx, true) : mm(bt.font);
            const cx = mm(x - 2);
            ctx.fillStyle = '#111';
            ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
            ctx.font = 'italic ' + sz1 + 'px Arial, sans-serif';
            ctx.fillText(line1, cx, mm(y + h / 2 - 3.5));
            if (line2) {
                ctx.font = 'italic ' + sz2 + 'px Arial, sans-serif';
                ctx.fillText(line2, cx, mm(y + h / 2 + 3.5));
            }
            ctx.textAlign = 'left'; ctx.textBaseline = 'top';
        }
        function drawNorthArrow(ctx, layout) {
            const n = layout.bottom.north;
            const s = n.s;
            ctx.save();
            ctx.translate(mm(n.x + s / 2), mm(n.y + s / 2));
            ctx.beginPath();
            ctx.moveTo(0, -s / 2 + 0.3);
            ctx.lineTo(s / 3, s / 3);
            ctx.lineTo(-s / 3, s / 3);
            ctx.closePath();
            ctx.fillStyle = '#111'; ctx.fill();
            ctx.fillRect(-0.3, s / 3, 0.6, s / 4);
            ctx.restore();
            ctx.fillStyle = '#111';
            ctx.textBaseline = 'top';
            ctx.font = 'bold ' + mm(n.font) + 'px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('U', mm(n.x + s / 2), mm(n.y + s + n.font * 0.5));
            ctx.textAlign = 'left';
        }
        function drawScale(ctx, layout, latMid, z) {
            const sc = layout.bottom.scale;
            const mpp = 156543.03392 * Math.cos(latMid * Math.PI / 180) / Math.pow(2, z);
            const N = Math.round((mpp * 200) / 0.0254);
            ctx.fillStyle = '#111';
            ctx.textBaseline = 'top';
            ctx.font = 'bold ' + mm(sc.font) + 'px sans-serif';
            ctx.fillText('SKALA 1:' + N.toLocaleString('id-ID'), mm(sc.txtX), mm(sc.txtY));
            ctx.lineWidth = 0.4; ctx.strokeStyle = '#111';
            const bx = mm(sc.bx), by = mm(sc.by), segW = mm(sc.segW), segH = mm(sc.segH);
            const segs = layout.orient === 'landscape' ? 4 : 4;
            for (let i = 0; i < segs; i++) {
                ctx.fillStyle = (i % 2 === 0) ? '#111' : '#fff';
                ctx.fillRect(bx + i * segW, by, segW, segH);
                ctx.strokeRect(bx + i * segW, by, segW, segH);
            }
        }
        function drawKeterangan(ctx, layout, tileSrcLabel, pointCount) {
            const k = layout.bottom.keter;
            ctx.strokeStyle = '#000'; ctx.lineWidth = 0.6;
            ctx.strokeRect(mm(k.x), mm(k.y), mm(k.w), mm(k.h));
            ctx.fillStyle = '#111';
            ctx.font = mm(k.font) + 'px sans-serif';
            ctx.textBaseline = 'top';
            const text =
                'KETERANGAN :\n*) Batas indikatif untuk kepentingan sensus dan survei BPS\n\nSUMBER :\n1. Peta Wilayah Kerja Statistik 2025 (BPS)\n2. Tile ekspor (browser): ' + tileSrcLabel +
                '\n\nAngka pada titik = No. Bangunan (' + pointCount + ' titik).';
            drawWrappedText(ctx, text, mm(k.x + 2), mm(k.y + 2), mm(k.w - 4), mm(3.2));
        }

        async function exportImage(format) {
            const tileSrc = (SelExportTile && SelExportTile.value) || 'esri';

            // 1. Kumpulkan titik (dari cache, skip marker Mode Tambah).
            const points = [];
            cacheTitik.forEach(({ marker, data }) => {
                const ll = marker.getLatLng();
                points.push({ lat: ll.lat, lng: ll.lng, no: data.no_bangunan });
            });

            // 2. Bbox dasar: boundary -> titik -> viewport.
            let baseBbox = null;
            layerBatas.eachLayer(group => {
                try {
                    group.eachLayer(sub => {
                        const b = sub.getBounds && sub.getBounds();
                        if (b && b.isValid()) baseBbox = baseBbox ? baseBbox.extend(b) : b;
                    });
                } catch (e) {}
            });
            if (!baseBbox && points.length) {
                baseBbox = L.latLngBounds([points[0].lat, points[0].lng], [points[0].lat, points[0].lng]);
                points.forEach(p => baseBbox.extend([p.lat, p.lng]));
            }
            if (!baseBbox) {
                const c = map.getCenter();
                baseBbox = L.latLngBounds([c.lat - 0.005, c.lng - 0.005], [c.lat + 0.005, c.lng + 0.005]);
            }

            // 3. Tentukan orientasi dari panjang vs tinggi extent (meter).
            const layout = chooseLayout(baseBbox);

            // 4. Pad 8% lalu pad ke aspect kotak peta.
            const sw0 = baseBbox.getSouthWest(), ne0 = baseBbox.getNorthEast();
            const padBbox = L.latLngBounds(
                [sw0.lat - (ne0.lat - sw0.lat) * 0.08, sw0.lng - (ne0.lng - sw0.lng) * 0.08],
                [ne0.lat + (ne0.lat - sw0.lat) * 0.08, ne0.lng + (ne0.lng - sw0.lng) * 0.08]
            );
            const mapWPx = mm(layout.map.w), mapHPx = mm(layout.map.h);
            const aspectMap = mapWPx / mapHPx;
            const mapBbox = padBoundsAspect(padBbox, aspectMap);

            // 5. Zoom: turun dari zoom peta hingga muat & tile count <= 256.
            let z = Math.round(map.getZoom() || 13);
            for (let i = 0; i < 12; i++) {
                z = pickZoomMap(mapBbox, mapWPx, mapHPx, z);
                const [w0, h0] = xyFromLngLat(mapBbox.getWest(),  mapBbox.getNorth(), z);
                const [e0, s0] = xyFromLngLat(mapBbox.getEast(),  mapBbox.getSouth(), z);
                const tx = Math.ceil(Math.abs(e0 - w0));
                const ty = Math.ceil(Math.abs(s0 - h0));
                if (tx * ty <= 256 || z === 0) break;
                z--;
            }
            const [wx0, wy0] = xyFromLngLat(mapBbox.getWest(), mapBbox.getNorth(), z);
            const [ex0, ey0] = xyFromLngLat(mapBbox.getEast(), mapBbox.getSouth(), z);
            const xMin = Math.floor(Math.min(wx0, ex0));
            const xMax = Math.floor(Math.max(wx0, ex0));
            const yMin = Math.floor(Math.min(wy0, ey0));
            const yMax = Math.floor(Math.max(wy0, ey0));

            setExportStatus(`Menyusun tile ${tileSrc} (zoom ${z}, ${layout.orient})...`);

            // 6. Tile canvas.
            const tileCanvas = document.createElement('canvas');
            const cTW = (xMax - xMin + 1) * 256;
            const cTH = (yMax - yMin + 1) * 256;
            tileCanvas.width  = cTW;
            tileCanvas.height = cTH;
            const tctx = tileCanvas.getContext('2d');
            tctx.fillStyle = '#dfe5ec'; tctx.fillRect(0, 0, cTW, cTH);

            const total = (xMax - xMin + 1) * (yMax - yMin + 1);
            let done = 0, corFail = 0;
            for (let xt = xMin; xt <= xMax; xt++) {
                for (let yt = yMin; yt <= yMax; yt++) {
                    try {
                        const img = await loadTileImage(tileUrlPattern(tileSrc, z, xt, yt));
                        tctx.drawImage(img, (xt - xMin) * 256, (yt - yMin) * 256);
                    } catch (e) {
                        corFail++;
                        tctx.fillStyle = '#e5e7eb';
                        tctx.fillRect((xt - xMin) * 256, (yt - yMin) * 256, 256, 256);
                    }
                    done++;
                    setExportStatus(`Memuat tile ${tileSrc}… ${done}/${total}`);
                    if (done % 4 === 0) await new Promise(r => setTimeout(r, 0));
                }
            }

            // 7. Gambar batas SLS (semua ring + isi evenodd), di atas tile sebelum titik.
            setExportStatus('Menggambar batas SLS...');
            const boundary = await fetchBoundaryJson();
            if (boundary) {
                tctx.strokeStyle = '#0054a6';
                tctx.fillStyle = 'rgba(32,107,196,0.12)';
                tctx.lineWidth = Math.max(2, cTW / 800);
                drawGeometry(boundary.geometry || boundary, tctx, xMin, yMin, z);
                tctx.fill();
                tctx.stroke();
            }

            // 8. Gambar titik + label nomor bangunan (langsung angka, font lebih kecil).
            setExportStatus('Menggambar titik + nomor bangunan...');
            const radius = Math.max(4, Math.min(10, cTW / 480));
            const stroke = Math.max(1, cTW / 800);
            const labelSize = Math.max(11, Math.min(18, cTW / 110));
            const labelHalo = Math.max(2, cTW / 500);
            tctx.font = 'bold ' + labelSize + 'px "Segoe UI", sans-serif';
            tctx.textBaseline = 'middle';
            points.forEach(p => {
                const [x, y] = xyFromLngLat(p.lng, p.lat, z);
                const px = (x - xMin) * 256;
                const py = (y - yMin) * 256;
                tctx.beginPath();
                tctx.arc(px, py, radius, 0, 2 * Math.PI);
                tctx.fillStyle = '#d63939'; tctx.fill();
                tctx.lineWidth = stroke; tctx.strokeStyle = '#ffffff'; tctx.stroke();
                if (p.no != null && p.no !== '') {
                    const txt = String(p.no);
                    const dx = radius + 2;
                    const dy = -radius - 4;
                    tctx.lineWidth = labelHalo;
                    tctx.strokeStyle = 'rgba(255,255,255,0.95)';
                    tctx.strokeText(txt, px + dx, py + dy);
                    tctx.fillStyle = '#111827';
                    tctx.fillText(txt, px + dx, py + dy);
                }
            });

            // 9. Output canvas halaman sesuai layout.
            setExportStatus('Menyusun halaman A4 (' + layout.orient + ')...');
            const out = document.createElement('canvas');
            out.width  = pxRound(layout.Wmm * PAGE_S);
            out.height = pxRound(layout.Hmm * PAGE_S);
            const ctx = out.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, out.width, out.height);

            const mapX = mm(layout.map.x), mapY = mm(layout.map.y);
            const mapW = mm(layout.map.w), mapH = mm(layout.map.h);
            const srcX = (Math.min(wx0, ex0) - xMin) * 256;
            const srcY = (Math.min(wy0, ey0) - yMin) * 256;
            const srcW = Math.abs(ex0 - wx0) * 256;
            const srcH = Math.abs(ey0 - wy0) * 256;
            ctx.drawImage(tileCanvas, srcX, srcY, srcW, srcH, mapX, mapY, mapW, mapH);
            ctx.strokeStyle = '#000'; ctx.lineWidth = 1;
            ctx.strokeRect(mapX, mapY, mapW, mapH);

            const sls = selectedSubSls();

            drawHeader(ctx, layout, sls);
            drawLegend(ctx, layout);
            drawAdmin(ctx, layout, sls);
            drawKegiatan(ctx, layout);
            const logoImg = await loadLogoImage();
            drawLogoBlock(ctx, layout, sls ? sls.nm_kab : '', logoImg);
            drawNorthArrow(ctx, layout);
            drawScale(ctx, layout, (mapBbox.getSouth() + mapBbox.getNorth()) / 2, z);
            const tileSrcLabel = tileSrc === 'osm' ? 'OpenStreetMap' : 'Esri World Imagery';
            drawKeterangan(ctx, layout, tileSrcLabel, points.length);

            ctx.textBaseline = 'alphabetic';

            setExportStatus('Finalisasi gambar...');
            const mime = format === 'png' ? 'image/png' : 'image/jpeg';
            const ext  = format === 'png' ? 'png' : 'jpg';
            const slug = (sls && (sls.kd_subsls || sls.value)) || 'semua-wilayah';
            const cleanSlug = String(slug).replace(/[^a-zA-Z0-9_-]/g, '_');
            const fname = 'titik-bangunan-keg<?= (int) ($kegiatan ?? 0) ?>-' + layout.orient + '-' + cleanSlug + '-' + Date.now() + '.' + ext;

            out.toBlob((blob) => {
                if (!blob) {
                    setExportStatus('Gagal ekspor: tile CORS diblokir browser.', 'error');
                    BtnExportJpg.disabled   = false;
                    BtnExportPng2x.disabled = false;
                    return;
                }
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url; a.download = fname;
                document.body.appendChild(a); a.click(); a.remove();
                URL.revokeObjectURL(url);
                let msg = 'Selesai — ' + fname + ' (' + (blob.size / 1024).toFixed(0) + ' KB)';
                if (corFail > 0) msg += ' · ' + corFail + ' tile gagal (dirender kosong).';
                setExportStatus(msg, 'ok');
                BtnExportJpg.disabled   = false;
                BtnExportPng2x.disabled = false;
            }, mime, 0.92);
        }

        async function runExport(format) {
            if (!BtnExportJpg || !BtnExportPng2x) return;
            BtnExportJpg.disabled   = true;
            BtnExportPng2x.disabled = true;
            setExportStatus('Mulai ekspor ' + format.toUpperCase() + '...');
            try {
                await exportImage(format);
            } catch (e) {
                setExportStatus('Gagal ekspor: ' + (e && e.message ? e.message : 'unknown'), 'error');
                BtnExportJpg.disabled   = false;
                BtnExportPng2x.disabled = false;
            }
        }

        if (BtnExportJpg)   BtnExportJpg.addEventListener('click',   () => runExport('jpg'));
        if (BtnExportPng2x) BtnExportPng2x.addEventListener('click', () => runExport('png'));
    })();
</script>

<?= $this->endSection(); ?>
