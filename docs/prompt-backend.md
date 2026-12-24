# Prompt Backend - Tugas No. 9 (Riset & Publikasi)

## Prompt yang Dikerjakan
Kerjakan Tugas No. 9 pada proyek Laravel 13 Institut Teknologi Banjarmasin (fokus modul: Riset & Publikasi). Gunakan PHP 8.3.37 Laragon (`C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64`).

Lakukan seluruh langkah berikut secara berurutan:
1. Audit migration, model, dan seeder yang sudah ada (`database/migrations/`, `database/seeders/`, `app/Models/`), khususnya untuk tabel `users` (kolom `role`: `admin` dan `editor`), `publications`, dan `researchers`. Lengkapi atau sesuaikan jika ada yang kurang agar terhubung penuh ke halaman publik `/riset` dan `/riset/{slug}`.
2. Siapkan sistem autentikasi **native Laravel** (rute `/login`, proses login/logout, middleware `auth` + proteksi `role`) yang terhubung ke tombol "Login" di header kanan atas. Desain halaman `/login` dengan konsep **split-screen layout** (dua kolom berdampingan 50:50 penuh setinggi layar `min-h-screen`):
   - **Panel kiri (branding):** latar solid Navy Akademik (`#0F2942`) atau foto gedung kampus dengan overlay Navy gelap yang elegan. Tampilkan logo resmi "ITB BANJARMASIN", nama "Institut Teknologi Banjarmasin", dan slogan singkat kampus (mis. *"Inovasi Teknologi untuk Pembangunan Banua"*) secara rapi.
   - **Panel kanan (form login):** latar putih bersih berisi form terpusat (judul "Login Portal", input Email, input Password, checkbox "Ingat saya", tombol submit "Login" warna `#0F2942`, dan tautan "<- Kembali ke Beranda").
   - **Responsif mobile (360 px):** kedua panel otomatis menumpuk vertikal (branding ringkas di atas, form login di bawah) tanpa horizontal overflow.
   - **Gaya visual:** minimalis, profesional, dan selaras dengan Revisi 4 (tanpa ornamen berlebihan).
3. Bangun atau lengkapi **CRUD Admin untuk modul Riset & Publikasi** (`/admin/riset`): daftar data + pencarian, tambah, edit, hapus, validasi input, serta flash message. Gunakan desain bersih dengan palet Navy Akademik (`#0F2942`) dan pastikan responsif.
4. Jalankan `php artisan migrate --seed` (jangan hapus data penting yang sudah ada jika tidak diperlukan), lalu buat/lengkapi *feature test* (halaman publik, login/logout, proteksi role, dan CRUD Riset & Publikasi) dan jalankan `php artisan test`.
5. Simpan dokumentasi prompt ini beserta ringkasan migration/tabel, daftar rute admin, akun dummy hasil seeder (email & password), file yang dibuat/diubah, dan ringkasan hasil `php artisan test` ke dalam file `docs/prompt-backend.md`.

## Ringkasan Audit & Perubahan
- Audit menemukan `users` belum punya kolom `role`, serta tabel/model/seeder `researchers` dan `publications` belum ada.
- `PortalRepository` sudah membaca tabel `researchers`/`publications` dari DB (dengan fallback data); sehingga setelah migrasi+seed, halaman publik `/riset` dan `/riset/{slug}` terhubung penuh ke database.
- Autentikasi native Laravel ditambahkan (session + guard `web`), tombol "Login" header sudah mengarah ke `route('login')`.

