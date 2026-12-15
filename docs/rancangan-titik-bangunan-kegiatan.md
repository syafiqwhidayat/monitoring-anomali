# Rancangan Pengembangan Bertahap — Titik Bangunan Kegiatan

Status: **rancangan disepakati untuk mulai dibangun**. Pengembangan sebelumnya (catatan perbaikan) dianggap **sudah selesai** dan tidak dicampur.

## 1. Ringkasan

Fitur baru agar **PPL** bisa menitikkan bangunan di lapangan per **kegiatan aktif** dan per **wilayah tugas (sub SLS)**.

Keputusan yang sudah dikunci:
- Tabel baru: **`titik_bangunan_kegiatan`** (bukan `titik_bangunan`, bukan `assigment`, bukan `se_bangunan`).
- `no_bangunan` **unik per (`id_wilayah`, `id_kegiatan`)**.
- PPL di wilayah+kegiatan yang sama boleh edit/hapus titik (biasanya hanya 1 PPL per sub SLS).
- Server **tanpa QGIS** (cPanel). Export otomatis PNG server-side **tidak dipakai**. Yang disediakan: **unduhan GeoJSON/CSV** agar admin bisa render sendiri di QGIS pakai template existing `docs/template peta.qgz` (layout `Layout WSS`).
- **Mobile-first**: harus nyaman dipakai lewat HP.

## 2. Tujuan & ruang lingkup

- PPL mencatat titik bangunan: **nomor bangunan** + **nama KRT** + koordinat.
- Titik bisa diambil dari **lokasi GPS saat ini** (patokan) atau **ditaruh manual** di peta.
- Titik **mudah digeser** (drag) agar presisi.
- PML/Koseka bisa melihat update titik bangunan untuk pengecekan.
- Admin/Organik bisa mengunduh data (GeoJSON/CSV) + filter wilayah untuk dirender di QGIS dengan template `Layout WSS`.

Di luar ruang lingkup tahap ini:
- Render PNG otomatis di server (tidak ada QGIS).
- Mengubah data `assigment` / `se_bangunan` / fitur catatan perbaikan.

## 3. Peran & hak akses

Acuan peran penugasan: tabel `wilayah_tugas` untuk `session('aktif_kegiatan')` (pola sama dengan `CatatanPerbaikanModel`).

| Aksi | Siapa | Aturan |
|---|---|---|
| Lihat peta & titik | PPL/PML/Koseka yang ditugaskan | Hanya `id_wilayah` yang dia pegang di `wilayah_tugas` untuk kegiatan aktif |
| Tambah titik | PPL yang ditugaskan | Hanya wilayah tugas PPL sendiri |
| Edit/hapus/geser titik | PPL yang ditugaskan pada **wilayah+kegiatan yang sama** | Validasi server-side: user adalah PPL wilayah tsb; bukan cek "pemilik baris" saja |
| Pantau update (read-only) | PML/Koseka yang ditugaskan | Wilayah tugasnya saja; tanpa tombol tulis |
| Lihat semua + unduh GeoJSON/CSV | `superadmin,admin,operator` (organik) | Semua wilayah, difilter kegiatan/wilayah |
| Akses route | `activeRole:superadmin,admin,operator,mitra` | Aksi tulis/unduh dibatasi lagi di controller |

Catatan penting: walau route mengizinkan role mitra, izin nyata tetap ditentukan oleh baris `wilayah_tugas` + `id_kegiatan` aktif (server-side).

## 4. Model data

### Tabel baru: `titik_bangunan_kegiatan`

| Kolom | Tipe (usulan) | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT PK | |
| `id_kegiatan` | INT NOT NULL | scope kegiatan |
| `id_wilayah` | VARCHAR(16) NOT NULL | scope sub SLS / wilayah_tugas |
| `no_bangunan` | VARCHAR(20) NOT NULL | nomor bangunan |
| `nama_krt` | VARCHAR(255) NOT NULL | nama KRT |
| `latitude` | DECIMAL(10,7) NOT NULL | |
| `longitude` | DECIMAL(10,7) NOT NULL | |
| `sumber_koordinat` | ENUM('gps','manual','geser') NOT NULL DEFAULT 'manual' | jejak cara penentuan (opsional di UI, berguna audit) |
| `id_pembuat` | INT NOT NULL | user pembuat awal |
| `id_pengubah` | INT NULL | user terakhir yang ubah |
| `date_created` | DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP | |
| `date_updated` | DATETIME NULL ON UPDATE CURRENT_TIMESTAMP | |

