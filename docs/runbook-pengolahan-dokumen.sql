-- ============================================================
-- Runbook P2 - Skema modul Pengolahan Dokumen
-- Tahap: P2 (sesuai docs/rancangan-pengolahan-dokumen.md)
-- Target: DB live (MySQL/MariaDB, utf8mb4_general_ci)
-- Fitur: pengolahan dokumen per kegiatan (jenis, sampel, petugas)
--
-- CARA PAKAI:
--   1. WAJIB backup full DB dulu (mysqldump) sebelum maintenance window.
--   2. Jalankan blok PREFLIGHT, simpan outputnya.
--   3. Cek GATE PREFLIGHT. Jangan lanjut jika ada yang janggal.
--   4. Jalankan blok DEPLOY (1.1 - 1.3) berurutan.
--   5. Jalankan POSTCHECK dan simpan outputnya.
--   6. Rollback hanya jika tabel belum dipakai (lihat blok ROLLBACK).
--
-- PENTING:
-- - DDL MySQL/MariaDB auto-commit (tidak bisa di-rollback dengan transaksi).
-- - Tanpa FK keras, mengikuti pola schema existing.
-- - `pengolahan_petugas` dipakai P1 (akses/konteks kegiatan mitra); deploy ini
--   dibutuhkan agar gate P1 bisa diuji end-to-end.
-- ============================================================


-- ============================================================
-- 0) PREFLIGHT (jalankan satu per satu, SIMPAN OUTPUT)
-- ============================================================

-- 0.1 Cek apakah tabel sudah pernah ada
SHOW TABLES LIKE 'pengolahan_jenis_dokumen';
SHOW TABLES LIKE 'pengolahan_dokumen';
SHOW TABLES LIKE 'pengolahan_petugas';
SHOW TABLES LIKE 'pengolahan_aksi_log';

-- 0.2 Pastikan tabel acuan ada
SHOW TABLES LIKE 'kegiatan';
SHOW TABLES LIKE 'wilayah';
SHOW TABLES LIKE 'users';

-- 0.3 Cek tipe kolom acuan (sesuaikan tipe jika DB live berbeda)
SHOW COLUMNS FROM kegiatan LIKE 'id';
SHOW COLUMNS FROM wilayah LIKE 'id';
SHOW COLUMNS FROM users LIKE 'id';


-- ============================================================
-- GATE PREFLIGHT (CEK MANUAL)
-- ============================================================
-- [ ] Backup full DB sudah dibuat (mysqldump).
-- [ ] 0.1 kosong (tabel belum ada). Jika sudah ada, STOP dan periksa isinya dulu.
-- [ ] 0.2 tabel kegiatan, wilayah, users ada.
-- [ ] 0.3 tipe kompatibel (id kegiatan/users integer, wilayah.id varchar).


-- ============================================================
-- 1) DEPLOY
-- ============================================================

