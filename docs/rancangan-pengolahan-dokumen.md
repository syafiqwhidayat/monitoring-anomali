# Rancangan Pengembangan Bertahap — Menu Pengolahan Dokumen

Status: **rancangan awal (belum diimplementasi)**. Fitur titik bangunan dianggap stabil; pengembangan ini terpisah.

## 1. Ringkasan

Menu baru **Pengolahan** untuk mengatur alur dokumen dari lapangan per **kegiatan aktif**. Petugas pengolahan menandai status dokumen (masuk SM/IPDS/diolah/clean) dan sistem mencatat siapa yang mengentri/menclean. Admin menyiapkan definisi jenis dokumen dan sampel di awal.

Submenu (menu **Pengolahan**):
- **Input Progres Pengolahan** (`/pengolahan`) — pilih jenis & wilayah, ubah status sampel (SM, IPDS, Diolah, Clean).
- **Manajemen Pengolahan** (`/pengolahan/manajemen`) — khusus `superadmin`/`admin`: jenis dokumen, penugasan petugas (email), generate/tambah sampel.

**Monitoring Pengolahan** berada di menu **Monitoring** (`/pengolahan/monitoring`) — rekap progres per sub SLS/jenis.

## 2. Keputusan (sudah dikunci)

- Akses menu: **petugas pengolahan** + **organik**. `admin` dan `superadmin` pasti punya akses. `operator` (organik) ikut punya akses.
- Petugas pengolahan direpresentasikan sebagai **group Shield `mitra` + tabel penugasan `pengolahan_petugas`** (per kegiatan, **tanpa wilayah tugas**). Akses nyata dicek server-side oleh controller/model, bukan hanya filter route.
- Definisi jenis dokumen + jumlah sampel berlaku **per kegiatan**. Jumlah yang didefinisikan = **jumlah maksimal**. Tiap sub SLS mengikuti definisi yang sama, tapi jumlah sampel yang dibuat bisa **lebih sedikit** (`N <= jumlah_maks`).
- `no_bangunan` pada sampel = **teks bebas** (opsional), tidak divalidasi ke `titik_bangunan_kegiatan`.
- `kode` jenis dokumen **unik per kegiatan** (contoh `SE2026`, `SPKRT-L` boleh sama di kegiatan lain).
- Status dokumen tidak harus berurutan. Jika `Diterima IPDS` dicentang, otomatis dianggap `Diterima SM`.

## 3. Tujuan & ruang lingkup

- Admin mendefinisikan **jenis dokumen** per kegiatan: kode, nama, jumlah maksimal sampel.
- Admin menugaskan **petugas pengolahan** per kegiatan.
- Admin (atau operator/petugas pengolahan) membuat sampel dokumen per sub SLS: `no_sampel` (1..N), `no_bangunan` (opsional), `no_rt` (opsional), `nama_krt` (opsional).
- Petugas pengolahan memantau/mengubah status alur dokumen.
- Sistem mencatat petugas yang menandai **diolah (entri)** dan **clean**.
- **Monitoring Pengolahan** menampilkan rekap progres per sub SLS/jenis: total sampel, diterima SM, diterima IPDS, diolah, clean, dan persentase clean (minimum).

Di luar ruang lingkup tahap ini:
- Histori/log perubahan status per-kejadian (audit trail penuh). Tahap ini pakai 4 flag + petugas/waktu terakhir.
- Validasi `no_bangunan` ke titik bangunan.
- Penugasan petugas pengolahan per wilayah (sengaja tidak ada).

## 4. Peran & hak akses

| Aksi | Siapa | Aturan |
|---|---|---|
| Lihat menu & data pengolahan (termasuk Monitoring Pengolahan) | Organik (`superadmin,admin,operator`) atau mitra yang terdaftar di `pengolahan_petugas` untuk kegiatan aktif | Server-side |
| Definisi jenis dokumen (tambah/edit/hapus) | `superadmin,admin` (dan `operator` bila disepakati; default: admin/superadmin) | Server-side |
| Tugaskan petugas pengolahan per kegiatan | `superadmin,admin` | Server-side |
| Generate/tambah sampel dokumen | Organik atau petugas pengolahan yang ditugaskan pada kegiatan | Jika belum didefinisikan admin, operator/petugas bisa tambah satu-per-satu |
| Ubah status dokumen | Organik atau petugas pengolahan yang ditugaskan pada kegiatan | Catat petugas entri/clean otomatis |
| Akses route | `activeRole:superadmin,admin,operator,mitra` | Aksi nyata dibatasi lagi di controller/model |

