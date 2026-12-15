-- ============================================================
-- Rename status catatan_perbaikan: 'diperbaiki' -> 'dijawab'
-- Jalankan SEKALI pada DB yang sudah punya tabel catatan_perbaikan.
-- Aman diulang (idempotent): baris yang sudah 'dijawab' tidak berubah.
-- ============================================================

-- 1. Lebarkan ENUM agar nilai baru bisa ditulis.
ALTER TABLE catatan_perbaikan
  MODIFY status ENUM('menunggu','diperbaiki','belum','dijawab') NOT NULL DEFAULT 'menunggu';

-- 2. Pindahkan data lama.
UPDATE catatan_perbaikan SET status = 'dijawab' WHERE status = 'diperbaiki';

-- 2b. Rapikan baris yang sempat tersimpan '' karena 'dijawab' belum ada di ENUM lama.
UPDATE catatan_perbaikan SET status = 'dijawab' WHERE status = '';

-- 3. Sempitkan ENUM ke nilai final.
ALTER TABLE catatan_perbaikan
  MODIFY status ENUM('menunggu','dijawab','belum') NOT NULL DEFAULT 'menunggu';

-- Verifikasi: idealnya 0 untuk keduanya.
SELECT COUNT(*) AS sisa_diperbaiki FROM catatan_perbaikan WHERE status = 'diperbaiki';
SELECT COUNT(*) AS sisa_kosong FROM catatan_perbaikan WHERE status = '';