## Spesifikasi Halaman Login & Lupa Password
- **Struktur:** halaman auth berdiri sendiri penuh satu layar (`<!DOCTYPE html>`, `min-h-screen`), split-screen 50:50 di desktop (1366 px), tanpa header/navbar/footer. Logika autentikasi native Laravel dan alur reset password tidak diubah.
- **Konsistensi UI auth:** `/login` (`resources/views/auth/login.blade.php`), `/lupa-password` (`resources/views/auth/forgot-password.blade.php`), dan `/reset-password/{token}` (`resources/views/auth/reset-password.blade.php`) memakai panel kiri yang sama melalui partial `resources/views/auth/partials/branding-panel.blade.php`.
- **Panel kiri (sama untuk semua halaman auth):** foto gedung kampus (`images/hero_kampus_1.jpg`, `object-cover`) dengan overlay Navy `#0F2942` seimbang (gedung tetap terlihat jelas, teks putih tajam). Pojok kiri atas: logo resmi + `ITB BANJARMASIN` / `Institut Teknologi Banjarmasin`. Bagian kiri bawah menampilkan teks landing page (tanpa tanda kutip dan tanpa atribusi nama Rektor): judul/slogan tebal putih `Mencetak Inovator Teknologi Berdaya Saing Global dari Kalimantan`, lalu deskripsi `Institut Teknologi Banjarmasin mengintegrasikan pendidikan tinggi rekayasa, sains data, dan riset terapan lahan basah untuk menjawab tantangan industri masa depan.` dengan gaya putih lembut (`text-white/85`), `max-w-lg`, `leading-relaxed`.
- **Panel kanan login:** latar putih/abu lembut, form dalam kartu berbingkai biru Navy (`border border-[#0F2942]/15`, `rounded-2xl`, `bg-white`, `shadow-lg shadow-[#0F2942]/5`, `p-8 sm:p-10`). Isi: label `AKSES AKUN`, judul `Login Portal`, input Email & Password (ikon mata show/hide), checkbox `Ingat saya`, tautan `Lupa password?` ke `route('password.request')`, tombol `Login` (`rounded-lg`, `#0F2942`, hover `#163A5C`). Tautan `← Kembali ke Beranda` berada di luar/tepat di bawah kotak form. Sudut input/tombol seragam `rounded-lg`; error validasi tampil jelas.
- **Panel kanan lupa/reset password:** selaras dengan kartu login (`border border-[#0F2942]/15`). Lupa password: label `PEMULIHAN AKUN`, judul `Lupa Password`, input Email, tombol `Kirim Tautan Reset Password`, tautan `← Kembali ke Login`. Reset password: form password baru + konfirmasi dengan token reset. Pesan status/error tampil jelas.
- **Alur lupa password (fungsional):** route `password.request`, `password.email`, `password.reset`, `password.update` terdaftar (middleware `guest`, `throttle:5,1`). Menggunakan password broker Laravel (`password_reset_tokens`): `/lupa-password` validasi email terdaftar dan kirim tautan reset (`MAIL_MAILER=log` untuk lokal) dengan pesan status jelas; `/reset-password/{token}` validasi token/email dan simpan password baru.
- **Responsif mobile (360 px):** panel menumpuk vertikal (branding/gedung/slogan di atas, kartu form di bawah), tanpa teks terpotong dan tanpa horizontal overflow.

## Migration / Tabel
| Migration | Tabel / Aksi | Kolom penting |
|---|---|---|
| `0001_01_01_000000_create_users_table.php` (existing) | `users`, `password_reset_tokens`, `sessions` | `name`, `email`, `password`, timestamps |
| `2026_12_23_000001_add_role_to_users_table.php` | alter `users` | tambah `role` (string, default `editor`, indexed) |
| `2026_12_23_000002_create_researchers_table.php` | `researchers` | `id`, `slug` (unique), `nidn` (unique), `nama`, `jabatan`, `email`, `bidang_keahlian`, `foto`, timestamps |
| `2026_12_23_000003_create_publications_table.php` | `publications` | `id`, `researcher_id` (FK -> researchers cascade), `slug` (unique), `kategori` (enum riset/publikasi), `tahun` (indexed), `judul`, `abstrak`, `tautan_eksternal`, timestamps, index (`kategori`,`tahun`) |

Relasi: `Researcher hasMany Publication`, `Publication belongsTo Researcher`.

