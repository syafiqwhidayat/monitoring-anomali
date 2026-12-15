# Rancangan T6b â€” Unduh Gambar (JPG/PNG) Client-Side

Status: rancangan tambahan. Pembangunan sebelumnya (T0â€“T6) sudah jadi dan tidak dicampur. Server **tanpa QGIS**; T6b memenuhi permintaan unduh gambar sederhana langsung dari halaman web tanpa memerlukan QGIS desktop.

## 1. Tujuan & ruang lingkup

- **Apa**: tambah tombol **"Unduh JPG"** (dan opsional PNG) di kartu T6 "Unduh untuk QGIS".
- Output: gambar raster dari area peta **+ batas SLS + titik bangunan** + footer teks (kegiatan, wilayah, waktu, jumlah titik).
- **Untuk apa**: cepat arsip/share gambaran input PPL ke PML/Koseka/admin tanpa menjalankan QGIS desktop. Bukan pengganti layout `Layout WSS` QGIS untuk output resmi/publikasi.

## 2. Di luar ruang lingkup

- Render server-side / PDF/A â€” tetap tidak ada QGIS di server.
- High-resolution >4Ã— zoom; ekspor tetap dibatasi default 1920Ã—1080.
- Multi-halaman/Atlas Layout WSS (tetap pakai QGIS desktop).
- Ikon/gambar yang tidak ada di `leaflet-image` atau tidak dapat dicomposite ke canvas.

## 3. Constraint teknis utama

### 3.1 CORS tile (paling penting)
Tampilan peta live saat ini memakai **Google Hybrid** (`google.com/vt/lyrs=y&...`), yang **tidak mengirim header CORS**. Mencampur tile apapun dari sumber tanpa CORS akan "mentaint" canvas dan `canvas.toDataURL/toBlob` akan melempar `SecurityError`.

**Keputusan**: untuk ekspor saja, gambar dirender dengan tile sumber **CORS-friendly**, pilihan:
- A. **Esri World Imagery** (ArcGIS REST) â€” satelit, CORS enabled, tanpa API key untuk penggunaan wajar.
- B. **OpenStreetMap** â€” roadmap, CORS enabled.
- C. User memilih sebelum unduh: "Gambar satelit (Esri)" atau "Gambar roadmap (OSM)".

Catatan: tile yang ditampilkan di UI tetap Google Hybrid. Hasil ekspor mungkin **terlihat sedikit berbeda** dari UI (ini tidak bisa dihindari tanpa mengorbankan pengalaman live UI). Akan ada penjelasan singkat di kartu unduh: "Gambar memakai tile Esri/OSM agar dapat diekspor dari browser; tampilan ekspor dapat sedikit berbeda dari peta di layar."

### 3.2 Performa & ukuran
- Default output: **1920Ã—1080 px** (â‰ˆ full HD). Switch sederhana 1Ã—/2Ã— (3840Ã—2160) untuk kebutuhan lebih besar.
- Kompresi JPG quality: 0.92; PNG hanya bila user butuh lossless.
- Loading state wajib: indicator progres ("Memuat tile n/Nâ€¦") karena proses sinkron bisa 5â€“30 detik di HP dengan koneksi pas-pasan.

### 3.3 Mobile-first
- Tombol besar (â‰¥44 px).
- Tidak memblokir UI: pakai Worker/service? tidak â€” cukup async + tombol disable + progress.
- Sesuai pola T6 lain: tombol hanya muncul untuk role organik.

## 4. Pendekatan teknis (cara kerja)

### 4.1 Komposit tile ke canvas
1. Tentukan **bounding box ekspor**:
   - Default: gabungkan `layerBatas` + `layerTitik` + tambah padding 8%.
   - (Opsional tahap lanjut) User bisa pilih zoom/center manual di UI.
2. Tentukan **zoom level target**:
   - Ambil zoom minimum yang mencakup bbox di lebar/tinggi output (fit zoom).
