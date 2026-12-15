-- ============================================================
-- Runbook T1 - Tabel titik_bangunan_kegiatan (Penitikan Titik Bangunan)
-- Tahap: T1 (sesuai docs/rancangan-titik-bangunan-kegiatan.md)
-- Target: DB live (MySQL/MariaDB, utf8mb4_general_ci)
-- Fitur: titik bangunan per kegiatan + wilayah tugas (PPL)
--
-- CARA PAKAI (JANGAN jalankan seluruh file sekaligus tanpa baca):
--   1. WAJIB backup full DB dulu (mysqldump) sebelum maintenance window.
--   2. Jalankan blok PREFLIGHT (0.1 - 0.4), simpan outputnya.
--   3. Cek GATE PREFLIGHT. Jangan lanjut jika ada yang janggal.
--   4. Jalankan blok DEPLOY (1.1).
--   5. Jalankan POSTCHECK (2.1 - 2.4) dan simpan outputnya.
--   6. Kalau butuh rollback dan BELUM ada data penting, lihat blok ROLLBACK.
--   7. Setelah tabel ada di DB live, lanjut ke T2 (model + test) di repo.
--
-- PENTING:
-- - DDL MySQL/MariaDB auto-commit (tidak bisa di-rollback dengan transaksi).
-- - Tabel ini TERPISAH dari `assigment` dan `se_bangunan` (jangan disentuh).
-- - Unique key (id_wilayah, id_kegiatan, no_bangunan) adalah aturan bisnis:
--   nomor bangunan harus unik per wilayah + kegiatan.
-- ============================================================


-- ============================================================
-- 0) PREFLIGHT (jalankan satu per satu, SIMPAN OUTPUT)
-- ============================================================

-- 0.1 Cek apakah tabel sudah pernah ada
SHOW TABLES LIKE 'titik_bangunan_kegiatan';

-- 0.2 Pastikan tabel acuan ada (wilayah / wilayah_tugas / users)
SHOW TABLES LIKE 'wilayah';
SHOW TABLES LIKE 'wilayah_tugas';
SHOW TABLES LIKE 'users';

-- 0.3 Cek tipe kolom acuan (untuk memastikan asumsi tipe kompatibel)
SHOW COLUMNS FROM wilayah LIKE 'id';
SHOW COLUMNS FROM wilayah_tugas LIKE 'id_wilayah';
SHOW COLUMNS FROM wilayah_tugas LIKE 'id_kegiatan';
SHOW COLUMNS FROM users LIKE 'id';

-- 0.4 (Opsional tapi disarankan) Pastikan geojson batas SLS tersedia
--    Fitur titik tetap bisa jalan tanpa boundary, tapi export/peta lebih lengkap bila ada.
SHOW TABLES LIKE 'wilayah_geojson';
-- SELECT COUNT(*) AS jumlah_geojson FROM wilayah_geojson;


-- ============================================================
-- GATE PREFLIGHT (CEK MANUAL)
-- ============================================================
-- [ ] Backup full DB sudah dibuat (mysqldump).
-- [ ] 0.1 kosong (tabel belum ada). Jika sudah ada, STOP dan periksa isinya dulu.
-- [ ] 0.2 tabel wilayah, wilayah_tugas, users ada.
-- [ ] 0.3 tipe id_wilayah konsisten (varchar(16) di desain ini; sesuaikan jika live berbeda).
-- [ ] 0.3 id_kegiatan/users.id bertipe integer (umumnya INT).


-- ============================================================
-- 1) DEPLOY
-- ============================================================

-- 1.1 Buat tabel titik_bangunan_kegiatan
CREATE TABLE IF NOT EXISTS titik_bangunan_kegiatan (
  id               INT NOT NULL AUTO_INCREMENT,
  id_kegiatan      INT NOT NULL,
  id_wilayah       VARCHAR(16) NOT NULL,
  no_bangunan      VARCHAR(20) NOT NULL,
  nama_krt         VARCHAR(255) NOT NULL,
  latitude         DECIMAL(10,7) NOT NULL,
  longitude        DECIMAL(10,7) NOT NULL,
  sumber_koordinat ENUM('gps','manual','geser') NOT NULL DEFAULT 'manual',
  id_pembuat       INT NOT NULL,
  id_pengubah      INT NULL,
  date_created     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_updated     DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_tbk_wil_keg_no (id_wilayah, id_kegiatan, no_bangunan),
  KEY idx_tbk_keg_wil (id_kegiatan, id_wilayah),
  KEY idx_tbk_pembuat (id_pembuat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- 2) POSTCHECK (WAJIB simpan output)
-- ============================================================

-- 2.1 Tabel ada
SHOW TABLES LIKE 'titik_bangunan_kegiatan';

-- 2.2 Struktur kolom benar
SHOW COLUMNS FROM titik_bangunan_kegiatan;

-- 2.3 Index/unique key benar (harus ada uk_tbk_wil_keg_no, idx_tbk_keg_wil, idx_tbk_pembuat)
SHOW INDEX FROM titik_bangunan_kegiatan;

-- 2.4 Smoke test unique key (jalankan di DB dev/staging; JANGAN di live produksi)
-- Harus BERHASIL:
-- INSERT INTO titik_bangunan_kegiatan (id_kegiatan,id_wilayah,no_bangunan,nama_krt,latitude,longitude,sumber_koordinat,id_pembuat)
-- VALUES (999999,'9999999999999999','001','TES KRT',-0.9000000,100.3500000,'manual',1);
--
-- Harus GAGAL (duplicate key uk_tbk_wil_keg_no):
-- INSERT INTO titik_bangunan_kegiatan (id_kegiatan,id_wilayah,no_bangunan,nama_krt,latitude,longitude,sumber_koordinat,id_pembuat)
-- VALUES (999999,'9999999999999999','001','TES KRT 2',-0.9000001,100.3500001,'manual',1);
--
-- Bersihkan data uji:
-- DELETE FROM titik_bangunan_kegiatan WHERE id_kegiatan = 999999 AND id_wilayah = '9999999999999999';


-- ============================================================
-- ROLLBACK (HANYA jika tabel belum dipakai / belum ada data penting)
-- ============================================================
-- Cek dulu:
-- SELECT COUNT(*) AS jumlah_data FROM titik_bangunan_kegiatan;
-- Jika 0 dan memang ingin membatalkan:
-- DROP TABLE IF EXISTS titik_bangunan_kegiatan;
--
-- Jika sudah ada data penting, JANGAN DROP. Pulihkan dari backup mysqldump.
-- ============================================================


-- ============================================================
-- CATATAN DEPLOY LIVE (ringkas)
-- ============================================================
-- 1) Backup full DB: mysqldump -u <user> -p <nama_db> > backup_sebelum_titik_bangunan_kegiatan_YYYYMMDD.sql
-- 2) Buka client SQL (phpMyAdmin / mysql CLI / Adminer).
-- 3) Jalankan PREFLIGHT, simpan output.
-- 4) Jalankan DEPLOY (CREATE TABLE).
-- 5) Jalankan POSTCHECK, simpan output.
-- 6) Deploy kode aplikasi (setelah tabel ada).
-- 7) Uji login sebagai PPL/PML/admin di kegiatan aktif.
-- ============================================================
