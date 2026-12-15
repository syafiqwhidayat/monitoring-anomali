-- ============================================================
-- Runbook Tahap 0 & Tahap 1 - Fitur Catatan Perbaikan
-- Target: DB live (MySQL/MariaDB, utf8mb4_general_ci)
-- Dibuat: 2026-12-03
-- Status: SIAP DIJALANKAN (persiapan). Jalankan bertahap, simpan output setiap query.
--
-- CARA PAKAI (JANGAN jalankan seluruh file sekaligus):
--   1. Jalankan hanya blok TAHAP 0 (0.0 - 0.8) di DB live.
--   2. Bandingkan hasil dengan GATE T0 di bawah. Jangan lanjut jika gate belum lolos.
--   3. Baru jalankan blok TAHAP 1 (1.1 - 1.3), lalu POSTCHECK.
--   4. Simpan semua output (terutama 0.1, 0.2, 0.4, 0.5, 0.6, 0.7, 0.8, dan postcheck).
--
-- PENTING:
-- - Disarankan full dump DB (mysqldump) sebelum maintenance window; backup tabel di 0.3
--   hanyalah jaring pengaman cepat.
-- - DDL di MySQL/MariaDB auto-commit. Rollback penuh hanya praktis sebelum T1 dijalankan
--   atau jika T1 belum menyentuh data yang tidak diinginkan (lihat bagian ROLLBACK).
-- - Ganti suffix tanggal backup di bawah jika bukan 20261126 (default rancangan lama).
-- - Jangan jalankan T1 sebelum Gate T0 terpenuhi.
-- ============================================================

-- ============================================================
-- TAHAP 0 - PRE-FLIGHT (jalankan satu per satu, SIMPAN OUTPUT)
-- ============================================================

-- 0.0 Cek apakah T1 sudah pernah dijalankan / tabel fitur sudah ada
-- Jika ada baris hasil, STOP dan periksa dulu; jangan lanjut tanpa tahu asal-usulnya.
SHOW TABLES LIKE 'catatan_perbaikan';
SHOW TABLES LIKE 'assigment_backup_20261126';

-- 0.1 Cek tipe kolom kunci (memastikan join id_assigment = assigment.id memang benar)
SHOW COLUMNS FROM anomali LIKE 'id_assigment';
SHOW COLUMNS FROM assigment LIKE 'id';
SHOW COLUMNS FROM assigment LIKE 'nm_krt';
SHOW TABLE STATUS LIKE 'assigment';

-- 0.2 Sanity check data: id assigment unik dan semua anomali benar-benar menunjuk ke assigment.id
-- Jika anomali_tidak_ketemu > 0, JANGAN lanjut: artinya id_assigment bukan referensi ke assigment.id
-- (atau ada data yatim). Periksa dulu sebelum skema diubah.
SELECT COUNT(*) AS total_assigment, COUNT(DISTINCT id) AS id_unik FROM assigment;

SELECT COUNT(*) AS total_anomali, COALESCE(SUM(s.id IS NULL), 0) AS anomali_tidak_ketemu
FROM anomali a
LEFT JOIN assigment s ON s.id = a.id_assigment;

-- 0.3 Backup ringan tabel assigment (WAJIB sebelum perubahan skema/data)
-- Catatan: CREATE TABLE ... AS SELECT hanya menyalin data + tipe dasar, TIDAK menyalin
-- PRIMARY KEY/INDEX/AUTO_INCREMENT. Untuk rollback skema tetap andalkan DDL di bagian ROLLBACK.
-- Untuk tabel besar, lebih aman pakai mysqldump. Ganti 20261126 sesuai tanggal eksekusi.
CREATE TABLE assigment_backup_20261126 AS SELECT * FROM assigment;

-- 0.4 Cek tipe asli kd_assigment (jangan hardcode VARCHAR(24))
SHOW COLUMNS FROM assigment LIKE 'kd_assigment';

SELECT COLUMN_TYPE, IS_NULLABLE, CHARACTER_SET_NAME, COLLATION_NAME
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'assigment'
  AND COLUMN_NAME = 'kd_assigment';

-- 0.5 Cek index yang ada di assigment (perhatikan apakah idx_asg_match sudah ada)
SHOW INDEX FROM assigment;

-- 0.6 Cek definisi view (0 baris = view tidak ada, berarti boleh dilewati).
-- Jika ada, simpan kolom VIEW_DEFINITION untuk keputusan apakah perlu filter kd_assigment.
SELECT TABLE_SCHEMA, TABLE_NAME, VIEW_DEFINITION
FROM information_schema.VIEWS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'v_anomali_kegiatan_wilayah_tugas';