Catatan: petugas pengolahan **tanpa wilayah tugas**. Default akses data: melihat semua dokumen dalam **kegiatan yang ditugaskan** (bukan dibatasi wilayah_tugas). Jika nanti perlu pembatasan wilayah, tambah scope terpisah (bukan tahap ini).

## 5. Model data

### 5.1 `pengolahan_jenis_dokumen`

Definisi jenis dokumen per kegiatan.

| Kolom | Tipe (usulan) | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT PK | |
| `id_kegiatan` | INT NOT NULL | scope kegiatan |
| `kode` | VARCHAR(30) NOT NULL | contoh `SE2026`, `SPKRT-L` |
| `nama` | VARCHAR(150) NOT NULL | nama/label jenis dokumen |
| `jumlah_maks` | SMALLINT UNSIGNED NOT NULL | jumlah maksimal sampel (mis. 10) |
| `id_pembuat` | INT NULL | |
| `date_created` | DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP | |
| `date_updated` | DATETIME NULL ON UPDATE CURRENT_TIMESTAMP | |

Index/constraint:
- `PRIMARY KEY (id)`
- `UNIQUE KEY uk_pjd_keg_kode (id_kegiatan, kode)`
- `KEY idx_pjd_keg (id_kegiatan)`

### 5.2 `pengolahan_dokumen`

Satu baris = satu dokumen sampel per (jenis, wilayah/sub SLS).

| Kolom | Tipe (usulan) | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT PK | |
| `id_kegiatan` | INT NOT NULL | denormalisasi untuk filter cepat |
| `id_jenis` | INT NOT NULL | FK logis ke `pengolahan_jenis_dokumen.id` |
| `id_wilayah` | VARCHAR(16) NOT NULL | sub SLS/wilayah |
| `no_sampel` | SMALLINT UNSIGNED NOT NULL | nomor urut sampel, 1..N |
| `no_bangunan` | VARCHAR(20) NULL | opsional, teks bebas |
| `no_rt` | VARCHAR(20) NULL | opsional |
| `nama_krt` | VARCHAR(255) NULL | opsional |
| `diterima_sm` | TINYINT(1) NOT NULL DEFAULT 0 | dokumen masuk SM |
| `diterima_ipds` | TINYINT(1) NOT NULL DEFAULT 0 | dokumen masuk IPDS |
| `diolah` | TINYINT(1) NOT NULL DEFAULT 0 | dokumen diolah/entri |
| `clean` | TINYINT(1) NOT NULL DEFAULT 0 | dokumen clean |
| `id_petugas_entri` | INT NULL | diisi saat `diolah` dicentang |
| `waktu_entri` | DATETIME NULL | |
| `id_petugas_clean` | INT NULL | diisi saat `clean` dicentang |
| `waktu_clean` | DATETIME NULL | |
| `id_pembuat` | INT NULL | |
| `id_pengubah` | INT NULL | |
| `date_created` | DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP | |
| `date_updated` | DATETIME NULL ON UPDATE CURRENT_TIMESTAMP | |

Index/constraint:
- `PRIMARY KEY (id)`
- `UNIQUE KEY uk_pdok_jenis_wil_sampel (id_jenis, id_wilayah, no_sampel)`
- `KEY idx_pdok_keg_jenis (id_kegiatan, id_jenis)`
- `KEY idx_pdok_keg_wil (id_kegiatan, id_wilayah)`
- `KEY idx_pdok_entri (id_petugas_entri)`
- `KEY idx_pdok_clean (id_petugas_clean)`

### 5.3 `pengolahan_petugas`

Penugasan petugas pengolahan per kegiatan (tanpa wilayah).

| Kolom | Tipe (usulan) | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT PK | |
| `id_kegiatan` | INT NOT NULL | |
| `id_user` | INT NOT NULL | user mitra petugas pengolahan |
| `id_pembuat` | INT NULL | admin yang menugaskan |
| `date_created` | DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP | |

Index/constraint:
- `PRIMARY KEY (id)`
- `UNIQUE KEY uk_ppet_keg_user (id_kegiatan, id_user)`
- `KEY idx_ppet_user (id_user)`

Tanpa FK keras (mengikuti pola schema existing). Engine `InnoDB`, charset `utf8mb4`.

## 6. Aturan status (sederhana)

Status disimpan sebagai 4 flag; tidak ada validasi urutan ketat.

| Aksi | Efek |
|---|---|
| Centang `Diterima IPDS` | Set `diterima_ipds=1` **dan** `diterima_sm=1` |
| Lepas `Diterima IPDS` | Set `diterima_ipds=0` saja (`diterima_sm` tetap, karena bisa memang sudah masuk SM) |
| Centang `Diterima SM` | Set `diterima_sm=1` |
| Lepas `Diterima SM` | Set `diterima_sm=0`; jika `diterima_ipds=1` maka `diterima_ipds` juga ikut `0` (konsistensi) |
| Centang `Diolah` | Set `diolah=1`, isi `id_petugas_entri` = user aktif, `waktu_entri` = now |
| Lepas `Diolah` | Set `diolah=0`, kosongkan `id_petugas_entri`/`waktu_entri` |
| Centang `Clean` | Set `clean=1`, isi `id_petugas_clean` = user aktif, `waktu_clean` = now |
| Lepas `Clean` | Set `clean=0`, kosongkan `id_petugas_clean`/`waktu_clean` |

Aturan ini dijalankan di server-side (model/service), bukan hanya JS.

## 7. Alur kerja (UX ringkas)

### Admin / setup
1. Pilih kegiatan aktif.
2. Tab **Jenis Dokumen**: tambah kode + nama + jumlah maksimal (mis. `SPKRT-L`, 10). Bisa beberapa jenis.
3. Tab **Petugas Pengolahan**: pilih user mitra yang ditugaskan untuk kegiatan ini.
4. Tab **Sampel Dokumen**: pilih sub SLS + jenis dokumen → klik "Generate sampel" dengan `N` (default = `jumlah_maks`, boleh lebih kecil). Sistem membuat baris `no_sampel 1..N` (skip yang sudah ada). Admin bisa isi `no_bangunan/no_rt/nama_krt` sekaligus atau nanti.

### Petugas pengolahan / operator
1. Pilih sub SLS + jenis dokumen.
2. Lihat daftar sampel (kartu/list mobile, pagination 10).
3. Centang status per dokumen; sistem simpan otomatis/klik simpan baris.
4. Tambah sampel satu-per-satu jika belum ada definisi/admin belum generate.

### Monitoring Pengolahan (submenu)
- Filter: kegiatan aktif (default), jenis dokumen, opsional wilayah (kab/kec/des/sls).
- Tabel/kartu rekap per sub SLS: total sampel, jumlah diterima SM, diterima IPDS, diolah, clean, % clean.
- Baris bisa diklik untuk membuka workspace sub SLS terkait (opsional, tahap lanjut).

## 8. Rancangan bertahap

| Tahap | Output | Gate |
|---|---|---|
| **P0** | Keputusan dikunci (selesai) | OK |
| **P1 — Akses & konteks kegiatan** | Routes `pengolahan` (`activeRole:superadmin,admin,operator,mitra`); helper akses model/controller; `BaseController` + `KegiatanCell` menggabungkan kegiatan dari `pengolahan_petugas` untuk mitra; menu sidebar "Pengolahan" (dropdown) dengan submenu **Pengolahan Dokumen** dan **Monitoring Pengolahan** | Mitra biasa ditolak; petugas pengolahan (mitra terdaftar, tanpa wilayah_tugas) bisa masuk dan punya `aktif_kegiatan` |
| **P2 — Schema DB** | `docs/runbook-pengolahan-dokumen.sql` (CREATE TABLE + postcheck + rollback aman); migration test `_support` | Tabel ada di DB dev; unique key aktif |
| **P3 — Model + test** | Model pengolahan: cek akses, CRUD jenis, CRUD petugas, generate sampel `1..N`, toggle status dengan aturan auto-SM/entri/clean, natural order `no_sampel`, query rekap monitoring (agregat per sub SLS/jenis); unit test | PHPUnit hijau; aturan status & unique ter-cover |
| **P4 — UI setup admin** | Halaman setup: jenis dokumen + petugas + generate sampel per sub SLS | Admin bisa define dan generate; operator/petugas bisa tambah satuan |
| **P5 — UI workspace status** | Halaman kerja: daftar sampel per sub SLS/jenis, toggle 4 status, tampilkan petugas entri/clean + waktu | Toggle menyimpan benar; petugas tercatat |
| **P6 — Monitoring & Mobile UX** | Submenu **Monitoring Pengolahan**: tabel/kartu rekap per sub SLS (dan filter jenis) berisi total, SM, IPDS, diolah, clean, %clean; kartu besar, pagination 10, natural sort | Angka rekap sesuai data; nyaman di HP |
| **P7 — Hardening & UAT** | Cek akses silang, duplikat kode/no_sampel, N > jumlah_maks ditolak, rekap monitoring cocok dengan data detail, uji role | Checklist lolos |

