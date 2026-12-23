# Prompt Frontend ? Portal Institut Teknologi Banjarmasin (Revisi 4)

Baca `AGENTS.md`, `docs/PRD.md`, `design/DESIGN.md`, `design/tailwind.config.js`, seluruh layar HTML di `design/screens/`, serta aset gambar di `design/images/`.

Bangun **halaman publik** menggunakan **Laravel 13, Blade, Tailwind CSS v4, dan Alpine.js** sesuai desain **Revisi 4** dan responsif penuh pada lebar **360 px (mobile)** dan **1366 px (desktop)**.

## 1. Struktur Layout & Sistem Desain (Revisi 4)
- Salin seluruh aset gambar dari `design/images/` ke `public/images/` dan gunakan helper `asset('images/...')`.
- Perbarui `resources/css/app.css` (`@theme`) sesuai `design/DESIGN.md` dan `design/tailwind.config.js` rev 4:
  - `navy-utama`: `#0F2942`
  - `navy-gelap`: `#0B1C2E`
  - `biru-aksen` / `light-secondary`: `#0B5C8A`
  - `abu-muda` / `light-surface-container-low`: `#F4F6F8`
  - `light-surface-container`: `#EDF1F5`
  - `putih-bersih`: `#FFFFFF`, `teks-gelap`: `#0F172A`, `success`: `#166534`, `warning`: `#B45309`
  - Font: **Plus Jakarta Sans** (display/headline/title/label), **Instrument Sans** (body/tabel), dan **Spline Sans Mono** (NIDN, tahun publikasi, kode prodi, metrik).
- Buat layout utama `resources/views/layouts/app.blade.php` dengan:
  - **Header solid Navy (`#0F2942`)**, teks putih, logo perisai emas-putih **"ITB BANJARMASIN"**.
  - Navigasi desktop satu baris rapi (`Beranda | Profil | Fakultas | Prodi | Pascasarjana | Riset dan Publikasi | Fasilitas | Berita dan Pengumuman`) dan menu hamburger mobile berbasis **Alpine.js** yang rapi pada lebar **360 px**.
  - Tombol kanan atas berupa **outline pill "Login"** (tanpa kata "Admin" dan tanpa ikon).
  - **Footer Navy Gelap (`#0B1C2E`)** berisi logo perisai, info kontak, tautan akademik, sistem informasi, dan hak cipta.
- Buat komponen Blade reusable di `resources/views/components/` (badge, button, card, input-field, page-header, section-header, pagination) sesuai `design/components/`.

## 2. Halaman Publik yang Harus Dibangun
1. **Beranda (`/`)**:
   - **Hero Section terang** dengan gradasi putih lembut dari kiri ke kanan, foto gedung kampus terlihat jelas di tengah?kanan, slider interaktif berbasis Alpine.js, dan **4 kartu statistik kaca buram bernuansa biru es lembut**.
   - Sambutan Rektor & **Profil Pimpinan lengkap 4 kartu** (Rektor, Wakil Rektor I?III) + keterangan rangkap jabatan **Direktur Sekolah Pascasarjana** sebagai pimpinan **Sekolah Interdisipliner**.
   - Visi-misi ringkas.
   - Grid **5 Fakultas & Sekolah Pascasarjana**: kartu fakultas menggunakan **foto laboratorium/fasilitas** (`fak_*_lab.jpg`, bukan foto dekan) dan kartu Pascasarjana menggunakan foto gedung (`pascasarjana_gedung.jpg`, bukan blok biru polos).
   - Sorotan Riset & Publikasi terbaru (tautan ke `/riset/{slug}`), berita terbaru, pengumuman penting, fasilitas unggulan, dan testimoni.
2. **Profil (`/profil`)**:
   - Sejarah singkat, visi, misi, tujuan, **4 kartu jajaran pimpinan (Rektor & WR I?III)**, keterangan rangkap jabatan Direktur Pascasarjana/Sekolah Interdisipliner, serta jajaran dekan 5 fakultas.
3. **Fakultas (`/fakultas` & `/fakultas/{slug}`)**:
   - Daftar 5 fakultas dengan visual laboratorium/fasilitas dan kartu Sekolah Pascasarjana bergambar gedung.
   - Halaman detail fakultas dengan switcher 5 fakultas, statistik, sejarah, sambutan dekan, dan daftar prodi.
4. **Program Studi (`/prodi`, `/program-studi`, `/prodi/{slug}`)**:
   - 4 kartu statistik (Total, Sarjana & D4, Magister S2, Doktor S3).
   - Filter **Fakultas** dan filter **Jenjang (D4/S1/S2/S3)** keduanya memakai dropdown **`<select>`** sejajar rapi (tanpa teks hitungan "12 program studi" di bar filter).
   - Grid kartu prodi dengan paginasi 6 kartu/halaman dan halaman detail `/prodi/{slug}`.
5. **Pascasarjana (`/pascasarjana` & `/pascasarjana/{slug}`)**:
   - Sambutan Direktur Sekolah Pascasarjana & Sekolah Interdisipliner, foto gedung, 3 kartu statistik (S2, S3, Total), 3 kontrol filter sejajar (dropdown fakultas, toggle S2/S3, toggle Sekolah Interdisipliner), dan katalog 29 program.
6. **Riset & Publikasi Dosen (`/riset`, `/riset/{slug}`, `/dosen`) ? Modul Khusus**:
   - `/riset`: pencarian kata kunci (judul, abstrak, nama dosen/NIDN, tahun), filter kategori (`riset`/`publikasi`), filter tahun, filter `?dosen={slug}`, dan paginasi 10 data/halaman.
   - **`/riset/{slug}`**: halaman detail memuat judul, kategori, tahun, foto & nama dosen, NIDN, fakultas/unit, jurnal/hibah, abstrak lengkap, metode, tautan eksternal, serta **elemen visualisasi singkat** (grafik batang horizontal SVG indikator kinerja & 3 kartu metrik ringkas).
   - `/dosen`: direktori dosen/peneliti dengan pencarian dan paginasi 10 data/halaman, tautan **"Lihat Riset & Publikasi"** ? `/riset?dosen={slug}`.
7. **Fasilitas (`/fasilitas`)**:
   - Galeri dan daftar fasilitas kampus dengan filter kategori Alpine.js.
8. **Berita & Pengumuman (`/berita` & `/berita/{slug}`)**:
   - Filter tipe (`berita`/`pengumuman`), pencarian kata kunci, paginasi 10 data/halaman, dan detail berbasis slug unik.

## 3. Ketentuan Teknis & Kualitas
- Tidak boleh ada *horizontal overflow* pada lebar layar **360 px** dan **1366 px**.
- Semua teks, kontras tombol, dan spasi rapi di **360 px** dan **1366 px**.
- Gunakan data dari controller/database (dengan fallback rapi jika tabel masih kosong atau siap dihubungkan ke `DatabaseSeeder`).
- Pastikan seluruh route di `routes/web.php` berfungsi tanpa error 404/500, lolos `npm run build`, dan lulus `php artisan test`.