3. Fetch tile satu per satu untuk sel yang dibutuhkan, pakai sumber CORS-friendly (Esri OSM) via `fetch` + `<img>` + tunggu `load`.
4. Gambar tile ke `OffscreenCanvas` (atau canvas biasa) sesuai koordinat.
5. Gambar **boundary GeoJSON** (sudah tersedia dari endpoint `/titik-bangunan/boundary`).
6. Gambar **titik bangunan** (marker circle) sesuai koordinat `titik_bangunan_kegiatan` dari endpoint `/titik-bangunan/points` atau ambil dari cache layer.
7. Tambahkan **footer kanvas**: judul kegiatan, sub SLS, tanggal unduh, jumlah titik (mengikuti pola `Layout WSS`).
8. `canvas.toBlob('image/jpeg', 0.92)` â†’ `URL.createObjectURL` â†’ `<a download>` klik programatik.

### 4.2 Fallback jika CORS masih menolak
- Tampilkan pesan ramah: "Browser memblokir ekspor gambar karena tile peta dimuat dari sumber yang tidak mengizinkan ekspor. Ganti tile ke sumber yang kompatibel atau unduh via QGIS desktop."
- Tidak mencoba bypass; konsisten dengan keputusan T0.

## 5. Perubahan file (T6b)

| File | Perubahan |
|---|---|
| `docs/rancangan-titik-bangunan-kegiatan-t6b-export-jpg.md` | Dokumen ini (disalin dari plan ke project docs). |
| `app/Views/titikBangunan/index.php` | Tambah 2 tombol di kartu T6: "Unduh JPG (1920Ã—1080)" + "PNG 2Ã— (3840Ã—2160)" (di belakang `if ($bolehEkspor)`). Tambah blok CSS untuk status progres, dropdown kecil pemilihan tile sumber (Esri/OSM). Tambah fungsi JS `exportImage(format, scale)` yang menjalankan alur Â§4.1. Tidak ada perubahan pada endpoint JSON existing. |
| `app/Controllers/TitikBangunan.php` | Tidak berubah; jika butuh header tile URL bisa disajikan via helper konstan di template/TitikBangunanHelper, atau hardcode URL di JS. Pilih hard-code URL di JS agar minim tumbukan dengan T6 existing. |
| `app/Config/Routes.php` | Tidak berubah (ekspor gambar sepenuhnya client-side). |

**Tidak ada perubahan model**, **tidak ada perubahan DB**, **tidak ada perubahan endpoint backend**. Ini memenuhi prinsip minimal.

## 6. UX/UI minimal

- Tombol di kartu "Unduh untuk QGIS" (paling bawah):
  - Primer: **"ðŸ“· Unduh JPG"** (â‰¥1920Ã—1080)
  - Sekunder: **"ðŸ–¼ Unduh PNG 2Ã—"** (3840Ã—2160)
  - Subswitch sumber tile: `Satelit (Esri)` / `Roadmap (OSM)` (dropdown kecil)
- Status: progress text di tempat `#status-peta` atau status khusus `#status-ekspor`:
  - `Menyusun gambarâ€¦ 30%`
  - `Gambar siap, mengunduh berkasâ€¦`
  - `Gagal: â€¦ (CORS/blok)`
- Setelah selesai: tombol auto re-enable.

## 7. Gate selesai T6b

- [ ] Klik "Unduh JPG" berhasil mengunduh file `.jpg` berisi peta + boundary + titik + footer.
- [ ] Tidak ada `SecurityError` di console pada tile CORS-friendly.
- [ ] Text footer memuat: nama kegiatan (kalau tersedia), id_wilayah/kd_subsls, tanggal unduh (ISO), jumlah titik.
- [ ] Tombol re-enable setelah selesai.
- [ ] Mitra tidak melihat tombol (kontrol organik seperti tombol CSV/GeoJSON).
- [ ] Tidak ada regresi: tombol CSV/GeoJSON/Batas SLS T6 masih berfungsi seperti sebelumnya.