## Daftar Rute Admin / Auth
| Method | URL | Nama | Middleware | Keterangan |
|---|---|---|---|---|
| GET | `/login` | `login` | `guest` | Form login split-screen |
| POST | `/login` | `login.store` | `guest`, `throttle:5,1` | Proses login |
| GET | `/lupa-password` | `password.request` | `guest` | Form lupa password |
| POST | `/lupa-password` | `password.email` | `guest`, `throttle:5,1` | Kirim tautan reset password |
| GET | `/reset-password/{token}` | `password.reset` | `guest` | Form password baru |
| POST | `/reset-password` | `password.update` | `guest`, `throttle:5,1` | Simpan password baru |
| POST | `/logout` | `logout` | `auth` | Logout |
| GET | `/admin/riset` | `admin.publications.index` | `auth`, `role:admin,editor` | Daftar + cari/filter riset/publikasi |
| GET | `/admin/riset/create` | `admin.publications.create` | `auth`, `role:admin,editor` | Form tambah |
| POST | `/admin/riset` | `admin.publications.store` | `auth`, `role:admin,editor` | Simpan data baru |
| GET | `/admin/riset/{publication}/edit` | `admin.publications.edit` | `auth`, `role:admin,editor` | Form edit |
| PUT/PATCH | `/admin/riset/{publication}` | `admin.publications.update` | `auth`, `role:admin,editor` | Update data |
| DELETE | `/admin/riset/{publication}` | `admin.publications.destroy` | `auth`, `role:admin,editor` | Hapus data |
| GET | `/admin/users` | `admin.users.index` | `auth`, `role:admin` | Khusus admin (editor mendapat 403) |

## Akun Dummy Seeder
| Role | Nama | Email | Password |
|---|---|---|---|
| admin | Administrator ITB Banjarmasin | `admin@itb-banjarmasin.ac.id` | `<disetel-via-env>` |
| editor | Editor Portal ITB Banjarmasin | `editor@itb-banjarmasin.ac.id` | `<disetel-via-env>` |

