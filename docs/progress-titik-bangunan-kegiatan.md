# Progress Titik Bangunan Kegiatan

Status pengembangan fitur **Titik Bangunan per Kegiatan** (PPL menitikkan bangunan di sub SLS pada kegiatan aktif).

## Ringkasan tahap

| Tahap | Cakupan | Status | Bukti |
|---|---|---|---|
| T0 | Preflight & kunci keputusan (nama tabel, unik, scope, ekspor QGIS) | ✅ | `docs/rancangan-titik-bangunan-kegiatan.md` |
| T1 | Skema DB `titik_bangunan_kegiatan` | ✅ | `docs/runbook-titik-bangunan-kegiatan.sql` |
| T2 | Model + aturan peran + test | ✅ | `app/Models/TitikBangunanKegiatanModel.php`, `tests/unit/TitikBangunanKegiatanModelTest.php` (9 tes hijau) |
| T3 | Controller + routes (JSON CRUD + boundary) | ✅ | `app/Controllers/TitikBangunan.php`, `app/Config/Routes.php` |
| T4 | UI peta mobile-first (dropdown, marker drag, modal tambah/edit) | ✅ | `app/Views/titikBangunan/index.php`, sidebar entry |
| T5 | Mode pantau PML/Koseka + auto-poll 20 dtk | ✅ | `app/Views/titikBangunan/index.php` (auto-poll + Segarkan Titik untuk semua peran) |
| T6 | Ekspor CSV/GeoJSON/batas SLS (admin-organik) | ✅ | 3 endpoint + tombol di kartu T6 |
| T6b | Ekspor gambar JPG/PNG client-side (Esri/OSM CORS) | ✅ | Tombol JPG/PNG 2× + canvas composer di view |
| T6c | Revisi ekspor mengikuti template QGIS `PETA WSS` (A4 potret, logo, judul nama kegiatan, legenda, label No. Bangunan) | ✅ | Komposisi halaman sesuai `docs/template peta.qgz`, label nomor titik, blok admin, north arrow + skala |
| T6d | Orientasi kertas otomatis (landscape/potret), frame ID SLS tidak keluar kertas, logo+judul BPS 2 baris italic Arial aspect dipertahankan, batas sub SLS menggambar semua ring (outer+hole), nomor bangunan langsung angka & font lebih kecil | ✅ | Layout dinamis `chooseLayout()` dari panjang vs tinggi extent (meter). Legend right (landscape) vs bottom (portrait). Logo h=18 mm, w≈24 mm (rasio svg 68:51). `drawGeometry` perbaiki: stroke per outer, fill `evenodd` gabungan. |
| T7 | Hardening & uji | ⏳ siap verifikasi (lihat §Ceklist) | — |

Catatan:
- Pengembangan sebelumnya (catatan-perbaikan) tidak dicampur; dianggap selesai.
- Semua endpoint tetap dalam grup route `activeRole:superadmin,admin,operator,mitra`; validasi tulis/unduh tetap inline di controller.

## Unit test status

```
vendor\bin\phpunit
PHPUnit 10.5.63 by Sebastian Bergmann and contributors.
....................................                              36 / 36 (100%)
Tests: 36, Assertions: …, PHPUnit Warnings: 1
```

(Jumlah test terlihat pada satu layar di atas; PHPUnit warning hanya soal "No code coverage driver available", bukan kegagalan.)

## Struktur file ringkas

- `app/Models/TitikBangunanKegiatanModel.php` — peran/validasi + `findExportRows`, `bolehEkspor`.
- `app/Controllers/TitikBangunan.php` — `index`, `points`, `boundary`, `store`, `update`, `delete`, `exportCsv`, `exportGeojson`, `exportBoundary`.
- `app/Config/Routes.php` — grup `titik-bangunan`.
- `app/Views/titikBangunan/index.php` — UI mobile-first + auto-poll + ekspor gambar.
- `app/Views/layout/sidebar.php` — entri menu.
- `tests/unit/TitikBangunanKegiatanModelTest.php` — 9 tes unit.
- `tests/_support/Database/Migrations/2026-12-01-000000_titik_bangunan_kegiatan_tables.php` — fixture test.

## Endpoint yang tersedia

| Method | Path | Akses |
|---|---|---|
| GET | `/titik-bangunan` | superadmin, admin, operator, mitra (PPL/PML/Koseka yang ditugaskan) |
| GET | `/titik-bangunan/points?id_wilayah=…` | lokasi + lihat |
| GET | `/titik-bangunan/boundary?id_wilayah=…` | lokasi + lihat |
| POST | `/titik-bangunan/store` | PPL pada wilayah + kegiatan aktif |
| POST | `/titik-bangunan/update/{id}` | PPL pada wilayah + kegiatan aktif |
| POST | `/titik-bangunan/delete/{id}` | PPL pada wilayah + kegiatan aktif |
| GET | `/titik-bangunan/export-csv?id_wilayah=…` | organik (superadmin/admin/operator) |
| GET | `/titik-bangunan/export-geojson?id_wilayah=…` | organik |
| GET | `/titik-bangunan/export-boundary?id_wilayah=…` | organik |