## 8. Risiko

- **Tile Google tidak dapat dipakai untuk ekspor** karena CORS. Mitigasi: pakai tile Esri/OSM, atau unduh via QGIS desktop seperti pesan di kartu.
- **Cosistency visual akan berbeda dari peta live** (lihat Â§3.1). Wajib diberi disclaimer kecil di bawah tombol.
- **Performa di HP lama**: proses komposit tile bisa 5â€“30 detik pada jaringan 3G/edge dan memori canvas besar (>30 MB). Tidak diizinkan di latar; gunakan `requestIdleCallback`/`fetch` async dengan progres.
- **Konten watermark/legend**: tidak ada QGIS layout otomatis; footer teks terbatas, tidak ada line/legend complex. Wajar untuk arsip internal.

## 9. Definisi selesai

T6b dianggap selesai bila seluruh gate Â§7 lulus. Tidak ada perubahan endpoint backend/DB/model.

## 10. Prompt AI tahap ini

> Implement T6b dari plan `titik-bangunan-kegiatan-t6b-export-jpg.md` saja: tambah tombol Unduh JPG/PNG client-side di kartu T6 `app/Views/titikBangunan/index.php`. Komposit tile dari sumber CORS-friendly (Esri World Imagery default, OSM alternatif) ke canvas, gambar boundary dari endpoint existing `/titik-bangunan/boundary` dan titik dari `/titik-bangunan/points`, tambahkan footer teks (kegiatan, wilayah, tanggal, jumlah titik), trigger download via `canvas.toBlob`. Jangan ubah controller/model/routes/backend.

---

# T6c â€” Revisi ekspor mengikuti template QGIS `PETA WSS`

Status: revisi diterapkan setelah pengguna menyatakan hasil T6b "tidak sesuai template yang saya contohkan". T6c menyusun halaman A4 potret mengikuti layout dari `docs/template peta.qgz` (layout `PETA WSS`).

## a. Tujuan revisi
- Judul memakai nama kegiatan (bukan hardcode `Titik Bangunan per Kegiatan`).
- Tampilkan logo BPS, judul `PETA WSS`, dan legenda sesuai posisi template.
- Setiap titik bangunan memunculkan label `No. {no_bangunan}` di sekitar marker.

## b. Yang berubah
1. `app/Controllers/TitikBangunan.php`
   - `index()` mengirim `namaKegiatan` (sesi `nama_kegiatan` + fallback query ke tabel `kegiatan`).
   - `listWilayah()` menambah `w.nm_kab`, `w.nm_kec`, `w.nm_des` ke `SELECT` (kode sudah ada).
2. `app/Views/titikBangunan/index.php`
   - Opsi `<select id="sel-subsls">` menambah `data-kdkab/nmkab/kdkec/nmkec/kddes/nmdes`.
   - Konstanta JS `NAMA_KEGIATAN`, `NAMA_PETUGAS`, `PROVINSI`, `LOGO_URL`.
   - Helper canvas baru: `mm()`, `padBoundsAspect`, `pickZoomMap`, `drawGeometry`, `drawWrappedText`, `selectedSubSls`, `drawNorthArrow`, `drawLegend`, `loadLogoImage`.
   - `exportImage()` diganti total:
     - Halaman A4 potret `2339Ã—3307` px @200 dpi (JPG, juga PNG pada ukuran yang sama).
     - Peta di kotak `9.839,15 mm` size `278Ã—315 mm`; bbox disesuaikan aspect ratio.
     - Judul `PETA WSS : {nmsls} - {kdsubsls}` di `109,8 mm`.
     - Frame IDSLS di `250,8 mm` berisi nilai `id_wilayah`.
     - Blok administratif (Prov/Kab/Kec/Desa) di `44,344 mm` dst.
     - Legenda: header `LEGENDA` + 6 baris batas + ikon Titik Bangunan + Landmark SLS.
     - Logo BPS dari `public/img/bps.svg` di `247,375 mm`; fallback teks jika gagal.
     - Arah utara di `21,400 mm`, skala `1:N` di `53,397 mm`.
     - KETERANGAN/SUMBER di `247,402 mm`, plus catatan "Angka pada titik = No. Bangunan".
   - Tombol: `JPG â€” Template WSS` dan `PNG â€” Template WSS`.