-- 0.7 Hitung baris assigment dengan kd_assigment NULL atau string kosong
SELECT COUNT(*) AS kd_kosong_null_or_empty
FROM assigment
WHERE kd_assigment IS NULL OR TRIM(kd_assigment) = '';

-- 0.8 Hitung anomali yang menunjuk ke assigment dengan kd_assigment NULL atau ''
-- INVARIAN: hasil ini HARUS 0 untuk lanjut ke T1.
SELECT COUNT(*) AS anomali_di_kd_kosong
FROM anomali a
JOIN assigment s ON s.id = a.id_assigment
WHERE s.kd_assigment IS NULL OR TRIM(s.kd_assigment) = '';

-- (Opsional tapi disarankan) 0.9 Distribusi kd_kosong per kegiatan/wilayah
-- SELECT s.id_kegiatan, s.id_wilayah, COUNT(*) AS jml
-- FROM assigment s
-- WHERE s.kd_assigment IS NULL OR TRIM(s.kd_assigment) = ''
-- GROUP BY s.id_kegiatan, s.id_wilayah
-- ORDER BY jml DESC
-- LIMIT 50;


-- ============================================================
-- GATE T0 (CEK MANUAL - JANGAN OTOMATIS)
-- ============================================================
-- Wajib:
-- [ ] assigment_backup_20261126 sudah terbuat dan jumlah baris sesuai (bandingkan COUNT(*)).
-- [ ] Hasil 0.2: total_assigment = id_unik dan anomali_tidak_ketemu = 0.
--     Jika tidak, BERHENTI dan periksa relasi anomali.id_assigment sebelum mengubah skema.
-- [ ] Hasil 0.8: anomali_di_kd_kosong = 0. Jika TIDAK 0 -> BERHENTI, rapikan data dulu.
-- [ ] Output 0.6 (definisi view) disimpan.
--     - Jika view ADA dan mengambil SELURUH baris assigment (tanpa filter kd_assigment),
--       perlu ubah definisi view untuk menambahkan WHERE s.kd_assigment IS NOT NULL
--       (atau WHERE s.kd_assigment <> '' untuk kondisi lama) SEBELUM/SESUAI rancangan.
--     - Jika view TIDAK ADA -> lanjutkan (lewati perubahan view).
-- [ ] Output 0.1, 0.2, 0.4, dan 0.5 disimpan (untuk referensi rollback/diagnostik).
--
-- Jika idx_asg_match SUDAH ADA di 0.5, jangan jalankan ADD INDEX di T1 (lihat catatan T1).


-- ============================================================
-- >>> BERHENTI: JANGAN JALANKAN BLOK DI BAWAH SEBELUM GATE T0 LOLOS <<<
-- ============================================================
-- TAHAP 1 - DEPLOY SQL (jalankan SETELAH Gate T0 lolos)
-- ============================================================
-- Urutan disarankan: jalankan blok 1.1, lalu 1.2, lalu 1.3. Simpan output postcheck.