## 9. File yang diperkirakan berubah/baru

Baru:
- `docs/rancangan-pengolahan-dokumen.md` (ini)
- `docs/runbook-pengolahan-dokumen.sql`
- `docs/progress-pengolahan-dokumen.md` (saat implementasi)
- `app/Models/PengolahanJenisDokumenModel.php` (atau satu model gabungan)
- `app/Models/PengolahanDokumenModel.php`
- `app/Models/PengolahanPetugasModel.php`
- `app/Controllers/Pengolahan.php`
- `app/Views/pengolahan/index.php` (+ view partial seperlunya)
- `app/Views/pengolahan/monitoring.php` (rekap monitoring)
- `tests/unit/PengolahanDokumenModelTest.php`
- `tests/_support/Database/Migrations/..._pengolahan_tables.php`

Berubah (kecil, perlu hati-hati):
- `app/Config/Routes.php` — tambah group `pengolahan` (`/`, `/monitoring`, endpoint JSON/aksi).
- `app/Views/layout/sidebar.php` — tambah dropdown menu Pengolahan (submenu Pengolahan Dokumen + Monitoring Pengolahan).
- `app/Controllers/BaseController.php` — fallback `aktif_kegiatan` untuk mitra pengolahan.
- `app/Cells/KegiatanCell.php` — daftar kegiatan mitra mencakup `pengolahan_petugas`.

Tidak diubah: `wilayah_tugas`, fitur titik bangunan/catatan perbaikan/assigment.

## 10. Risiko / catatan

- **Konteks kegiatan mitra pengolahan**: tanpa P1 pada `BaseController`/`KegiatanCell`, petugas pengolahan (mitra) tidak akan mendapat `aktif_kegiatan`. Ini blocker P1.
- **Duplikat key**: unique `(id_kegiatan,kode)` dan `(id_jenis,id_wilayah,no_sampel)` bisa bentrok saat generate ganda; tangani dengan "skip yang sudah ada" + pesan ramah.
- **Pembatalan status**: melepas `Diolah/Clean` mengosongkan petugas/waktu. Jika nanti butuh histori, pindah ke tabel log (di luar scope).
- **`jumlah_maks` vs N aktual**: `jumlah_maks` di jenis adalah batas atas; validasi server menolak `no_sampel > jumlah_maks` dan generate `N > jumlah_maks`.
- **Tanpa FK keras**: konsistensi id_kegiatan/id_wilayah/id_user dijaga aplikasi.
- **Performa**: index `(id_kegiatan,id_jenis)` dan `(id_kegiatan,id_wilayah)` cukup untuk filter utama; pagination tetap dipakai di UI.

## 11. Definisi selesai

Fitur dianggap selesai bila P1–P7 lolos gate: admin bisa define jenis+petugas+generate sampel per sub SLS, petugas pengolahan (mitra, tanpa wilayah tugas) bisa update status dokumen dengan aturan auto-SM dan pencatatan petugas entri/clean, operator/organik bisa menambah sampel satuan, submenu Monitoring Pengolahan menampilkan rekap yang konsisten dengan data detail, dan tidak ada regresi pada fitur existing.
