<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container-xl">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
      <div class="text-muted small mb-1">UI Preview / Persetujuan Styling</div>
      <h2 class="mb-1">Preview Tampilan Modern Aplikasi</h2>
      <div class="text-muted">Contoh styling dengan data dummy untuk disetujui sebelum diterapkan ke modul asli.</div>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= base_url('anomali/desktop') ?>" class="btn btn-outline-secondary">Halaman Nyata</a>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#previewModal">Contoh Modal</button>
    </div>
  </div>

  <ul class="nav nav-tabs mb-3" id="previewTabs">
    <li class="nav-item"><a class="nav-link active" href="#" data-tab="tab-umum">Komponen Umum</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-tab="tab-dashboard">Dashboard / Monitoring</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-tab="tab-lanjut">AI / Chat / Accordion</a></li>
  </ul>

  <!-- TAB UMUM -->
  <div id="tab-umum" class="preview-tab">
    <div class="row g-3 preview-section">
      <div class="col-6 col-md-3"><div class="card app-kpi"><div class="value">128</div><div class="label">Total Anomali</div></div></div>
      <div class="col-6 col-md-3"><div class="card app-kpi"><div class="value text-success">86</div><div class="label">Sudah Dikonfirmasi</div></div></div>
      <div class="col-6 col-md-3"><div class="card app-kpi"><div class="value" style="color:var(--app-warning)">42</div><div class="label">Belum Dikonfirmasi</div></div></div>
      <div class="col-6 col-md-3"><div class="card app-kpi"><div class="value" style="color:var(--app-primary)">67%</div><div class="label">Progress</div></div></div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-5">
        <div class="card preview-section">
          <div class="card-header"><h3 class="card-title mb-0">Tombol</h3></div>
          <div class="card-body">
            <div class="preview-label">Aksi utama / sekunder</div>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <button class="btn btn-primary">Simpan</button>
              <button class="btn btn-outline-secondary">Batal</button>
              <button class="btn btn-outline-primary">Detail</button>
              <button class="btn btn-success">Simpan Semua Anomali (2)</button>
            </div>
            <div class="preview-label">Status / bahaya / disabled</div>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <button class="btn btn-sm btn-primary">Buka</button>
              <button class="btn btn-sm btn-outline-secondary">Filter</button>
              <button class="btn btn-sm btn-danger">Hapus</button>
              <button class="btn btn-sm btn-primary" disabled>Simpan</button>
            </div>
            <div class="preview-label">Loading</div>
            <button class="btn btn-primary" disabled><span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...</button>
          </div>
        </div>

        <div class="card preview-section">
          <div class="card-header"><h3 class="card-title mb-0">Badge Status</h3></div>
          <div class="card-body d-flex flex-wrap gap-2">
            <span class="badge badge-status-warn">Belum dijawab</span>
            <span class="badge badge-status-info">Siap disimpan</span>
            <span class="badge badge-status-ok">Sudah dikonfirmasi</span>
            <span class="badge badge-status-muted">Nonaktif</span>
            <span class="badge bg-red-lt text-red">ANOM-01</span>
          </div>
        </div>

        <div class="card preview-section">
          <div class="card-header"><h3 class="card-title mb-0">Alert / Feedback</h3></div>
          <div class="card-body">
            <div class="alert alert-success py-2 mb-2">Konfirmasi berhasil disimpan (2 anomali).</div>
            <div class="alert alert-danger py-2 mb-2">Gagal menyimpan. Coba lagi.</div>
            <div class="alert alert-warning py-2 mb-0">Isi minimal 1 konfirmasi untuk bisa menyimpan.</div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-7">
        <div class="card preview-section">
          <div class="card-header"><h3 class="card-title mb-0">Filter (dengan Tom Select)</h3></div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label class="form-label">Jenis Anomali</label>
                <select id="previewKategori" class="form-select">
                  <option value="">Semua Jenis Anomali</option>
                  <option value="1">ANOM-01 (Usaha)</option>
                  <option value="2">ANOM-02 (Ketenagakerjaan)</option>
                  <option value="3">ANOM-03 (Produksi)</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Wilayah</label>
                <select id="previewWilayah" class="form-select">
                  <option value="">Semua Wilayah</option>
                  <option value="1301">1301 - Kepulauan Mentawai</option>
                  <option value="1302">1302 - Pesisir Selatan</option>
                  <option value="1303">1303 - Solok</option>
                  <option value="1371">1371 - Padang</option>
                </select>
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label">Status Konfirmasi</label>
                <select class="form-select"><option>Belum dikonfirmasi</option><option>Sudah dikonfirmasi</option><option>Semua</option></select>
              </div>
              <div class="col-12 col-md-5">
                <label class="form-label">Cari</label>
                <input class="form-control" placeholder="Nama/Kode assignment/anomali">
              </div>
              <div class="col-12 col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100">Tampilkan</button>
              </div>
            </div>
          </div>
        </div>

        <div class="card preview-section">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Tabel Desktop</h3>
            <span class="text-muted small">Total: 2 anomali</span>
          </div>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead><tr><th>#</th><th>Assignment / KRT</th><th>Jenis Anomali</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td><div class="fw-semibold">1305010001_001</div><div class="text-muted small">Budi Santoso</div></td>
                  <td><div class="fw-semibold">ANOM-01</div><div class="text-muted small">Nilai produksi tidak wajar</div></td>
                  <td><span class="badge badge-status-warn">Belum</span></td>
                  <td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#previewModal">Buka</button></td>
                </tr>
                <tr>
                  <td>2</td>
                  <td><div class="fw-semibold">1305010001_002</div><div class="text-muted small">Siti Aminah</div></td>
                  <td><div class="fw-semibold">ANOM-02</div><div class="text-muted small">Jumlah pekerja kosong</div></td>
                  <td><span class="badge badge-status-ok">Sudah</span></td>
                  <td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#previewModal">Buka</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="card preview-section">
      <div class="card-header"><h3 class="card-title mb-0">Tampilan Mobile (Card List)</h3></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <div class="app-mobile-card">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div><div class="title">1305010001_001</div><div class="text-muted small">Budi Santoso</div></div>
                <span class="badge badge-status-warn">Belum</span>
              </div>
              <div class="small text-muted mb-1">Jenis Anomali</div>
              <div class="mb-2">ANOM-01 â€” Nilai produksi tidak wajar</div>
              <button class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#previewModal">Buka Konfirmasi</button>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="app-mobile-card">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div><div class="title">1305010001_002</div><div class="text-muted small">Siti Aminah</div></div>
                <span class="badge badge-status-ok">Sudah</span>
              </div>
              <div class="small text-muted mb-1">Jenis Anomali</div>
              <div class="mb-2">ANOM-02 â€” Jumlah pekerja kosong</div>
              <button class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#previewModal">Buka Konfirmasi</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB DASHBOARD -->
  <div id="tab-dashboard" class="preview-tab" style="display:none;">
    <div class="card preview-section">
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-12 col-md-3">
            <label class="form-label">Kegiatan</label>
            <select id="dashKegiatan" class="form-select">
              <option>Sensus Ekonomi 2026</option>
              <option>SUSENAS 2026</option>
            </select>
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label">Wilayah</label>
            <select id="dashWilayah" class="form-select">
              <option value="">Semua Wilayah</option>
              <option>1371 - Padang</option>
              <option>1305 - Padang Pariaman</option>
              <option>1302 - Pesisir Selatan</option>
            </select>
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label">Periode</label>
            <select class="form-select"><option>Minggu ini</option><option>Bulan ini</option><option>Semua</option></select>
          </div>
          <div class="col-12 col-md-3 d-grid">
            <button class="btn btn-primary">Terapkan Filter</button>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3 preview-section">
      <div class="col-6 col-lg-3"><div class="card app-kpi"><div class="value">1.240</div><div class="label">Total Dokumen/Anomali</div><div class="text-muted small mt-2">Semua wilayah</div></div></div>
      <div class="col-6 col-lg-3"><div class="card app-kpi"><div class="value text-success">820</div><div class="label">Selesai / Clean</div><div class="text-muted small mt-2">66,1%</div></div></div>
      <div class="col-6 col-lg-3"><div class="card app-kpi"><div class="value" style="color:var(--app-warning)">310</div><div class="label">Dalam Proses</div><div class="text-muted small mt-2">Perlu dipantau</div></div></div>
      <div class="col-6 col-lg-3"><div class="card app-kpi"><div class="value" style="color:var(--app-danger)">110</div><div class="label">Belum Diproses</div><div class="text-muted small mt-2">Prioritas</div></div></div>
    </div>

    <div class="row g-3 preview-section">
      <div class="col-12 col-lg-8">
        <div class="flip-card h-100" id="flipWilayah">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipWilayah" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip d-flex justify-content-between align-items-center">
                <div><h3 class="card-title mb-0">Progres per Wilayah</h3><div class="text-muted small">Perbandingan selesai vs belum selesai</div></div>
                <span class="badge badge-status-info">Monitoring</span>
              </div>
              <div class="card-body"><div style="height:320px"><canvas id="chartWilayah"></canvas></div></div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipWilayah" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p class="mb-2">Grafik ini membandingkan dokumen/anomali yang <strong>selesai (clean)</strong> dengan yang <strong>belum selesai</strong> di tiap wilayah.</p>
                <ul class="mb-2">
                  <li><span class="badge" style="background:#94C11F;color:#fff;">Hijau</span> = sudah selesai/clean.</li>
                  <li><span class="badge" style="background:#EE8911;color:#fff;">Oranye</span> = masih dalam proses/belum selesai.</li>
                  <li>Bar lebih tinggi berarti jumlah dokumen di wilayah itu lebih banyak.</li>
                </ul>
                <div class="alert alert-info py-2 mb-0">Contoh: Padang Pariaman punya total 280, clean 118 (42%). Artinya 162 masih perlu ditindaklanjuti.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="flip-card h-100" id="flipStatus">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipStatus" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Komposisi Status</h3></div>
              <div class="card-body d-flex align-items-center justify-content-center"><div style="height:280px; width:100%; max-width:320px;"><canvas id="chartStatus"></canvas></div></div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipStatus" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p>Donut ini menunjukkan porsi dokumen/anomali menurut status akhirnya.</p>
                <ul class="mb-2">
                  <li><span class="badge" style="background:#94C11F;color:#fff;">Hijau</span> = clean/selesai (820).</li>
                  <li><span class="badge" style="background:#EE8911;color:#fff;">Oranye</span> = masih proses (310).</li>
                  <li><span class="badge" style="background:#B3B3B3;color:#fff;">Abu</span> = belum diproses (110).</li>
                </ul>
                <div class="alert alert-info py-2 mb-0">Total 1.240. Persentase clean dihitung dari clean Ã· total.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3 preview-section">
      <div class="col-12 col-lg-8">
        <div class="flip-card h-100" id="flipTren">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipTren" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip d-flex justify-content-between align-items-center">
                <div><h3 class="card-title mb-0">Tren Pemasukan / Konfirmasi</h3><div class="text-muted small">Contoh tren per tanggal</div></div>
              </div>
              <div class="card-body"><div style="height:300px"><canvas id="chartTren"></canvas></div></div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipTren" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p>Garis menunjukkan jumlah per tahap dari waktu ke waktu, bukan total kumulatif.</p>
                <ul class="mb-2">
                  <li><span class="badge" style="background:#0369A1;color:#fff;">Biru</span> = masuk SM.</li>
                  <li><span class="badge" style="background:#94C11F;color:#fff;">Hijau</span> = diolah/entri.</li>
                  <li><span class="badge" style="background:#EE8911;color:#fff;">Oranye</span> = clean.</li>
                </ul>
                <div class="alert alert-info py-2 mb-0">Garis yang naik berarti aktivitas hari itu meningkat. Garis clean biasanya di bawah karena butuh tahap sebelumnya selesai.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="flip-card h-100" id="flipPerhatian">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipPerhatian" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Butuh Perhatian</h3></div>
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                  <div><div class="fw-semibold">Padang Pariaman</div><div class="text-muted small">Progress rendah</div></div>
                  <span class="badge badge-status-warn">42%</span>
                </div>
                <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                  <div><div class="fw-semibold">Pesisir Selatan</div><div class="text-muted small">Backlog tinggi</div></div>
                  <span class="badge" style="background:#fee2e2;color:#991b1b;">78 belum</span>
                </div>
                <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                  <div><div class="fw-semibold">ANOM-03</div><div class="text-muted small">Jenis anomali terbanyak</div></div>
                  <span class="badge badge-status-info">240 kasus</span>
                </div>
                <div class="d-flex justify-content-between align-items-start py-2">
                  <div><div class="fw-semibold">Petugas A</div><div class="text-muted small">Aktivitas terakhir 3 hari lalu</div></div>
                  <span class="badge badge-status-muted">Perlu cek</span>
                </div>
              </div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipPerhatian" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p>Ini bukan grafik, melainkan daftar prioritas. Angka di kanan adalah penjelas mengapa item itu muncul.</p>
                <ul class="mb-2">
                  <li><strong>42%</strong> = persentase clean di wilayah tersebut.</li>
                  <li><strong>78 belum</strong> = jumlah dokumen yang belum diproses.</li>
                  <li><strong>240 kasus</strong> = jumlah anomali jenis ANOM-03.</li>
                  <li><strong>3 hari lalu</strong> = selisih waktu aktivitas petugas terakhir.</li>
                </ul>
                <div class="alert alert-warning py-2 mb-0">Item ini perlu ditindaklanjuti, bukan sekadar/info statis.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3 preview-section">
      <div class="col-12 col-lg-5">
        <div class="flip-card h-100" id="flipPetugas">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipPetugas" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Progress per Petugas</h3></div>
              <div class="card-body">
                <?php
                $petugas = [
                  ['nama' => 'Rina', 'done' => 120, 'total' => 150],
                  ['nama' => 'Budi', 'done' => 90, 'total' => 140],
                  ['nama' => 'Sari', 'done' => 75, 'total' => 130],
                  ['nama' => 'Doni', 'done' => 40, 'total' => 120],
                ];
                foreach ($petugas as $p): $pct = (int)round(($p['done']/$p['total'])*100); ?>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                      <span class="fw-semibold"><?= esc($p['nama']) ?></span>
                      <span class="text-muted"><?= $p['done'] ?>/<?= $p['total'] ?> (<?= $pct ?>%)</span>
                    </div>
                    <div class="progress" style="height:8px; border-radius:999px;">
                      <div class="progress-bar" style="width:<?= $pct ?>%; background:#0369a1; border-radius:999px;"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipPetugas" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p>Progress dihitung dari dokumen selesai dibagi total yang menjadi tanggung jawab petugas.</p>
                <ul class="mb-2">
                  <li><strong>120/150 (80%)</strong> = Rina sudah menyelesaikan 120 dari 150.</li>
                  <li>Bar biru menunjukkan porsi yang selesai; sisanya belum.</li>
                  <li>Persentase bulat dibuat dari pembagian tersebut.</li>
                </ul>
                <div class="alert alert-info py-2 mb-0">Persentase rendah bukan selalu buruk: bisa saja total tugasnya baru bertambah.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-7">
        <div class="flip-card h-100" id="flipRekap">
          
          <div class="flip-card-inner">
            <div class="flip-face flip-front card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipRekap" title="Balik card: lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Tabel Rekap Monitoring</h3>
                <span class="text-muted small">Contoh data</span>
              </div>
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead><tr><th>Wilayah</th><th>Total</th><th>SM</th><th>IPDS</th><th>Diolah</th><th>Clean</th><th>% Clean</th></tr></thead>
                  <tbody>
                    <tr><td>Padang</td><td>320</td><td>310</td><td>290</td><td>260</td><td>240</td><td><span class="badge badge-status-ok">75%</span></td></tr>
                    <tr><td>Padang Pariaman</td><td>280</td><td>260</td><td>220</td><td>150</td><td>118</td><td><span class="badge badge-status-warn">42%</span></td></tr>
                    <tr><td>Pesisir Selatan</td><td>260</td><td>240</td><td>210</td><td>180</td><td>160</td><td><span class="badge badge-status-info">62%</span></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="flip-face flip-back card h-100">
              <button type="button" class="flip-toggle" data-flip="#flipRekap" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
              <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
              <div class="card-body small">
                <p>Kolom SM, IPDS, Diolah, Clean adalah tahap berurutan. Angkanya biasanya menurun karena tidak semua dokumen lanjut ke tahap berikutnya.</p>
                <ul class="mb-2">
                  <li><strong>Total</strong> = jumlah dokumen di wilayah.</li>
                  <li><strong>SM</strong> = sudah diterima petugas/SM.</li>
                  <li><strong>Clean</strong> = sudah selesai diproses.</li>
                  <li><strong>% Clean</strong> = clean Ã· total.</li>
                </ul>
                <div class="alert alert-info py-2 mb-0">Contoh Padang: 240 clean dari 320 total = 75%.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card preview-section">
      <div class="card-header"><h3 class="card-title mb-0">Tampilan Mobile Dashboard (contoh)</h3></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <div class="app-mobile-card">
              <div class="d-flex justify-content-between mb-1"><span class="fw-semibold">Padang Pariaman</span><span class="badge badge-status-warn">42%</span></div>
              <div class="text-muted small mb-2">Total 280 â€¢ Clean 118 â€¢ Belum 162</div>
              <div class="progress" style="height:8px;border-radius:999px;"><div class="progress-bar" style="width:42%;background:#EE8911;"></div></div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="app-mobile-card">
              <div class="d-flex justify-content-between mb-1"><span class="fw-semibold">Padang</span><span class="badge badge-status-ok">75%</span></div>
              <div class="text-muted small mb-2">Total 320 â€¢ Clean 240 â€¢ Belum 80</div>
              <div class="progress" style="height:8px;border-radius:999px;"><div class="progress-bar" style="width:75%;background:#94C11F;"></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB LANJUTAN -->
  <div id="tab-lanjut" class="preview-tab" style="display:none;">
    <div class="row g-3">
      <div class="col-12 col-lg-7">
        <div class="card ai-summary-card h-100 preview-section">
          <div class="card-header d-flex justify-content-between align-items-start">
            <div class="d-flex align-items-center gap-2">
              <div class="ai-icon"><i class="bi bi-robot"></i></div>
              <div>
                <h3 class="card-title mb-0">Kesimpulan AI <span class="badge ai-badge ms-1">AI</span></h3>
                <div class="ai-meta">Dibuat 18 Des 2026, 09:40 â€¢ dari data Dummy</div>
              </div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-secondary">Generate Ulang</button>
              <button class="btn btn-sm btn-outline-primary">Salin</button>
            </div>
          </div>
          <div class="card-body">
            <div class="alert ai-alert py-2 mb-3">Ringkasan: Capaian clean wilayah <strong>Padang (75%)</strong> paling tinggi, sementara <strong>Padang Pariaman (42%)</strong> masih perlu didorong. Total 110 dokumen belum diproses menjadi prioritas hari ini.</div>
            <div class="preview-label">Temuan penting</div>
            <div class="ai-bullet"><span class="dot"></span><div>Padang Pariaman menyumbang backlog terbesar (162 belum selesai).</div></div>
            <div class="ai-bullet"><span class="dot"></span><div>ANOM-03 (Produksi) paling banyak ditemukan, 240 kasus.</div></div>
            <div class="ai-bullet"><span class="dot"></span><div>Petugas Doni belum aktivitas 3 hari terakhir.</div></div>
            <div class="preview-label mt-3">Rekomendasi</div>
            <div class="ai-bullet"><span class="dot"></span><div>Prioritaskan pendampingan di Padang Pariaman dan Pesisir Selatan.</div></div>
            <div class="ai-bullet"><span class="dot"></span><div>Cek ulang isian ANOM-03 sebelum konfirmasi massal.</div></div>
            <div class="ai-meta mt-3">Kesimpulan dibantu AI, tetap perlu verifikasi petugas.</div>
          </div>
        </div>

        <div class="card preview-section">
          <div class="card-header"><h3 class="card-title mb-0"><i class="bi bi-robot me-1" style="color:#7c3aed;"></i>Kesimpulan AI â€” State</h3></div>
          <div class="card-body">
            <div class="preview-label">Loading</div>
            <div class="skeleton mb-2" style="height:14px;width:70%"></div>
            <div class="skeleton mb-3" style="height:14px;width:45%"></div>
            <div class="preview-label">Empty / gagal</div>
            <div class="alert alert-warning py-2 mb-0 d-flex justify-content-between align-items-center">
              <span>Belum ada kesimpulan untuk filter ini.</span>
              <button class="btn btn-sm btn-outline-secondary">Coba lagi</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="card h-100 preview-section">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div><h3 class="card-title mb-0">Chat Konfirmasi</h3><div class="ai-meta">Assignment 1305010001_001</div></div>
            <span class="badge ai-badge">3 pesan</span>
          </div>
          <div class="card-body">
            <div class="chat-wrap">
              <div class="chat-msg other">
                <div>
                  <div class="chat-name">Sari â€” Petugas Lapangan</div>
                  <div class="chat-bubble">Nilai produksi usaha ini 0, tapi pendapatan 15 juta. Mohon dicek lagi.</div>
                  <div class="chat-time">09:12</div>
                </div>
              </div>
              <div class="chat-msg me">
                <div>
                  <div class="chat-name">Saya</div>
                  <div class="chat-bubble">Sudah saya konfirmasi ke lapangan, produksi bukan barang tapi jasa.</div>
                  <div class="chat-time">09:20</div>
                </div>
              </div>
              <div class="chat-msg ai">
                <div>
                  <div class="chat-name"><i class="bi bi-robot me-1"></i>AI Assistant</div>
                  <div class="chat-bubble">Catatan ini konsisten dengan pola anomali ANOM-01 wilayah setempat. Disarankan lampirkan bukti lapangan sebelum simpan.</div>
                  <div class="chat-time">09:21</div>
                </div>
              </div>
            </div>
            <div class="chat-input">
              <input class="form-control" placeholder="Tulis pesan...">
              <button class="btn btn-primary">Kirim</button>
            </div>
            <div class="ai-meta mt-2">Pesan tersimpan bersama riwayat konfirmasi anomali.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card preview-section">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div><h3 class="card-title mb-0">Accordion Konfirmasi Anomali (Mobile)</h3><div class="ai-meta">Contoh tampilan HP</div></div>
        <span class="badge badge-status-warn">2 belum dijawab</span>
      </div>
      <div class="card-body acc-preview" style="max-width:480px;margin:auto;">
        <div class="accordion" id="accPreview">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#acc1">
                <div class="w-100 d-flex justify-content-between gap-2">
                  <span>1305010001_001 â€¢ Budi Santoso</span>
                  <span class="badge badge-status-warn">2 anomali</span>
                </div>
              </button>
            </h2>
            <div id="acc1" class="accordion-collapse collapse show" data-bs-parent="#accPreview">
              <div class="accordion-body">
                <div class="acc-anom-card">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2"><span class="badge bg-red-lt text-red">id: anom-01</span>
                    <span class="badge badge-status-warn">Belum</span>
                  </div>
                  <div class="acc-sublabel"><i class="bi bi-card-text me-1"></i>Deskripsi Anomali</div>
                  <div class="fw-semibold mb-2">Nilai produksi tidak wajar</div>
                  <div class="acc-detail">
                    <div class="acc-sublabel"><i class="bi bi-list-check me-1"></i>Detil Anomali</div>
                    <p>Nilai hasil produksi tercatat 0, tetapi total pendapatan mencapai 15.000.000. Pola ini tidak lazim untuk usaha sejenis. Petugas perlu memastikan apakah isian sudah sesuai kondisi lapangan atau terjadi kesalahan saat wawancara. Jika usaha bergerak di bidang jasa, deskripsikan penjelasannya pada catatan konfirmasi.</p>
                  </div>
                  <div class="acc-sublabel mt-2"><i class="bi bi-database me-1"></i>Data Fasih</div>
                  <div class="acc-kv"><span class="k">Nama Usaha</span><span>Warung Maju</span></div>
                  <div class="acc-kv"><span class="k">Hasil Produksi</span><span>0</span></div>
                  <div class="acc-kv"><span class="k">Total Pendapatan</span><span>15.000.000</span></div>
                  <label class="form-label small mt-2 mb-1">Catatan Konfirmasi</label>
                  <textarea class="form-control" rows="2" placeholder="Tulis konfirmasi..."></textarea>
                  <button class="btn btn-primary btn-sm w-100 mt-2">Simpan 1 Anomali</button>
                </div>
                <div class="acc-anom-card">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2"><span class="badge bg-red-lt text-red">id: anom-02</span>
                    <span class="badge badge-status-ok">Sudah</span>
                  </div>
                  <div class="acc-sublabel"><i class="bi bi-card-text me-1"></i>Deskripsi Anomali</div>
                  <div class="fw-semibold mb-2">Jumlah pekerja kosong</div>
                  <div class="acc-detail">
                    <div class="acc-sublabel"><i class="bi bi-list-check me-1"></i>Detil Anomali</div>
                    <p>Isian jumlah pekerja kosong sementara usaha masih beroperasi. Setelah dicek, usaha ternyata dikelola sendiri oleh pemilik tanpa pekerja tetap. Konfirmasi berikutnya cukup menyatakan kondisi tersebut tanpa mengubah data wilayah.</p>
                  </div>
                  <div class="acc-sublabel mt-2"><i class="bi bi-database me-1"></i>Data Fasih</div>
                  <div class="acc-kv"><span class="k">Jumlah Pekerja</span><span>-</span></div>
                  <label class="form-label small mt-2 mb-1">Catatan Konfirmasi</label>
                  <textarea class="form-control" rows="2">Sudah dicek, usaha dikelola pemilik.</textarea>
                  <button class="btn btn-warning-app btn-sm w-100 mt-2"><i class="bi bi-pencil me-1"></i>Ubah Konfirmasi</button>
                </div>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acc2">
                <div class="w-100 d-flex justify-content-between gap-2">
                  <span>1305010001_002 â€¢ Siti Aminah</span>
                  <span class="badge badge-status-ok">Selesai</span>
                </div>
              </button>
            </h2>
            <div id="acc2" class="accordion-collapse collapse" data-bs-parent="#accPreview">
              <div class="accordion-body">
                <div class="acc-anom-card">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2"><span class="badge bg-red-lt text-red">id: anom-01</span>
                    <span class="badge badge-status-ok">Sudah</span>
                  </div>
                  <div class="acc-sublabel"><i class="bi bi-card-text me-1"></i>Deskripsi Anomali</div>
                  <div class="fw-semibold mb-2">Nilai produksi tidak wajar</div>
                  <div class="acc-detail">
                    <div class="acc-sublabel"><i class="bi bi-list-check me-1"></i>Detil Anomali</div>
                    <p>Data produksi dan pendapatan tidak seimbang. Sudah diverifikasi petugas dan dinyatakan sesuai lapangan setelah melihat catatan transaksi penjualan.</p>
                  </div>
                  <div class="acc-sublabel mt-2"><i class="bi bi-database me-1"></i>Data Fasih</div>
                  <div class="acc-kv"><span class="k">Nama Usaha</span><span>Lapak Bu Siti</span></div>
                  <div class="acc-kv"><span class="k">Hasil Produksi</span><span>12</span></div>
                  <label class="form-label small mt-2 mb-1">Catatan Konfirmasi</label>
                  <textarea class="form-control" rows="2">Sesuai lapangan.</textarea>
                  <button class="btn btn-warning-app btn-sm w-100 mt-2"><i class="bi bi-pencil me-1"></i>Ubah Konfirmasi</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card preview-section">
      <div class="card-header"><h3 class="card-title mb-0">Palet Warna Kategori (tetap bermakna)</h3></div>
      <div class="card-body">
        <div class="preview-label">Warna kategori monitoring dipakai apa adanya (tidak diganti shade)</div>
        <div class="d-flex flex-wrap gap-3">
          <div class="text-center"><div style="width:76px;height:48px;border-radius:8px;background:#94C11F;"></div><div class="small mt-1">Hijau<br><span class="text-muted">#94C11F</span></div></div>
          <div class="text-center"><div style="width:76px;height:48px;border-radius:8px;background:#0369A1;"></div><div class="small mt-1">Biru<br><span class="text-muted">#0369A1</span></div></div>
          <div class="text-center"><div style="width:76px;height:48px;border-radius:8px;background:#EE8911;"></div><div class="small mt-1">Oranye<br><span class="text-muted">#EE8911</span></div></div>
          <div class="text-center"><div style="width:76px;height:48px;border-radius:8px;background:#B3B3B3;"></div><div class="small mt-1">Abu<br><span class="text-muted">#B3B3B3</span></div></div>
          <div class="text-center"><div style="width:76px;height:48px;border-radius:8px;background:#206bc4;"></div><div class="small mt-1">Biru garis<br><span class="text-muted">#206bc4</span></div></div>
        </div>
        <div class="ai-meta mt-3">Aturan: 1 kategori = 1 warna tetap di semua halaman. Warna lama dipertahankan supaya maknanya tidak berubah.</div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Preview (reuse) -->