## Ceklist T7 (manual)

Pengujian berikut **tidak dilakukan oleh AI** (butuh login ke server dan user nyata). Harus dijalankan admin/organik atau operator dengan penduduk langsung.

### 1. Isolasi lintas wilayah
1. Login sebagai PPL A pada sub SLS W1 di kegiatan K1.
2. Buka `/titik-bangunan` — dropdown hanya memuat W1 (bukan W2 dst.).
3. Curi URL endpoint: `GET /titik-bangunan/points?id_wilayah=W2` → harus 403 `"Wilayah bukan tugas Anda."`.
4. Coba POST `store` dengan `id_wilayah=W2` → harus 403 `"Wilayah ini bukan tugas PPL Anda pada kegiatan aktif."`.

### 2. Kolaborasi PPL wilayah sama
1. Pastikan ada 2 PPL di sub SLS W1, kegiatan K1 (kasus jarang, biasanya 1 PPL/sub SLS).
2. Login PPL A → tambah titik no_bangunan `01`, KRT `Budi`.
3. Login PPL B pada W1 → titik no. 01 tampil → geser marker → simpan otomatis (`dragend`).
4. Tambah titik no. 02 dari PPL B → sukses.

### 3. Unik `no_bangunan` per wilayah+kegiatan
1. PPL A tambah no_bangunan `01` di W1, K1.
2. Coba tambah no_bangunan `01` lagi di W1, K1 → pesan ramah `"Nomor bangunan sudah dipakai untuk wilayah + kegiatan ini."` (UI), atau errno 1062.
3. Coba tambah no_bangunan `01` di **W2,K1** atau **W1,K2** → harusnya sukses (unik hanya dalam scope).

### 4. Mobile UX (HP, layar kecil)
1. Buka `/titik-bangunan` di HP Chrome/Safari.
2. Pilih sub SLS → peta muat + boundary (kalau ada).
3. Mode Tambah ON → tap peta → modal muncul, tombol ≥44 px.
4. Geser marker via sentuh → `dragend` save otomatis.
5. Buka daftar titik → tap item → peta fokus dan popup terbuka.
6. Rotate portrait/landscape → ukuran peta menyesuaikan (sudah ada `map.invalidateSize()` 300 ms setelah load).

### 5. Tanpa izin GPS
1. Matikan izin lokasi di browser/OS.
2. Klik "Lokasi Saya" → status menampilkan "Gagal mengambil lokasi: User denied geolocation".
3. Pasti bisa tetap tambah titik manual via tap peta.

### 6. Boundary kosong
1. Pilih sub SLS yang belum punya baris di `wilayah_geojson`.
2. Peta tetap tampil + titik tetap termuat; hanya tanpa outline.
3. Tombol "Batas SLS (GeoJSON)" di kartu T6 → unduh → server memberi 404 `"Boundary tidak tersedia untuk sub SLS ini."`.

### 7. Ekspor gambar (T6b)
1. Login organik (`superadmin`/`admin`/`operator`) di laptop/desktop (HP juga harusnya jalan tapi lebih lambat).
2. Pilih sub SLS dengan beberapa titik.
3. Klik **JPG (1920×1080)** → menunggu progres → file `titik-bangunan-kegK-SUBSLS-…jpg` terdownload.
4. Buka di penampil gambar → peta satelit Esri + outline biru + titik merah + footer sub-SLS/tanggal.
5. Ulangi dengan **PNG 2×** → file lebih besar.
6. Coba dengan **OpenStreetMap** sebagai sumber tile → hasilnya roadmap.

### 8. Regresi
1. Buka modul catatan perbaikan, peta, SE monitoring, dll — dipercaya tidak terdampak (pengembangan dipisah).
2. `vendor\bin\phpunit` masih 36 hijau.

## Deployment

- Runbook T1: `docs/runbook-titik-bangunan-kegiatan.sql`
  - Preflight → Gate → Deploy → Postcheck (sesuai header runbook).
- Tidak menyentuh runbook catatan perbaikan atau `rename-status-dijawab`.
- View/Sidebar/Route/Controller/Model ditambah/diubah secara atomik; tidak ada penamaan ulang kolom pada tabel existing.

## Risiko yang masih terbuka

- `wilayah_geojson.idsubsls` adalah asumsi nama kolom; jika DB live berbeda, sesuaikan di controller `TitikBangunan::boundary` dan `TitikBangunan::exportBoundary`.
- Hasil ekspor gambar T6b mungkin **terlihat berbeda** dari peta live karena tile sumber beda (Esri/OSM) dibanding Google Hybrid.
- Polling 20 dtk pada T5 bersifat hardcoded; belum masuk konfigurasi.

## Definisi selesai

Sesuai plan di §10: T1–T7 gate lulus, tidak ada regresi pada fitur existing, dan semua UI/akses diverifikasi oleh admin/organik secara manual.
