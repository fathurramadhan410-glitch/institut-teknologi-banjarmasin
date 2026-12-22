# PRD Portal Institusi Institut Teknologi Banjarmasin

## 1. Latar Belakang dan Tujuan
Portal web resmi **Institut Teknologi Banjarmasin** sebagai pusat informasi akademik, profil institusi, fakultas, program studi, pascasarjana, fasilitas, berita, pengumuman, serta etalase **riset dan publikasi dosen** dengan fitur pencarian. Seluruh konten dikelola secara dinamis melalui panel admin berbasis role (Admin dan Editor).

## 2. Pengguna dan Peran (RBAC)
- **Pengunjung (Publik)**: calon mahasiswa, mahasiswa, dosen, peneliti, orang tua, dan mitra industri yang mengakses informasi kampus serta mencari data dosen, riset, dan publikasi tanpa perlu login.
- **Editor**: mengelola konten dinamis berupa **Berita & Pengumuman**, **Riset & Publikasi (`publications`)**, dan **Data Dosen/Peneliti (`researchers`)**. Editor **tidak memiliki akses** ke manajemen pengguna (ditolak dengan HTTP **403 Forbidden**).
- **Admin**: memiliki akses penuh ke seluruh modul portal, termasuk halaman profil/visi-misi, fakultas, program studi/pascasarjana, fasilitas, hero slider, testimoni, tautan footer, serta **Manajemen Pengguna** (`/admin/users`).

## 3. Arsitektur Menu & Fitur Publik
Menu navigasi utama: **Beranda | Profil | Fakultas | Prodi | Pascasarjana | Riset dan Publikasi | Fasilitas | Berita dan Pengumuman**

1. **Beranda (`/`)**
   - Hero slider utama (dinamis dari database).
   - Sambutan pimpinan/rektor.
   - Ringkasan Fakultas, Prodi & Program Pascasarjana unggulan.
   - Sorotan Riset & Publikasi terbaru.
   - Berita terbaru & pengumuman penting.
   - Fasilitas unggulan & testimoni civitas akademika/alumni.
   - Footer lengkap berisi kontak, peta lokasi singkat, dan tautan sistem informasi.

2. **Profil (`/profil`)**
   - Sejarah singkat, visi, misi, tujuan, serta struktur pimpinan institusi.

3. **Fakultas (`/fakultas` dan `/fakultas/{slug}`)**
   - **Daftar Fakultas (`/fakultas`)**: menampilkan 5 fakultas di Institut Teknologi Banjarmasin dalam bentuk kartu (nama fakultas, dekan, ringkasan, dan jumlah prodi).
   - **Detail Fakultas (`/fakultas/{slug}`)**: saat salah satu fakultas diklik, tampil profil lengkap fakultas beserta daftar seluruh Program Studi yang berada di bawah naungannya.

4. **Prodi (`/prodi` dan `/prodi/{slug}`)**
   - **Daftar Prodi (`/prodi`)**: menampilkan seluruh program studi (D4/S1) dengan filter berdasarkan fakultas atau jenjang.
   - **Detail Program Studi (`/prodi/{slug}`)**: saat salah satu program studi diklik, muncul halaman khusus prodi (nama prodi, fakultas induk, jenjang, akreditasi, deskripsi, prospek karier, dan tautan kembali ke fakultasnya).

5. **Pascasarjana (`/pascasarjana` dan `/pascasarjana/{slug}`)**
   - Halaman khusus program Magister (S2) dan Doktor (S3) beserta fokus keilmuan, deskripsi kurikulum singkat, dan informasi umum penerimaan.

6. **Riset dan Publikasi (`/riset` & `/dosen`) — *Modul Khusus Project No. 3***
   - **Tab/Halaman Riset dan Publikasi (`/riset`)**: menampilkan daftar publikasi ilmiah dan proyek riset dosen dengan **pencarian kata kunci** (judul, abstrak, atau nama dosen), **filter kategori** (`riset` / `publikasi`), **filter tahun**, dan **paginasi 10 data per halaman**.
   - **Tab/Halaman Direktori Dosen/Peneliti (`/dosen`)**: menampilkan profil peneliti (`researchers`) lengkap dengan foto, NIDN, jabatan fungsional, dan bidang keahlian (paginasi 10 data per halaman). Setiap kartu memiliki tombol **"Lihat Riset & Publikasi"** yang mengarah ke `/riset?dosen={slug}`.

7. **Fasilitas (`/fasilitas`)**
   - Galeri dan daftar fasilitas kampus (laboratorium komputasi, bengkel rekayasa, perpustakaan, ruang seminar, dan fasilitas olahraga) lengkap dengan foto dan deskripsi.

8. **Berita dan Pengumuman (`/berita` dan `/berita/{slug}`)**
   - Daftar berita dan pengumuman dengan tab/filter tipe (`berita` / `pengumuman`), pencarian kata kunci, paginasi 10 data per halaman, dan halaman detail konten lengkap.

## 4. Fitur Panel Admin & Editor (`/admin`)
- **Autentikasi Manual** (tanpa registrasi publik): login dengan email & password, proteksi percobaan login (`throttle:5,1`), regenerasi sesi saat login, dan logout dengan method `POST`.
- **Dashboard (`/admin`)**: ringkasan statistik jumlah berita, pengumuman, fakultas, prodi, dosen, dan publikasi sesuai role.
- **CRUD Konten Umum (Admin)**:
  - Hero Slider (`hero_slides`)
  - Halaman Profil, Sambutan & Visi-Misi (`pages`)
  - Fakultas (`faculties`)
  - Program Studi & Pascasarjana (`study_programs` — dibedakan dengan kolom `jenjang` dan `is_pascasarjana`)
  - Fasilitas (`facilities`)
  - Testimoni (`testimonials`)
  - Tautan Footer (`site_links`)