-- 1.1 Definisi jenis dokumen per kegiatan
CREATE TABLE IF NOT EXISTS pengolahan_jenis_dokumen (
  id           INT NOT NULL AUTO_INCREMENT,
  id_kegiatan  INT NOT NULL,
  kode         VARCHAR(30) NOT NULL,
  nama         VARCHAR(150) NOT NULL,
  jumlah_maks  SMALLINT UNSIGNED NOT NULL,
  id_pembuat   INT NULL,
  date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_updated DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pjd_keg_kode (id_kegiatan, kode),
  KEY idx_pjd_keg (id_kegiatan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 1.2 Sampel dokumen per (jenis, wilayah/sub SLS)
CREATE TABLE IF NOT EXISTS pengolahan_dokumen (
  id               INT NOT NULL AUTO_INCREMENT,
  id_kegiatan      INT NOT NULL,
  id_jenis         INT NOT NULL,
  id_wilayah       VARCHAR(16) NOT NULL,
  no_sampel        SMALLINT UNSIGNED NOT NULL,
  no_bangunan      VARCHAR(20) NULL,
  no_rt            VARCHAR(20) NULL,
  nama_krt         VARCHAR(255) NULL,
  diterima_sm      TINYINT(1) NOT NULL DEFAULT 0,
  diterima_ipds    TINYINT(1) NOT NULL DEFAULT 0,
  diolah           TINYINT(1) NOT NULL DEFAULT 0,
  clean            TINYINT(1) NOT NULL DEFAULT 0,
  id_petugas_entri INT NULL,
  waktu_entri      DATETIME NULL,
  id_petugas_clean INT NULL,
  waktu_clean      DATETIME NULL,
  id_pembuat       INT NULL,
  id_pengubah      INT NULL,
  date_created     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_updated     DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pdok_jenis_wil_sampel (id_jenis, id_wilayah, no_sampel),
  KEY idx_pdok_keg_jenis (id_kegiatan, id_jenis),
  KEY idx_pdok_keg_wil (id_kegiatan, id_wilayah),
  KEY idx_pdok_entri (id_petugas_entri),
  KEY idx_pdok_clean (id_petugas_clean)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 1.3 Penugasan petugas pengolahan per kegiatan (tanpa wilayah)
CREATE TABLE IF NOT EXISTS pengolahan_petugas (
  id           INT NOT NULL AUTO_INCREMENT,
  id_kegiatan  INT NOT NULL,
  id_user      INT NOT NULL,
  id_pembuat   INT NULL,
  date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_ppet_keg_user (id_kegiatan, id_user),
  KEY idx_ppet_user (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 1.4 Log aksi pengolahan (entri/clean) - mendukung cleaning berkali-kali
CREATE TABLE IF NOT EXISTS pengolahan_aksi_log (
  id           BIGINT NOT NULL AUTO_INCREMENT,
  id_dokumen   INT NOT NULL,
  id_kegiatan  INT NOT NULL,
  aksi         VARCHAR(20) NOT NULL, -- 'entri' | 'clean'
  id_user      INT NOT NULL,
  waktu        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  keterangan   VARCHAR(255) NULL,
  PRIMARY KEY (id),
  KEY idx_pal_dok (id_dokumen),
  KEY idx_pal_keg_waktu (id_kegiatan, waktu),
  KEY idx_pal_aksi_user (aksi, id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- 2) POSTCHECK (WAJIB simpan output)
-- ============================================================

-- 2.1 Tabel ada
SHOW TABLES LIKE 'pengolahan_jenis_dokumen';
SHOW TABLES LIKE 'pengolahan_dokumen';
SHOW TABLES LIKE 'pengolahan_petugas';
SHOW TABLES LIKE 'pengolahan_aksi_log';

-- 2.2 Struktur kolom benar
SHOW COLUMNS FROM pengolahan_jenis_dokumen;
SHOW COLUMNS FROM pengolahan_dokumen;
SHOW COLUMNS FROM pengolahan_petugas;
SHOW COLUMNS FROM pengolahan_aksi_log;

-- 2.3 Index/unique key benar
SHOW INDEX FROM pengolahan_jenis_dokumen;
SHOW INDEX FROM pengolahan_dokumen;
SHOW INDEX FROM pengolahan_petugas;
SHOW INDEX FROM pengolahan_aksi_log;

-- 2.4 Smoke test unique key (jalankan di DB dev/staging; JANGAN di live produksi)
-- Jenis dokumen: duplikat kode per kegiatan harus GAGAL
-- INSERT INTO pengolahan_jenis_dokumen (id_kegiatan, kode, nama, jumlah_maks, id_pembuat)
-- VALUES (999999, 'TES', 'Tes Dokumen', 10, 1);
-- INSERT INTO pengolahan_jenis_dokumen (id_kegiatan, kode, nama, jumlah_maks, id_pembuat)
-- VALUES (999999, 'TES', 'Tes Dokumen Duplikat', 10, 1); -- harus GAGAL (uk_pjd_keg_kode)
--
-- Petugas: duplikat user per kegiatan harus GAGAL
-- INSERT INTO pengolahan_petugas (id_kegiatan, id_user, id_pembuat) VALUES (999999, 1, 1);
-- INSERT INTO pengolahan_petugas (id_kegiatan, id_user, id_pembuat) VALUES (999999, 1, 1); -- harus GAGAL
--
-- Bersihkan data uji:
-- DELETE FROM pengolahan_petugas WHERE id_kegiatan = 999999;
-- DELETE FROM pengolahan_jenis_dokumen WHERE id_kegiatan = 999999 AND kode = 'TES';


-- ============================================================
-- ROLLBACK (HANYA jika tabel belum dipakai / belum ada data penting)
-- ============================================================
-- Cek dulu:
-- SELECT COUNT(*) AS n FROM pengolahan_dokumen;
-- SELECT COUNT(*) AS n FROM pengolahan_jenis_dokumen;
-- SELECT COUNT(*) AS n FROM pengolahan_petugas;
-- SELECT COUNT(*) AS n FROM pengolahan_aksi_log;
-- Jika semua 0 dan memang ingin membatalkan:
-- DROP TABLE IF EXISTS pengolahan_aksi_log;
-- DROP TABLE IF EXISTS pengolahan_dokumen;
-- DROP TABLE IF EXISTS pengolahan_jenis_dokumen;
-- DROP TABLE IF EXISTS pengolahan_petugas;
--
-- Jika sudah ada data penting, JANGAN DROP. Pulihkan dari backup mysqldump.
-- ============================================================


-- ============================================================
-- CATATAN DEPLOY (ringkas)
-- ============================================================
-- 1) Backup full DB: mysqldump -u <user> -p <nama_db> > backup_sebelum_pengolahan_p2_YYYYMMDD.sql
-- 2) Jalankan PREFLIGHT, simpan output.
-- 3) Jalankan DEPLOY (CREATE TABLE 1.1 - 1.4).
-- 4) Jalankan POSTCHECK, simpan output.
-- 5) Deploy kode aplikasi (P1+).
-- 6) Daftarkan petugas pengolahan (insert ke pengolahan_petugas) lalu uji gate P1.
-- ============================================================