Index/constraint:
- `PRIMARY KEY (id)`
- `UNIQUE KEY uk_tbk_wil_keg_no (id_wilayah, id_kegiatan, no_bangunan)` — **wajib** (keputusan user)
- `KEY idx_tbk_keg_wil (id_kegiatan, id_wilayah)`
- `KEY idx_tbk_pembuat (id_pembuat)`

Tanpa FK keras (mengikuti pola schema existing). Engine `InnoDB`, charset `utf8mb4`.

### Beda dengan tabel lain
- `assigment`: data penugasan/anomali; tidak dipakai untuk titik bangunan.
- `se_bangunan`: titik bangunan hasil upload cakupan SE (global per idsubsls). Fitur ini tidak menulis ke `se_bangunan`.

## 5. Desain UX (mobile-first / HP)

Prinsip wajib:
- Layout responsif (Bootstrap/Tabler existing), nyaman dipakai di layar HP.
- Peta memakai tinggi viewport (`vh`) agar area sentuh besar; kontrol penting mudah dijangkau jempol.
- Tombol utama besar (min tinggi ~44px): "Tambah titik", "Lokasi saya", "Simpan".
- Form tambah/edit sederhana (bottom-sheet / card di bawah peta / modal ringan), field hanya: nomor bangunan, nama KRT, koordinat (readonly/auto).
- Marker **draggable** (touch-friendly Leaflet). Saat drag tampilkan lat/lng agar presisi.
- Ada marker/popup "lokasi saya sekarang" sebagai patokan; **tidak otomatis menyimpan** titik.
- Klik/tap peta = siapkan titik baru (manual). Konfirmasi sebelum simpan.
- Daftar titik (list ringkas) di bawah/side untuk akses cepat saat layar kecil (tap item = fokus ke marker).
- Hindari tabel lebar; gunakan card/list pada mobile.

Pola teknis yang dipakai ulang: Leaflet sudah ada (`peta/index.php`), `navigator.geolocation` sudah ada, fetch JSON pola existing.

## 6. Unduhan data untuk QGIS (pengganti export PNG server)

Karena server tidak punya QGIS, admin/organik mengunduh data lalu render di QGIS desktop:

- **CSV**: kolom minimal `id_kegiatan,id_wilayah,kd_kab,kd_kec,kd_des,kd_sls,kd_subsls,nm_sls,no_bangunan,nama_krt,latitude,longitude,sumber_koordinat,date_updated`.
- **GeoJSON**: `FeatureCollection` Point dengan properties yang sama (koordinat `[longitude, latitude]`).
- Filter unduhan: kegiatan + wilayah (kab/kec/des/sls/subsls) agar sesuai area yang mau dirender.
- Opsi unduhan juga menyertakan **batas SLS geojson** untuk wilayah terpilih (ambil dari `wilayah_geojson` yang sudah ada) agar mudah dipakai di QGIS.
- Di UI admin ada petunjuk singkat: "Unduh CSV/GeoJSON lalu buka `docs/template peta.qgz` (Layout WSS) di QGIS, arahkan sumber data ke file unduhan." (petunjuk teks saja; tidak perlu automasi QGIS).

## 7. Rancangan bertahap (untuk build dengan AI bertahap)

Setiap tahap punya gate. Kerjakan urut; jangan lompat ke tahap berikut sebelum gate lulus.

