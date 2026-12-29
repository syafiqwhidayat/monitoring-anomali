# Rancangan Perbaikan Style UI (Preview → Build)

Status: **disetujui sebagai rancangan**, belum diterapkan ke modul asli.  
Referensi implementasi dummy: halaman `/style-preview` (`app/Views/style_preview.php`).  
Catatan: `public/css/custom.css` saat ini di-load global lewat `app/Views/layout/template.php`; saat build, tentukan apakah tetap global atau di-scope per halaman.

## 1. Prinsip
- Bertahap di atas Bootstrap/Tabler yang sudah ada, bukan mengganti framework.
- `public/css/custom.css` jadi satu tempat token + komponen.
- Semua contoh di `/style-preview` memakai data dummy, tidak query DB.
- Warna kategori monitoring **tidak diganti**, karena punya makna.

## 2. Warna
### Palet aplikasi (UI umum)
| Token | Warna | Pakai |
|---|---|---|
| `--app-primary` | `#2563eb` | tombol utama, fokus, link |
| `--app-primary-hover` | `#1d4ed8` | hover primary |
| `--app-primary-soft` | `#eff6ff` | background soft |
| `--app-success` | `#16a34a` | status sukses umum |
| `--app-warning` | `#d97706` | status warning umum |
| `--app-danger` | `#dc2626` | status bahaya |
| `--app-bg` | `#f6f8fb` | background halaman |
| `--app-surface` | `#ffffff` | card |
| `--app-border` | `#e5e7eb` | border |
| `--app-muted` | `#6b7280` | teks sekunder |
| `--app-radius` | `12px` | radius card |
| `--app-radius-sm` | `8px` | radius tombol/input |

### Warna kategori monitoring (dipertahankan persis)
| Makna | Warna lama |
|---|---|
| Selesai / clean | `#94C11F` |
| Biru (SM / masuk) | `#0369A1` |
| Proses / belum selesai | `#EE8911` |
| Abu / belum diproses | `#B3B3B3` |
| Biru garis tren | `#206bc4` |

Aturan: 1 kategori = 1 warna tetap di semua halaman. Jangan diganti shade untuk kategori.

### Aksen AI
| Makna | Warna |
|---|---|
| Ungu utama | `#7c3aed` |
| Ungu teks | `#6d28d9` / `#5b21b6` |
| Ungu soft | `#ede9fe` |
| Ungu border | `#ddd6fe` |
| Ungu alert | `#f5f3ff` |

Dipakai untuk ikon robot, badge AI, bullet kesimpulan, alert ringkasan, dan bubble balasan AI di chat.

## 3. Tab preview
`/style-preview` punya 3 tab:
1. **Komponen Umum** — tombol, badge, alert, filter (Tom Select), tabel desktop, card mobile, empty/loading, pagination, KPI.
2. **Dashboard / Monitoring** — filter, KPI, chart, card “Butuh Perhatian”, progress petugas, tabel rekap, versi mobile.
3. **AI / Chat / Accordion** — kesimpulan AI, chat, accordion konfirmasi anomali, palet kategori.

## 4. Card monitoring bisa dibalik (flip)
- **Tombol flip ada di kanan atas card**, berisi ikon `bi-arrow-left-right`.
- Semua card monitoring di tab Dashboard memakai pola:
  - wrapper `.flip-card.h-100` + id unik (wrapper transparan, bukan card bergaya),
  - `.flip-card-inner` berisi dua sisi card,
  - `.flip-face.flip-front.card.h-100` (depan) + tombol flip di kanan atas,
  - `.flip-face.flip-back.card.h-100` (belakang) + tombol “Kembali ke …”.
- **Seluruh container card ikut berbalik** (front/back adalah permukaan card), bukan hanya isi.
- Sisi belakang berisi **penjelasan angka**: arti warna, cara hitung, contoh interpretasi.
- Card yang sudah dicontohkan:
  - Progres per Wilayah
  - Komposisi Status
  - Tren Pemasukan / Konfirmasi
  - Butuh Perhatian
  - Progress per Petugas
  - Tabel Rekap Monitoring
- CSS: `.flip-card`, `.flip-card-inner`, `.flip-face`, `.flip-back`, `.flip-toggle`, `.card-header.with-flip` (padding kanan 3rem).
- JS: delegasi klik `[data-flip]` → `classList.toggle('is-flipped')`.
- Animasi: `rotateY(180deg)` via CSS transition, bukan library/React.