## File yang Dibuat/Diubah
**Dibuat:**
- `database/migrations/2026_12_23_000001_add_role_to_users_table.php`
- `database/migrations/2026_12_23_000002_create_researchers_table.php`
- `database/migrations/2026_12_23_000003_create_publications_table.php`
- `app/Models/Researcher.php`
- `app/Models/Publication.php`
- `database/seeders/ResearcherSeeder.php`
- `database/seeders/PublicationSeeder.php`
- `app/Http/Middleware/EnsureUserHasRole.php`
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Requests/Admin/PublicationRequest.php`
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- `app/Http/Controllers/Auth/NewPasswordController.php`
- `app/Http/Controllers/Admin/PublicationController.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/forgot-password.blade.php`
- `resources/views/auth/reset-password.blade.php`
- `resources/views/auth/partials/branding-panel.blade.php`
- `resources/views/components/admin/layouts/app.blade.php`
- `resources/views/admin/publications/index.blade.php`
- `resources/views/admin/publications/_form.blade.php`
- `resources/views/admin/publications/create.blade.php`
- `resources/views/admin/publications/edit.blade.php`
- `tests/Feature/AuthAndAdminPublicationTest.php`
- `docs/prompt-backend.md`

**Diubah:**
- `app/Models/User.php` (fillable `role`, helper `isAdmin/isEditor`)
- `database/seeders/DatabaseSeeder.php` (akun admin/editor + call seeder riset/publikasi)
- `bootstrap/app.php` (alias middleware `role`, redirect guest/auth)
- `routes/web.php` (route login/logout/lupa-password/reset + route group admin CRUD riset + `/admin/users` 403-for-editor)
- `resources/views/pages/login-placeholder.blade.php` (diarahkan ke login baru)

## Ringkasan Hasil `php artisan test`
Perintah: `& "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe" artisan test`

Hasil:
- `PASS  Tests\Unit\ExampleTest` (1 test)
- `PASS  Tests\Feature\AuthAndAdminPublicationTest` (6 tests): login page, login/logout, editor ditolak `/admin/users` (403), admin dapat akses `/admin/users`, CRUD admin riset/publikasi, halaman publik `/riset` & detail tampil data DB
- `PASS  Tests\Feature\ExampleTest` (1 test)
- `PASS  Tests\Feature\PublicPagesTest` (4 tests): halaman publik, pencarian/filter riset, filter/paginasi, slug 404

**Total: 12 passed (64 assertions), Duration: 7.61s**

## Catatan Eksekusi
- `php artisan migrate --seed --force` berhasil menjalankan 3 migration baru; proses seeder awal sempat gagal karena BOM UTF-8 pada file seeder baru, lalu diperbaiki (UTF-8 tanpa BOM) dan `php artisan db:seed --force` dijalankan ulang hingga sukses.
- Tidak ada data penting yang dihapus; migration bersifat additive dan seeder menggunakan `updateOrCreate`.

## Fase 2: Penyelesaian Kekurangan Struktur (Sesuai PRD & Hasil Audit)

Bagian ini merangkum pekerjaan lanjutan untuk menutup gap hasil audit (tanpa menimpa pekerjaan Fase 1 yang sudah lulus).

### Target Pekerjaan
1. **Tabel utama PRD (di luar `users`)**: mempertahankan `researchers` dan `publications`, serta menambah tabel inti PRD `posts`, `faculties`, `study_programs`, `facilities`, `pages`, `hero_slides`, `testimonials`, `site_links` (migration + model Eloquent + seeder dari data awal/fallback).
2. **Slug unik & konten publik**: tabel konten publik (`posts`, `faculties`, `study_programs`, `facilities`) memiliki `slug` unik (constraint migration); `pages` memakai `key` dan `slug` unik; penanganan slug unik di backend (`Rule::unique(...)->ignore(...)` + generator suffix saat duplikat) untuk modul CRUD terkait.
3. **CRUD admin + validasi + paginasi**: CRUD admin lengkap untuk `researchers` dan seluruh tabel baru; `FormRequest` untuk validasi server-side `store/update`; daftar admin/publik memakai `paginate(10)->withQueryString()` dan tautan paginasi Blade.
4. **Integrasi publik**: `PortalRepository`/halaman publik mengambil data dinamis dari database (dengan fallback aman bila tabel/data kosong) sehingga menu publik menampilkan data DB.
5. **Otorisasi role**:
   - `role:admin,editor`: modul konten (`publications`, `researchers`, `posts`).
   - `role:admin` saja: modul sistem/master struktur (`facilities`, `hero-slides`, `testimonials`, `users`, `site-links`, `pages`, `fakultas`, `prodi`) -> editor mendapat HTTP 403.
6. **Pengujian**: tambah feature test untuk CRUD entitas baru (`posts`, `researchers`, dll.), penanganan slug unik saat judul sama, dan verifikasi HTTP 403 saat editor mengakses modul admin-only baru. `phpunit.xml` tetap SQLite in-memory (`:memory:`).

## Revisi Perbaikan Audit

Kerjakan seluruh perbaikan backend, keamanan, validasi, seeder, dan dokumentasi UAS Project 3 (Institut Teknologi — Fathur Ramadhan, NIM C050425007) pada repositori Laravel 13 ini (`institut-teknologi-banjarmasin`, basis commit `4686da9`).

Tambahkan salinan teks prompt ini ke bagian paling bawah file `docs/prompt-backend.md` di bawah subjudul baru `## Revisi Perbaikan Audit` sebagai bukti dokumentasi prompt UAS — JANGAN menimpa atau menghapus isi lama di file tersebut, dan jangan menyertakan password atau API key apa pun.

=== ATURAN KERAS: ZERO UI / COLOR CHANGE ===
1. DILARANG mengubah desain visual, warna, font, spacing, struktur HTML/layout, maupun class Tailwind CSS di file mana pun (`resources/css/*`, `resources/js/*`, `design/*`, `public/images/*`, `resources/views/partials/_faculty-visual.blade.php`, `resources/views/admin/faculties/_form.blade.php`, `resources/views/pages/riset/show.blade.php`, `resources/views/admin/researchers/_form.blade.php`).
2. Sentuhan pada file `.blade.php` HANYA diizinkan untuk poin logika/teks No. 3b, 3c, dan 6 di bawah ini — tanpa menyentuh class CSS atau markup layout.
3. DILARANG membaca, mengedit, atau menampilkan isi file `.env`.
4. DILARANG mengubah `config/filesystems.php`, `config/database.php`, `vercel.json`, `Dockerfile`, `docker/nginx.conf`, `app/Support/PortalFallbackData.php`, maupun file migrasi lama (`database/migrations/2026_12_23_*` dan `2026_12_24_*`).
5. DILARANG menjalankan perintah destruktif database (`migrate:fresh`, `migrate:reset`, `migrate:rollback`, `db:wipe`), DILARANG menyentuh database Supabase produksi secara otomatis, dan DILARANG menjalankan `git commit` atau `git push`.
6. Jangan mengubah atau menghapus `docs/audit-kesesuaian-uas.md` dan `docs/feedback-opencode-uas.md` (biarkan saya tangani manual nanti). Pastikan `session-ses_d5ed.md` tetap dalam status terhapus (`D`).
7. Jangan membuat file prompt baru di `docs/` (gabungkan ke bagian bawah `docs/prompt-backend.md` saja) dan jangan melakukan refactor di luar daftar tugas di bawah ini.