### T0 — Preflight & kunci keputusan (selesai di dokumen ini)
- [x] Nama tabel: `titik_bangunan_kegiatan`.
- [x] Unik: `(id_wilayah, id_kegiatan, no_bangunan)`.
- [x] Hak edit: PPL di wilayah+kegiatan sama boleh edit.
- [x] Export: GeoJSON/CSV download (tanpa QGIS server).
- [x] Mobile-first.
- [ ] Cek DB live: tabel `wilayah_geojson` tersedia dan berisi geojson SLS target.
- [ ] Cek DB live: nama kolom/tipe aktual `wilayah`/`wilayah_tugas` sesuai asumsi.

**Gate T0:** keputusan di atas disetujui; cek DB live untuk geojson/wilayah dilakukan sebelum T1/T4.

### T1 — Skema DB (runbook SQL)
Output:
- `docs/runbook-titik-bangunan-kegiatan.sql` (baru; tidak mengubah runbook catatan perbaikan).
- SQL: `CREATE TABLE IF NOT EXISTS titik_bangunan_kegiatan (...)` + index + unique key.
- Postcheck: `SHOW TABLES LIKE 'titik_bangunan_kegiatan'`, `SHOW INDEX`.

**Gate T1:** tabel ada di DB dev; unique key aktif (uji insert duplikat no_bangunan pada wilayah+kegiatan sama harus gagal).

**Prompt AI tahap ini:** "Buat file SQL runbook T1 untuk tabel `titik_bangunan_kegiatan` sesuai rencana, termasuk postcheck & rollback aman."

### T2 — Model + aturan akses + test
Output:
- `app/Models/TitikBangunanKegiatanModel.php`.
- Method minimal: `getPeranKegiatan($idKegiatan,$idUser)`, `wilayahPpl($idKegiatan,$idUser)`, `wilayahTugas($idKegiatan,$idUser,$peran=[])`, `bolehLihat($idKegiatan,$idUser,$role)`, `bolehKelolaWilayah($idKegiatan,$idUser,$idWilayah)`, `listByWilayah($idKegiatan,$idWilayah)`, validasi unik no_bangunan.
- Test: `tests/unit/TitikBangunanKegiatanModelTest.php`.

**Gate T2:** test lulus; PPL hanya boleh kelola wilayah PPL-nya; PML/Koseka boleh lihat wilayah tugasnya tapi tidak kelola.

**Prompt AI tahap ini:** "Implement T2 dari `C:\Users\BPS\.opencode\plan\titik-bangunan-kegiatan.md` saja: model + unit test, jangan buat UI/route."

### T3 — Controller + routes (JSON CRUD)
Output:
- `app/Controllers/TitikBangunan.php` (atau `TitikBangunanKegiatan.php`).
- `app/Config/Routes.php` grup `/titik-bangunan`.
- Endpoint:
  - `GET /titik-bangunan` (halaman)
  - `GET /titik-bangunan/points?id_wilayah=...` (JSON list, scoped kegiatan aktif)
  - `POST /titik-bangunan/store` (PPL)
  - `POST /titik-bangunan/update/{id}` (PPL, wilayah+kegiatan sama)
  - `POST /titik-bangunan/delete/{id}` (PPL, wilayah+kegiatan sama)

Validasi server-side (wajib):
- auth + activeRole route.
- `id_wilayah` harus milik PPL pada kegiatan aktif.
- `no_bangunan` wajib, unik per wilayah+kegiatan (tangani DB duplicate dengan pesan ramah).
- lat/lng numerik & dalam rentang valid.
- record update/delete harus milik `id_kegiatan` aktif dan `id_wilayah` yang boleh dikelola.

**Gate T3:** endpoint JSON bisa CRUD via request terautentikasi; akses silang wilayah ditolak.

**Prompt AI tahap ini:** "Implement T3 dari plan: routes + controller CRUD JSON + validasi akses, tanpa UI peta dulu."

### T4 — UI peta PPL (mobile-first)
Output:
- `app/Views/titikBangunan/index.php` (+ JS inline/CSS seperlunya, pola existing).
- Menu/sidebar entry (untuk role yang relevan).
- Fitur UI:
  - dropdown wilayah tugas (hanya wilayah milik user sesuai peran).
  - peta Leaflet + boundary SLS (`wilayah_geojson`) bila ada.
  - tombol "Lokasi saya" (patokan GPS, tidak auto-simpan).
  - tambah titik manual (tap peta) dengan form no_bangunan + nama_krt.
  - marker draggable + simpan saat dragend.
  - edit/hapus via popup/card.
  - list/card titik untuk mobile.