<div class="modal modal-blur fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title">Contoh Modal Konfirmasi</h5>
          <div class="text-muted small">1305010001_001 â€” Budi Santoso</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="card mb-3"><div class="card-body">
          <div class="preview-label">Info Assignment</div>
          <div class="row g-2 small">
            <div class="col-md-4"><div class="text-muted">Kode Assignment</div><div class="fw-semibold">1305010001_001</div></div>
            <div class="col-md-8"><div class="text-muted">Wilayah</div><div class="fw-semibold">Padang / Lubuk Begalung / Koto Baru / SLS 001</div><div class="text-muted">1305010001001</div></div>
            <div class="col-md-4"><div class="text-muted">Nama KRT / ART</div><div class="fw-semibold">Budi Santoso</div></div>
            <div class="col-md-4"><div class="text-muted">NRT / Kode KRT</div><div>001</div></div>
            <div class="col-md-4"><div class="text-muted">ID BS</div><div>001B</div></div>
          </div>
        </div></div>
        <div class="app-mobile-card" style="background:#fff8e6;">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div><span class="badge bg-red-lt text-red me-1">ANOM-01</span><span class="fw-semibold">Nilai produksi tidak wajar</span></div>
            <span class="badge badge-status-warn">Belum dijawab</span>
          </div>
          <label class="form-label small mb-1">Catatan Konfirmasi</label>
          <textarea class="form-control" rows="2" placeholder="Tulis konfirmasi..."></textarea>
        </div>
        <div class="app-mobile-card" style="background:#eefbf3; border-color:#95d5b2;">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div><span class="badge bg-red-lt text-red me-1">ANOM-02</span><span class="fw-semibold">Jumlah pekerja kosong</span></div>
            <span class="badge badge-status-ok">Sudah dikonfirmasi</span>
          </div>
          <label class="form-label small mb-1">Catatan Konfirmasi</label>
          <textarea class="form-control" rows="2">Sudah dicek ke lapangan, usaha hanya dikelola pemilik.</textarea>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <div class="text-muted small">Hanya anomali yang diisi yang akan disimpan (1x simpan).</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-link" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary">Simpan 1/2 Anomali</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.TomSelect) {
      ['#previewKategori','#previewWilayah','#dashKegiatan','#dashWilayah'].forEach(id => { if(document.querySelector(id)) new TomSelect(id,{create:false}); });
    }

    // tabs
    const links = document.querySelectorAll('[data-tab]');
    links.forEach(a => a.addEventListener('click', function(e){
      e.preventDefault();
      links.forEach(x=>x.classList.remove('active'));
      this.classList.add('active');
      document.querySelectorAll('.preview-tab').forEach(t=>t.style.display='none');
      document.getElementById(this.dataset.tab).style.display='block';
      if(this.dataset.tab==='tab-dashboard') renderCharts();
    }));

    // flip card handled globally by layout template (delegated [data-flip])

    let chartsDone = false;
    function renderCharts(){
      if(chartsDone || !window.Chart) return;
      chartsDone = true;
      new Chart(document.getElementById('chartWilayah'), {
        type:'bar',
        data:{ labels:['Padang','Padang Pariaman','Pesisir Selatan','Agam','Bukittinggi'],
          datasets:[
            {label:'Selesai/Clean', data:[240,118,160,140,95], backgroundColor:'#94C11F', borderRadius:6},
            {label:'Belum', data:[80,162,100,70,35], backgroundColor:'#EE8911', borderRadius:6}
          ]},
        options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}}, scales:{x:{grid:{display:false}}, y:{beginAtZero:true}}}
      });
      new Chart(document.getElementById('chartStatus'), {
        type:'doughnut',
        data:{ labels:['Clean/Selesai','Proses','Belum'], datasets:[{data:[820,310,110], backgroundColor:['#94C11F','#EE8911','#B3B3B3'], borderWidth:0}]},
        options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}}, cutout:'68%'}
      });
      new Chart(document.getElementById('chartTren'), {
        type:'line',
        data:{ labels:['1 Des','2 Des','3 Des','4 Des','5 Des','6 Des','7 Des'],
          datasets:[
            {label:'Masuk SM', data:[20,35,28,40,55,48,60], borderColor:'#0369a1', backgroundColor:'rgba(3,105,161,.08)', tension:.35, fill:true},
            {label:'Diolah/Entri', data:[10,20,18,30,42,40,52], borderColor:'#94C11F', tension:.35},
            {label:'Clean', data:[5,12,15,20,28,35,45], borderColor:'#EE8911', tension:.35}
          ]},
        options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}}, scales:{y:{beginAtZero:true}}}
      });
    }
  });
</script>

<?= $this->endSection(); ?>