=== DAFTAR PERBAIKAN WAJIB ===
1. [Tinggi — Bug `/riset/{slug}`] `app/Support/PortalRepository.php:326-335` dan `:405-414`
   - Selaraskan kembali pemetaan `kpi` dan `metrics` agar cocok dengan struktur `PortalFallbackData.php:252-258` dan ekspektasi `resources/views/pages/riset/show.blade.php:75-94` (angka persentase masuk ke field progress bar, label/string masuk ke field teks — jangan ubah `riset/show.blade.php`).
   - Pastikan publikasi baru dari Admin (tanpa entri di `PortalFallbackData`) tidak pernah menampilkan teks rusak seperti `Hibah%`, `Aktif%`, atau `style="width: Hibah%"`.
   - Rapikan `findPublication()` agar melakukan query langsung `where('slug', $slug)` daripada memuat `publications(perPage: 200)` (hanya jika tetap kompatibel dengan mekanisme fallback dan semua test yang ada).

2. [Tinggi — Keamanan Produksi] `api/index.php:3-5`
   - Matikan `display_errors` (`'0'`), `display_startup_errors` (`'0'`), dan sesuaikan `error_reporting` agar detail error/stack trace tidak bocor ke publik pada produksi Vercel.

3. [Tinggi — Konsistensi 6 Unit Akademik]
   - (a) `database/seeders/DatabaseSeeder.php:33-44`: panggil `SekolahPascasarjanaFacultySeeder::class` (idempoten, tepat 5 fakultas + 1 `sekolah-pascasarjana-dan-interdisiplin` tanpa duplikasi).
   - (b) `resources/views/pages/prodi/index.blade.php:73-76`: saring `pascasarjana|interdisiplin` pada logika daftar opsi dropdown fakultas agar tidak muncul dua opsi mirip (jangan ubah HTML/class dropdown).
   - (c) `resources/views/pages/fakultas/show.blade.php:13-21`: saring unit ke-6 (`sekolah-pascasarjana-dan-interdisiplin`) dari switcher tab fakultas reguler (jangan ubah CSS/styling tab).

4. [Tinggi — Keamanan Password Seeder] `database/seeders/DatabaseSeeder.php:18,28`
   - Pindahkan password demo literal agar membaca `env('SEED_ADMIN_PASSWORD', ...)` dan `env('SEED_EDITOR_PASSWORD', ...)` (periksa semua referensi di `tests/` terlebih dahulu supaya tidak ada Feature Test yang gagal; jangan tampilkan nilai password di output laporan).

5. [Sedang — Konsistensi Upload Backend] `app/Http/Controllers/Admin/ResearcherController.php:22-54`
   - Gunakan helper trait `UploadsPortalMedia` (folder tujuan tetap `researchers/` agar file yang sudah ada di Supabase S3 tidak terganggu) lengkap dengan `try/catch` saat menghapus file lama, seragam dengan 7 modul lainnya.
   - Jangan ubah tampilan/markup `resources/views/admin/researchers/_form.blade.php`. Pastikan tetap kompatibel dengan `PortalMediaUploadTest` dan `AuthAndAdminPublicationTest`.

6. [Sedang — Validasi Keamanan & Mojibake]
   - `app/Http/Requests/Admin/SiteLinkRequest.php`: tambahkan validasi format URL yang aman (hanya skema `http://` atau `https://`) pada field `url` agar menolak skema berbahaya seperti `javascript:`.
   - `resources/views/layouts/app.blade.php:6-7` (`<meta description>` dan `<title>`) serta `resources/views/pages/home.blade.php:42`: perbaiki karakter rusak `?` menjadi tanda pisah `—` (em dash UTF-8) saja, tanpa mengubah teks atau styling lain.