- **CRUD Konten Publikasi & Berita (Admin & Editor)**:
  - Berita & Pengumuman (`posts`)
  - **Dosen/Peneliti (`researchers`)** termasuk unggah/ganti foto profil
  - **Riset & Publikasi (`publications`)** yang terhubung ke dosen (`researcher_id`)
- **Manajemen Pengguna (Khusus Admin — `/admin/users`)**:
  - Tambah, ubah, hapus akun pengguna dan pengaturan role (`admin` / `editor`). Akses oleh **Editor** wajib mengembalikan HTTP **403**.

## 5. Rancangan Basis Data (Minimal 4 Tabel Utama + Modul Khusus)
1. `users`: `id`, `name`, `email` (unik), `password` (hashed), `role` (`admin` / `editor`), timestamps.
2. `pages`: `id`, `key` (unik, mis. `sambutan`, `visi-misi`, `sejarah`), `judul`, `isi`, `gambar`, timestamps.
3. `hero_slides`: `id`, `judul`, `subjudul`, `gambar`, `tautan`, `urutan`, `is_active`, timestamps.
4. `faculties`: `id`, `nama`, `slug` (unik), `dekan`, `deskripsi`, `gambar`, timestamps.
5. `study_programs`: `id`, `faculty_id` (nullable FK ke `faculties` untuk Pascasarjana), `nama`, `slug` (unik), `jenjang` (`D4`, `S1`, `S2`, `S3`), `akreditasi`, `deskripsi`, `prospek_karier`, `is_pascasarjana` (boolean), timestamps.
6. `facilities`: `id`, `nama`, `slug` (unik), `kategori`, `deskripsi`, `gambar`, timestamps.
7. `posts`: `id`, `user_id` (FK ke `users`), `judul`, `slug` (unik), `tipe` (`berita` / `pengumuman`), `ringkasan`, `isi`, `gambar`, `published_at`, timestamps.
8. `testimonials`: `id`, `nama`, `peran`, `isi`, `foto`, timestamps.
9. `site_links`: `id`, `label`, `url`, `kelompok`, `urutan`, timestamps.
10. **`researchers` (Modul Khusus)**: `id`, `nidn` (unik), `nama`, `slug` (unik), `jabatan`, `email`, `bidang_keahlian`, `foto`, timestamps.
11. **`publications` (Modul Khusus)**: `id`, `researcher_id` (FK ke `researchers`, `cascadeOnDelete`), `judul`, `slug` (unik), `kategori` (`riset` / `publikasi`), `tahun`, `abstrak`, `tautan_eksternal`, timestamps.

## 6. Kebutuhan Non-Fungsional & Keamanan
- **Responsif**: rapi dan tidak ada *horizontal overflow* pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).
- **Validasi & Keamanan**: validasi sisi server menggunakan Form Request, proteksi CSRF di semua form, escaping output Blade (`{{ }}`), password di-hash otomatis, dan slug unik pada setiap konten publik.
- **Portabilitas Database**: seluruh query menggunakan Eloquent ORM, `with()` (eager loading untuk mencegah N+1), dan `whereLike()` agar berjalan mulus di **MySQL (lokal)** maupun **PostgreSQL (Supabase)**.

## 7. Teknologi & Deployment
- **Framework**: Laravel 13, Blade, Tailwind CSS, Alpine.js (dikelola melalui Vite).
- **Database Lokal**: MySQL (Laragon).
- **Database & Storage Produksi**: PostgreSQL di **Supabase** (**Data API dinonaktifkan**) dan **Supabase Storage** untuk file unggahan gambar.
- **Hosting**: **Vercel** (deploy online).

## 8. Di Luar Lingkup (Out of Scope)
- Pendaftaran Mahasiswa Baru (PMB) online, SIAKAD, pembayaran UKT, serta registrasi akun publik.

## 9. Kriteria Selesai (Acceptance Criteria)
1. Kedelapan menu utama (Beranda, Profil, Fakultas, Prodi, Pascasarjana, Riset dan Publikasi, Fasilitas, Berita dan Pengumuman) dapat diakses publik dan datanya berasal dari database.
2. Alur **Fakultas → Daftar Prodi → Detail Prodi** serta filter halaman `/prodi` berfungsi dengan benar.
3. Halaman `/dosen` menampilkan paginasi 10 data per halaman dan tautan ke `/riset?dosen={slug}` otomatis memfilter karya dosen tersebut.
4. Pencarian kata kunci dan filter kategori di `/riset` berfungsi baik di MySQL lokal maupun PostgreSQL Supabase.
5. Role **Editor** mendapat HTTP **403** saat mencoba mengakses `/admin/users`.
6. Minimal **5 feature test** lulus saat menjalankan `php artisan test` (termasuk pengujian halaman publik, pencarian riset, CRUD, dan penolakan Editor 403).
7. Tampilan bersih dan rapi pada ukuran **360 px** dan **1366 px**.
8. Aplikasi berhasil online di Vercel, terhubung ke PostgreSQL Supabase dengan Data API nonaktif, dan gambar dimuat dari Supabase Storage.