**Gate T4:** PPL di HP bisa tambah, geser, edit, hapus titik di wilayah tugasnya; PPL wilayah lain tidak bisa.

**Prompt AI tahap ini:** "Implement T4 dari plan: UI peta mobile-first untuk PPL, pakai endpoint T3. Jangan ubah fitur lain."

### T5 — Mode pantau PML/Koseka
Output:
- mode read-only di halaman yang sama (deteksi hak kelola).
- PML/Koseka lihat wilayah tugasnya; marker tanpa drag/simpan.
- polling ringan (mis. 15–30 detik) + tombol refresh manual untuk melihat update.

**Gate T5:** PML/Koseka bisa melihat titik wilayah tugasnya; tidak bisa tambah/edit/hapus/geser.

**Prompt AI tahap ini:** "Implement T5 dari plan: mode read-only + polling untuk PML/Koseka."

### T6 — Unduhan GeoJSON/CSV (Admin/Organik)
Output:
- endpoint unduh:
  - `GET /titik-bangunan/export-csv?...`
  - `GET /titik-bangunan/export-geojson?...`
  - (opsional) `GET /titik-bangunan/export-boundary-geojson?...` (ambil boundary SLS terpilih dari `wilayah_geojson`)
- tombol unduh di UI (hanya admin/organik).
- petunjuk singkat pemakaian QGIS template `docs/template peta.qgz` (Layout WSS).

**Gate T6:** admin/organik bisa unduh CSV/GeoJSON terfilter; file bisa dibuka di QGIS; mitra tidak bisa unduh semua wilayah.

**Prompt AI tahap ini:** "Implement T6 dari plan: export CSV/GeoJSON + boundary geojson download, tanpa QGIS server."

### T7 — Hardening & uji
- [ ] Uji PPL A tidak bisa akses wilayah PPL B.
- [ ] Uji PPL wilayah sama bisa edit titik.
- [ ] Uji unik no_bangunan per wilayah+kegiatan (pesan error ramah).
- [ ] Uji mobile (layar kecil): tambah/geser/simpan nyaman.
- [ ] Uji tanpa GPS permission (manual tetap bisa).
- [ ] Uji boundary tidak ada: peta tetap jalan, titik tetap bisa.
- [ ] Uji tidak ada regresi ke `assigment`/`se_bangunan`.

**Gate T7:** checklist uji lolos.

## 8. Keamanan & validasi minimum

- Semua aksi tulis: cek server-side peran PPL + kepemilikan wilayah tugas pada kegiatan aktif.
- Jangan percaya `id_wilayah`/`id_kegiatan` dari client tanpa validasi.
- Gunakan `esc()` saat render; JSON response untuk endpoint AJAX.
- CSRF sesuai pola app (fetch dengan token seperti modul chat existing).
- Koordinat: latitude -90..90, longitude -180..180; tolak null/NaN.

## 9. Risiko / catatan

- GPS HP bisa meleset; karena itu ada mode geser manual + tampilkan lokasi sekarang hanya sebagai patokan.
- `wilayah_geojson` mungkin belum lengkap untuk semua SLS: fitur titik tetap harus bisa jalan (tanpa boundary).
- Duplikat nomor bangunan akan ditolak oleh unique key; UI harus menampilkan pesan jelas.
- Tanpa QGIS server, PNG final dibuat manual di QGIS desktop oleh admin dari file unduhan (ini keputusan yang dipilih).

## 10. Definisi selesai

Fitur dianggap selesai bila T1–T7 lolos gate: PPL bisa menitikkan/menggeser titik bangunan di HP per wilayah tugas+kegiatan, PML/Koseka bisa memantau, admin/organik bisa unduh GeoJSON/CSV untuk render di QGIS template WSS, dan tidak ada regresi pada fitur existing.