## c. Yang tidak berubah
- Endpoint backend/DB tetap: kolom `no_bangunan` sudah ada di `titik_bangunan_kegiatan` (unik per `id_wilayah + id_kegiatan`).
- Basemap ekspor tetap Esri atau OSM (Google Hybrid tetap dipakai untuk peta live, bukan untuk ekspor karena CORS).
- QR-LOC dan inset peta lokasi tidak direplikasi (di luar minimal).
- Peta live tidak menampilkan label nomor bangunan â€” hanya gambar ekspor.

## d. Risiko
- Font tidak 1:1 QGIS (pakai "Segoe UI"/Arial).
- Tile sumber tetap Esri/OSM walau template disebut di KETERANGAN/SUMBER (tidak menyesatkan: kami cantumkan sumber tile aktual).
- Logo SVG dari `public/img/bps.svg` dimuat `crossOrigin="anonymous"`. Jika browser menolak, gambar tetap dirender dengan border + teks placeholder.
- Tidak ada deteksi tabrakan label; untuk sub SLS dengan banyak titik dekat, nomor bangunan bisa saling menimpa.

## e. Gate selesai T6c
- [ ] `JPG â€” Template WSS` mengunduh A4 potret berisi logo, judul, legenda, blok admin, north arrow + skala, dan KETERANGAN/SUMBER.
- [ ] `PNG â€” Template WSS` menghasilkan lossless ukuran sama.
- [ ] Setiap titik menampilkan label `No. {no_bangunan}`.
- [ ] Tidak ada `SecurityError` saat tile CORS-friendly dimuat.
- [ ] QR-LOC/inset peta dilewat sesuai persetujuan pengguna.
- [ ] Tidak ada regresi di T1â€“T6 (phpunit 36/36 hijau).

## f. Definisi selesai T6c
T6c dianggap selesai bila seluruh gate Â§e lulus.


---
# T6d - Koreksi visual ekspor berbasis feedback pengguna

## a. Permintaan pengguna (TL;DR)
1. Frame ID SLS di kanan atas keluar batas kertas -> posisikan right-aligned dengan margin aman.
2. Logo BPS memanjang ke kanan -> pertahankan rasio viewBox 68x51 (1.33:1); ukuran ideal 18 mm x 24 mm.
3. Di samping logo, tulis judul BPS 2 baris italic Arial: baris 1 Badan Pusat Statistik, baris 2 kabupaten (dinamis dari nm_kab).
4. Orientasi kertas otomatis: panjang extent > tinggi -> landscape; legenda kanan. Tinggi > panjang -> potret; legenda bawah.
5. Batas sub SLS harus muncul -> drawGeometry() perbaiki agar semua ring tergambar (outer + hole) dengan fill evenodd.
6. Nomor bangunan tanpa prefix No.; label lebih kecil.

## b. Yang berubah di T6d
Lihat diff ringkas via git; detail di docs/progress-titik-bangunan-kegiatan.md (status T6d).

## c. Risiko
- Font tidak 1:1 QGIS (Arial italic).
- Layout landscape rekonstruksi, koordinat band pendekatan (bukan auto-ekstrak .qgz).
- Tidak ada deteksi tabrakan label.
- Skala 1:N memakai mpp * 200 dpi / 0.0254 (akurasi-fine).

## d. Gate selesai
Lihat tabel di docs/progress-titik-bangunan-kegiatan.md.