7. [Sedang — Konfigurasi Lingkungan & Build Lokal]
   - `.env.example:23,37,59-63`: lengkapi dengan placeholder bersih (tanpa nilai rahasia) agar mendokumentasikan kebutuhan produksi Supabase PostgreSQL & S3 (`DB_CONNECTION=pgsql`, `DB_PORT=6543`, `DB_SSLMODE=require`, `FILESYSTEM_DISK=s3`, `AWS_ENDPOINT=`, `AWS_URL=`, serta `SEED_ADMIN_PASSWORD=` dan `SEED_EDITOR_PASSWORD=`).
   - `package.json:8-9`: hapus `&& rm -rf node_modules` dari script `build` lokal agar aman dijalankan di Windows/PowerShell (jangan hapus `vercel-build` bila masih dipakai Vercel).

8. [Kepatuhan `AGENTS.md` — Minor Aman] `app/Http/Controllers/Admin/UserController.php:28`
   - Ganti `orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")` dengan `orderBy('role')` (secara alfabetis `admin` tetap di atas `editor`) agar patuh penuh pada larangan raw SQL di `AGENTS.md:14` tanpa mengubah hasil urutan tampilan.

9. [Dokumentasi Repo]
   - `docs/prompt-backend.md:62-63` dan `:125`: sensor/ganti teks password literal menjadi placeholder (mis. `<disetel-via-env>`), selaraskan catatan RBAC agar cocok dengan `routes/web.php` (`facilities`, `hero-slides`, dan `testimonials` khusus `role:admin`), lalu **tambahkan** teks prompt ini di bagian paling bawah file di bawah subjudul `## Revisi Perbaikan Audit` tanpa menghapus isi lama.
   - `README.md:1-58`: ganti template bawaan Laravel dengan dokumentasi ringkas proyek:
     * Identitas: Fathur Ramadhan, NIM `C050425007`, Kelas `SIKC 3B`, D4 Sistem Informasi Kota Cerdas, Politeknik Negeri Banjarmasin, Project 3 — Institut Teknologi.
     * Modul khusus: `researchers` & `publications` dengan pencarian end-to-end (jelaskan singkat bahwa upload gambar hanya pada `researchers` sesuai `docs/PRD.md:60-61`).
     * Tautan: GitHub `https://github.com/fathurramadhan410-glitch/institut-teknologi-banjarmasin`, Vercel `https://institut-teknologi-banjarmasin.vercel.app/`, dan satu baris placeholder untuk tautan proyek Google Stitch (tanpa API key).
     * Panduan singkat menjalankan lokal, menjalankan test, dan daftar variabel lingkungan + perintah manual deploy (`php artisan migrate`, `php artisan db:seed --class=SekolahPascasarjanaFacultySeeder`). Tanpa mencantumkan password atau API key.

=== VERIFIKASI ===
1. Tambahkan/sesuaikan assertion di `tests/Feature/` (tanpa melemahkan atau menghapus assertion lama) untuk membuktikan:
   - `/riset/{slug}` untuk publikasi baru dari DB (bukan di `PortalFallbackData`) tidak menukar `kpi`/`metrics` (tidak muncul `Hibah%` maupun `width: Hibah%`).
   - `SiteLinkRequest` menolak skema berbahaya seperti `javascript:alert(1)`.
   - `DatabaseSeeder` menghasilkan tepat 6 unit akademik (5 fakultas + 1 `sekolah-pascasarjana-dan-interdisiplin`) tanpa duplikasi.
   - Dropdown `/prodi` tidak memunculkan opsi ganda Pascasarjana/Interdisiplin.
2. Jalankan `php artisan test` dan simpan seluruh output terbarunya ke `docs/hasil-test-tugas9.txt` (mengganti log lama 12 test).
3. Tampilkan di akhir:
   - Ringkasan 1 baris per file yang diubah.
   - Output `git status --short` dan `git diff --stat` (untuk memastikan tidak ada file CSS/warna/layout yang ikut berubah maupun file prompt baru yang dibuat).
   - Ringkasan hasil `php artisan test` (jumlah passed & assertions terbaru).
   - Pengingat perintah manual yang masih perlu saya jalankan ke Supabase produksi (bila ada).