-- 1.1 Ubah kolom kd_assigment jadi NULLABLE TANPA mengubah tipe/panjang aslinya
-- PENTING: JANGAN hardcode VARCHAR(24). Dump lama menyesatkan; DB dev menunjukkan
-- kd_assigment varchar(255). Blok ini membaca tipe asli dari information_schema.
-- Jika kd_assigment bukan tipe string, sesuaikan manual.
SET @ddl_kd = (
  SELECT CONCAT(
    'ALTER TABLE assigment MODIFY COLUMN kd_assigment ',
    COLUMN_TYPE,
    ' CHARACTER SET ', CHARACTER_SET_NAME,
    ' COLLATE ', COLLATION_NAME,
    ' NULL'
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'assigment'
    AND COLUMN_NAME = 'kd_assigment'
);
PREPARE stmt_kd FROM @ddl_kd;
EXECUTE stmt_kd;
DEALLOCATE PREPARE stmt_kd;

-- Tambah index matcher.
-- CATATAN:
-- - Jika di 0.5 sudah ada index bernama idx_asg_match, HAPUS blok ALTER di bawah.
-- - Jika ada UNIQUE/FK pada kd_assigment (jarang, tapi cek 0.5), sesuaikan manual dulu.
-- - `nm_krt(191)` aman untuk utf8mb4 pada InnoDB. Jika tipe/charset nm_krt berbeda, sesuaikan.
ALTER TABLE assigment
  ADD INDEX idx_asg_match (id_kegiatan, id_wilayah, nm_krt(191));

-- 1.2 Bersihkan nilai '' lama menjadi NULL HANYA untuk baris yang TIDAK punya anomali
-- (baris yang sudah punya anomali TIDAK disentuh agar invarian tidak rusak)
-- Jika client memakai safe-updates dan menolak UPDATE tanpa key, jalankan dulu:
-- SET SQL_SAFE_UPDATES = 0;
UPDATE assigment s
LEFT JOIN anomali a ON a.id_assigment = s.id
SET s.kd_assigment = NULL
WHERE TRIM(s.kd_assigment) = ''
  AND a.id IS NULL;

-- 1.3 Buat tabel catatan_perbaikan (tanpa FK, mengikuti pola schema existing)
CREATE TABLE IF NOT EXISTS catatan_perbaikan (
  id              INT NOT NULL AUTO_INCREMENT,
  id_assigment    INT NOT NULL,
  id_pembuat      INT NOT NULL,
  kode_catatan    VARCHAR(50) NOT NULL,
  catatan         TEXT NOT NULL,
  status          ENUM('menunggu','dijawab','belum') NOT NULL DEFAULT 'menunggu',
  keterangan      TEXT NULL,
  id_konfirmator  INT NULL,
  date_konfirmasi DATETIME NULL,
  chat            TEXT NULL,
  date_created    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_updated    DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_cp_assigment (id_assigment),
  KEY idx_cp_status (status),
  KEY idx_cp_pembuat (id_pembuat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- TAHAP 1 - POSTCHECK (wajib simpan output)
-- ============================================================
SHOW COLUMNS FROM assigment LIKE 'kd_assigment';
SHOW TABLES LIKE 'catatan_perbaikan';

-- Gate T1: anomali_pending HARUS 0
-- Sengaja ikut menghitung sisa '' (jika gate T0 terlewat) agar tidak lolos diam-diam.
SELECT COUNT(*) AS anomali_pending
FROM anomali a
JOIN assigment s ON s.id = a.id_assigment
WHERE s.kd_assigment IS NULL OR TRIM(s.kd_assigment) = '';

-- Informasi: jumlah KRT pending (NULL atau sisa ''). Boleh >0 jika memang ada data lama
-- yang belum punya kd_assigment; yang wajib 0 hanyalah anomali_pending di atas.
SELECT COUNT(*) AS krt_pending
FROM assigment
WHERE kd_assigment IS NULL OR TRIM(kd_assigment) = '';


-- ============================================================
-- ROLLBACK (HANYA jika belum ada data fitur dan belum ada kebutuhan produksi)
-- ============================================================
-- Syarat aman menjalankan rollback (cek dulu):
--   SELECT COUNT(*) FROM catatan_perbaikan; -- harus 0
--   SELECT COUNT(*) FROM assigment WHERE kd_assigment IS NULL OR TRIM(kd_assigment) = ''; -- harus 0 (atau Anda paham risikonya)
--
-- Urutan rollback:
-- DROP TABLE IF EXISTS catatan_perbaikan;
-- ALTER TABLE assigment DROP INDEX idx_asg_match;
-- Kembalikan nullability TANPA mengubah tipe/panjang asli (jangan hardcode VARCHAR(24)).
-- Jalankan query ini, lalu copy hasil rollback_ddl dan eksekusi:
-- SELECT CONCAT('ALTER TABLE assigment MODIFY COLUMN kd_assigment ', COLUMN_TYPE,
--               ' CHARACTER SET ', CHARACTER_SET_NAME, ' COLLATE ', COLLATION_NAME, ' NOT NULL') AS rollback_ddl
-- FROM information_schema.COLUMNS
-- WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'assigment' AND COLUMN_NAME = 'kd_assigment';
-- (Opsional, setelah yakin benar-benar tidak perlu)
-- DROP TABLE assigment_backup_20261126;
--
-- CATATAN: Jika sudah ada baris catatan_perbaikan atau ada KRT pending yang dibuat fitur,
-- rollback skema ini akan merusak data. Gunakan backup tabel/DB full untuk recovery.


-- ============================================================
-- CATATAN TAMBAHAN (dari rancangan)
-- ============================================================
-- - Dump monitoring_anomali.sql adalah stale; DB live adalah sumber kebenaran.
-- - Dua jalur import harus punya matching sama: ProsesAnomaliIndividu.php dan AssigmentModel::getOrInsert().
-- - Guard wajib: jika lookup menghasilkan id_assigment kosong atau kd_assigment NULL/'' -> jangan tautkan anomali ke KRT pending.
-- - Merge manual: pindahkan catatan_perbaikan.id_assigment DAN anomali.id_assigment dalam satu transaksi sebelum hapus baris pending.
-- ============================================================