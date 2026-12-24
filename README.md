# Institut Teknologi Banjarmasin — Portal Web UAS Project 3

Portal web resmi **Institut Teknologi Banjarmasin** (UAS "Praktik Web / Ujian Berbasis Project" — Project 3).

## Identitas
- **Nama:** Fathur Ramadhan
- **NIM:** `C050425007`
- **Kelas:** `SIKC 3B` — D4 Sistem Informasi Kota Cerdas, Politeknik Negeri Banjarmasin
- **Modul:** Project 3 — Institut Teknologi (Publikasi & Riset Dosen dengan Pencarian)

## Modul Khusus
Tabel/model `researchers` dan `publications` beserta relasinya (`Researcher hasMany Publication`, `Publication belongsTo Researcher`), halaman publik `/riset`, `/riset/{slug}`, `/dosen`, serta CRUD admin `/admin/peneliti` dan `/admin/riset` dengan pencarian end-to-end (`q`, `kategori`, `tahun`, `dosen`), paginasi, slug unik, dan validasi `FormRequest`.

Sesuai `docs/PRD.md:60-61`, **unggahan gambar hanya pada `researchers`** (field `foto_file`, folder `researchers/`); `publications` tidak memiliki kolom gambar.

RBAC dua role: `admin` (seluruh modul, termasuk `/admin/users`) dan `editor` (hanya `publications`, `researchers`, `posts`; modul lain menghasilkan HTTP 403).

## Tautan
- **GitHub:** https://github.com/fathurramadhan410-glitch/institut-teknologi-banjarmasin
- **Vercel (live):** https://institut-teknologi-banjarmasin.vercel.app/
- **Google Stitch:** `https://stitch.google.com/projects/10324070252558422646`

## Menjalankan Secara Lokal
1. Persyaratan: PHP 8.3+, Composer, Node 22+, database MySQL lokal (atau PostgreSQL Supabase untuk produksi).
2. `composer install` lalu `npm install`.
3. Salin `.env.example` menjadi `.env`, isi kredensial database dan storage sesuai lingkungan (lihat daftar variabel di bawah).
4. `php artisan key:generate`
5. `php artisan migrate` lalu `php artisan db:seed`
6. `npm run build` (atau `npm run dev` untuk pengembangan), lalu `php artisan serve`.

## Menjalankan Test
```bash
php artisan test
```
`phpunit.xml` memakai SQLite `:memory:` sehingga test tidak menyentuh database produksi.

## Variabel Lingkungan Utama
| Variabel | Keterangan |
|---|---|
| `APP_KEY`, `APP_URL` | Kunci aplikasi & URL publik |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database (produksi: `pgsql`, port `6543`) |
| `DB_SSLMODE` | `require` untuk Supabase PostgreSQL |
| `FILESYSTEM_DISK`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT` | S3 / Supabase Storage |
| `SEED_ADMIN_PASSWORD`, `SEED_EDITOR_PASSWORD` | Password akun hasil seeder (opsional; diisi via env, tidak ditulis di kode) |

## Deploy Manual ke Supabase & Vercel
1. Isi variabel lingkungan di panel Vercel (tanpa commit `.env`).
2. Jalankan migrasi dan seeder berikut pada database Supabase produksi:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=SekolahPascasarjanaFacultySeeder
   ```
   `SekolahPascasarjanaFacultySeeder` bersifat idempoten (`updateOrCreate` pada slug `sekolah-pascasarjana-dan-interdisiplin`) dan menjaga konsistensi 6 unit akademik (5 fakultas + 1 sekolah pascasarjana).
3. Pastikan `FILESYSTEM_DISK=s3` aktif agar unggahan tersimpan persisten di Supabase Storage.
