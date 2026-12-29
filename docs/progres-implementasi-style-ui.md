# Progres Implementasi Style UI

Rancangan acuan: `docs/rancangan-style-ui.md`  
Preview acuan: `/style-preview` (`app/Views/style_preview.php`)

## Status
- Mulai: 2026-12-21
- Mode: bertahap (pilot dulu, lalu modul lain)
- Status keseluruhan: **belum mulai implementasi ke modul nyata** (rancangan + preview sudah siap)

## Aturan saat implementasi
- Jangan ubah alur bisnis/data; hanya styling/markup presentasi.
- Pertahankan warna kategori monitoring lama (`#94C11F`, `#0369A1`, `#EE8911`, `#B3B3B3`, `#206bc4`).
- Fitur lama konfirmasi anomali tidak boleh ditimpa; perubahan additive.
- Setelah tiap pilot: lint PHP view terkait + cek manual browser (desktop/mobile) + cek tidak ada error console.
- `public/css/custom.css` saat ini sudah di-load global via `app/Views/layout/template.php`; saat pilot, cek efek samping ke halaman lain.

## Checklist Progres

### 0. Persiapan (selesai)
- [x] Rancangan style disimpan (`docs/rancangan-style-ui.md`).
- [x] Preview styling dibuat (`/style-preview`).
- [x] Tab preview: Komponen Umum, Dashboard/Monitoring, AI/Chat/Accordion.
- [x] Pola flip card disetujui (tombol kanan atas, seluruh container ikut berbalik).
- [x] Pola accordion disetujui (id, deskripsi anomali, detil anomali, data fasih, tombol ubah oranye solid).
- [x] Pola AI disetujui (ikon robot, accent ungu, bubble AI ungu di chat).
- [x] Pola filter accordion disetujui + global JS ditambah (`.app-filter-collapse` / `.app-filter-toggle` di `app/Views/layout/template.php`).
- [ ] Keputusan scope CSS: tetap global / di-scope pilot saat rollout.

### 1. Pilot 1 — Konfirmasi Anomali Desktop
Target: `app/Views/anomali/desktop.php` (+ penyesuaian kecil CSS bila perlu)

- [x] Rapikan header/filter card sesuai token preview.
- [x] Pisahkan filter dan tabel jadi 2 card; filter collapse (default tertutup di mobile, terbuka di desktop).
- [x] Rapikan tabel desktop (spacing, badge status, tombol aksi).
- [x] Tambah card list mobile (`#mobileList`) agar HP tidak tergantung tabel horizontal.
- [x] Highlight info penting di list: kode assignment (biru) + nama KRT tebal, kode anomali badge merah.
- [x] Rapikan modal konfirmasi (info assignment, card anomali, area data fasih, status badge).
- [x] Pastikan tombol simpan/hitung jumlah tetap berfungsi (tidak ubah JS alur) — ID/data-attr/JS flow tidak diubah.
- [ ] Cek mobile/responsive.
- [ ] Cek manual: buka modal, simpan parsial, simpan semua, CSRF refresh, filter jenis anomali.

Status: 🟡 sedang berjalan (styling + pola filter/mobile diterapkan, belum UAT manual)  
Catatan: kelas JS-dependent dipertahankan (`anom-item`, `is-saved/is-answered`, `badge-soft-warn/ok`, `data-*`). JS render sekarang mengisi tabel desktop dan card list mobile. 

### 2. Pilot 2 — Monitoring (pilih 1 halaman dulu)
Target utama disarankan: `app/Views/monitoring/monitoringAll.php`

- [x] Terapkan layout card/filter sesuai preview.
- [x] Pertahankan warna kategori chart lama (tidak diubah).
- [x] Tambah pola flip card “penjelasan angka” pada chart utama + timeline.
- [x] Pisahkan card: (1) anomali per wilayah, (2) total anomali/public/non public, (3) persentase total+public+non public+flag1/2/3, (4) timeline, (5) top 5 terpisah.
- [x] Rapikan header tabel Top 5.
- [x] Cek chart tetap render setelah perubahan markup (lint struktur; belum uji browser).
- [ ] Cek manual desktop/mobile.