## 5. Banyak chart
- Grid card: desktop 2 kolom (`col-lg-6`), chart utama full width; mobile 1 kolom.
- Tinggi chart tetap 280–320px.
- Legend di bawah, tooltip jelas, label ringkas.
- Kalau chart terlalu banyak: kelompokkan per section/tab/accordion; default buka ringkasan saja.
- Jangan memasukkan terlalu banyak series dalam 1 card; pecah per grup/kategori.

## 6. Kesimpulan AI
- Card khusus dengan ikon robot `bi-robot`, badge **AI**, accent ungu.
- Struktur: ringkasan (1–2 kalimat) → temuan penting → rekomendasi.
- Aksi: `Generate Ulang`, `Salin`.
- State: loading skeleton, empty/gagal + tombol “Coba lagi”.
- Catatan tetap: “Kesimpulan dibantu AI, tetap perlu verifikasi petugas.”

## 7. Chat
- Area chat background abu muda, scroll tetap.
- Bubble:
  - petugas/lawan: kiri, putih/abu muda,
  - saya: kanan, biru soft `#dbeafe`,
  - **AI: kiri, ungu soft `#ede9fe`, teks `#5b21b6`, nama pengirim ungu + ikon robot**.
- Input sticky di bawah + tombol kirim primary.
- Empty state: “Belum ada pesan. Mulai diskusi terkait anomali ini.”

## 8. Filter (pola umum)
- Filter dipisah jadi **card sendiri** (bukan satu card dengan tabel/konten).
- Card isi/tabel ada di bawah card filter.
- Default state filter:
  - **Desktop (`>= md`)**: terbuka.
  - **Mobile (`< md`)**: tertutup (accordion/collapse), supaya fokus pertama ke data.
- Di mobile sediakan tombol toggle “Tampilkan Filter / Sembunyikan Filter”.
- Tombol aksi utama filter tetap jelas (`Tampilkan`/`Terapkan`).
- Halaman list data-dense: desktop boleh tabel; mobile pakai **card list** (bukan tabel horizontal) bila aksi utama sederhana (contoh: `anomali/desktop`).

## 9. Accordion konfirmasi anomali (mobile)
Struktur tiap card anomali, urutan tetap:
1. Header: `id: anom-01` (badge merah muda) + badge status (Belum/Sudah).
2. **Deskripsi Anomali**: judul singkat, mis. “Nilai produksi tidak wajar”.
3. **Detil Anomali**: blok `.acc-detail` berisi paragraf panjang beberapa kalimat (boleh wrap).
4. **Data Fasih**: key-value dari isian fasih — nama usaha, hasil produksi, total pendapatan, jumlah pekerja, dll. **Jangan disebut Detil Anomali.**
5. Catatan konfirmasi (textarea).
6. Tombol aksi:
   - belum → primary solid “Simpan 1 Anomali”,
   - sudah → `.btn-warning-app` oranye `#EE8911` **solid dari awal** “Ubah Konfirmasi” + ikon `bi-pencil`.
- Header accordion per assignment: kode assignment + nama KRT/ART + badge jumlah/status anomali.
- Warna status: kuning belum, biru siap simpan, hijau sudah.
- Tombol simpan full-width di mobile.

## 10. Urutan build nanti
1. Tentukan scope CSS: global atau per halaman pilot.
2. Terapkan ke halaman pilot nyata (usulkan: `/anomali/desktop` + satu halaman monitoring).
3. Port pola flip card ke card monitoring nyata (`app/Views/monitoring/*`, `app/Views/seMonitoring/*`, `app/Views/pengolahan/monitoring.php`).
4. Port kesimpulan AI + chat ke view yang sudah ada (`identifikasi/kategorik.php` untuk AI; modal chat di `anomali/konfirFasih.php`).
5. Port accordion ke `anomali/listAnomali*.php` tanpa menimpa alur lama.
6. UAT manual lintas role/CSRF/data nyata.

## 11. File terkait
- `app/Views/style_preview.php` — referensi markup preview.
- `public/css/custom.css` — token + komponen (termasuk flip, AI, chat, accordion, tombol oranye).
- `app/Views/layout/template.php` — load CSS + section `styles`.
- `app/Controllers/Pages.php` — `stylePreview()`.
- `app/Config/Routes.php` — route `GET /style-preview`.

## 12. Yang belum dicek
- UAT browser sungguhan belum dilakukan; baru lint PHP + review markup/CSS.
- Belum baca baris per baris semua view monitoring besar, terutama `app/Views/seMonitoring/monitoring_progres.php` (~68 KB).
- Efek flip 3D bisa kurang halus di browser/perangkat lama; konten belakang yang terlalu panjang akan scroll di dalam card.