Status: 🟡 sedang berjalan (struktur card dipisah, perlu UAT browser)  
Catatan: semua canvas ID/chart JS tidak diubah. Warna chart tetap palet lama. Flip card ditambah per kelompok card.

### 3. Kesimpulan AI
Target kemungkinan: `app/Views/identifikasi/kategorik.php` (dan view lain yang punya kesimpulan AI, jika ada)

- [ ] Audit view yang menampilkan kesimpulan AI.
- [ ] Terapkan card AI (ikon robot, badge AI, accent ungu).
- [ ] Tambah state loading/empty/gagal yang konsisten.
- [ ] Pastikan teks AI tetap dari data/flow existing.

Status: ⬜ belum mulai  
Catatan:

### 4. Chat
Target: `app/Views/anomali/konfirFasih.php` (modal chat)

- [ ] Audit markup chat existing.
- [ ] Terapkan bubble chat modern.
- [ ] Tambah gaya bubble AI ungu (jika ada pesan AI).
- [ ] Pastikan kirim/ambil chat existing tetap jalan.

Status: ⬜ belum mulai  
Catatan:

### 5. Accordion Konfirmasi Anomali Mobile
Target: `app/Views/anomali/listAnomali.php`, `app/Views/anomali/listAnomaliPart.php`, `app/Views/anomali/listAnomaliDetil.php` (sesuai struktur nyata)

- [ ] Audit struktur accordion/card existing.
- [ ] Terapkan urutan: id anomali → Deskripsi Anomali → Detil Anomali → Data Fasih → catatan → aksi.
- [ ] Tombol “Ubah Konfirmasi” pakai oranye solid.
- [ ] Pastikan form submit/JS existing tidak berubah.

Status: ⬜ belum mulai  
Catatan:

### 6. Monitoring lain (setelah pilot 2 lolos)
- [x] `app/Views/monitoring/monitoringSelc.php` (filter card + collapse global)
- [x] `app/Views/monitoring/monitoringPetugas.php` (filter card + collapse global)
- [ ] `app/Views/pengolahan/monitoring.php`
- [ ] `app/Views/seMonitoring/monitoringAll.php`
- [ ] `app/Views/seMonitoring/monitoringSelc.php`
- [ ] `app/Views/seMonitoring/monitoringNgibar.php`
- [ ] `app/Views/seMonitoring/monitoring_progres.php` (besar, risiko tinggi)
- [ ] View monitoring lain yang relevan setelah audit

Status: ⬜ belum mulai  
Catatan:

## Titik Melanjutkan Implementasi
**Lanjutkan dari sini:** Pilot 2 — `app/Views/monitoring/monitoringAll.php` (lanjutan) + UAT Pilot 1.

Langkah pertama saat lanjut:
1. UAT `/anomali/desktop` (filter collapse mobile/desktop, card list HP, buka modal, simpan 1/sebagian/semua, CSRF).
2. UAT `/monitoring` (chart render normal setelah dibungkus flip-card, tombol flip kanan atas, filter collapse).
3. Jika chart pecah karena wrapper flip, set min-height/width eksplisit pada container chart (jangan ubah JS chart).
4. Lanjut rapikan blok donut/KPI di `monitoringAll.php` atau lanjut Pilot 2 ke `monitoring/monitoringSelc.php`.
5. Update checklist/log di file ini.

## Migrasi Filter Accordion (global)
Pola standar (wajib untuk filter baru):
- tombol: `class="... app-filter-toggle" data-bs-target="#filterBodyX"`
- body: `id="filterBodyX" class="collapse app-filter-collapse"`
- JS global di `layout/template.php` mengatur default: desktop terbuka, mobile tertutup.

Status migrasi:
- [x] `app/Views/anomali/desktop.php`
- [x] `app/Views/pengolahan/index.php`
- [x] `app/Views/monitoring/monitoringAll.php` (filter collapse + flip card chart utama/timeline)
- [x] `app/Views/monitoring/monitoringSelc.php` (filter card + collapse global)
- [x] `app/Views/monitoring/monitoringPetugas.php` (filter card + collapse global)
- [ ] `app/Views/pengolahan/monitoring.php` (cek: tidak ada filter form)
- [x] `app/Views/anomali/listAnomali.php` (filter card + collapse global)
- [x] `app/Views/anomali/rekapAnom.php` (filter card + collapse global)
- [x] `app/Views/anomali/konfirmasiBulk.php` (filter card + collapse global)
- [x] `app/Views/anomali/konfirFasih.php` (pakai .app-filter-collapse; JS lokal default-collapse dihapus; label custom dipertahankan)
- [x] `app/Views/identifikasi/anades.php` (filter card+collapse, header/body card dipisah, tombol konfigurasi, tabel stat & sampel card-table thead ringan + pager footer, state awal/teks garbled dibersihkan)
- [x] `app/Views/identifikasi/kategorik.php` (filter card+collapse, tombol tautkan aturan dibersihkan, chart/table jadi card-header+card-body, tabel sampel card-table thead ringan + pager footer, blok Kesimpulan AI restyle robot+badge ungu)
- [ ] `app/Views/seMonitoring/*` (filter pages)
- [ ] `app/Views/manaj*` / `assigment` / `helpdesk` / lainnya yang punya filter

## Log Progres
| Tanggal | Item | Status | Catatan |
|---|---|---|---|
| 2026-12-21 | Rancangan + preview style | Selesai | `/style-preview` + `docs/rancangan-style-ui.md` siap. Belum apply ke modul nyata. |
| 2026-12-21 | Dokumen progres implementasi | Selesai | File ini dibuat. Titik lanjut: Pilot 1 `anomali/desktop.php`. |
| 2026-12-21 | Pilot 1 styling `anomali/desktop.php` | Sedang berjalan | Header/filter/tabel/modal dirapikan. Filter dipisah jadi card+collapse (mobile default tertutup). Tabel desktop + card list mobile. Highlight kode assignment/nama KRT/kode anomali. JS flow tidak diubah. Lint PHP lulus. Belum UAT browser. |
| 2026-12-21 | Global filter accordion + migrasi awal | Sedang berjalan | Tambah JS global `.app-filter-collapse` di `layout/template.php`. Migrasi: `anomali/desktop.php`, `pengolahan/index.php`. Halaman filter lain belum dimigrasi. |
| 2026-12-21 | Pilot 2 awal `monitoring/monitoringAll.php` | Sedang berjalan | Filter dipisah+collapse, chart utama & timeline dibungkus flip-card penjelasan angka, header tabel dirapikan. Warna chart/ID canvas/JS tidak diubah. Lint PHP lulus. Belum UAT browser. |
| 2026-12-21 | Pilot 2 fix layout `monitoringAll.php` | Sedang berjalan | Top 5 dipisah dari card chart. Card dikelompokkan: wilayah, total, persentase (total/public/nonpublic/flag1-3), timeline. Lint PHP lulus. |
| 2026-12-21 | Fix bug flip + chart flag monitoringAll.php | Sedang berjalan | Penyebab tombol balik: handler [data-flip] hanya ada di style_preview. Fix: handler delegated global di layout/template.php. Penyebab flag memanjang: canvas flag tanpa container tinggi tetap. Fix: bungkus persen/flag dalam .chart-box-sm tinggi 220px. Lint PHP lulus; perlu UAT browser. |

## Risiko / Catatan
- CSS global bisa memengaruhi halaman yang belum diaudit.
- Halaman monitoring besar (`seMonitoring/monitoring_progres.php`) butuh perubahan hati-hati karena banyak chart/markup.
- Flip card butuh `min-height` yang cukup saat konten belakang panjang.
- Belum ada UAT browser; validasi saat ini baru lint PHP.
