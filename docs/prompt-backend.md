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
| admin | Administrator ITB Banjarmasin | `admin@itb-banjarmasin.ac.id` | `Admin123!` |
| editor | Editor Portal ITB Banjarmasin | `editor@itb-banjarmasin.ac.id` | `Editor123!` |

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
   - `role:admin,editor`: modul konten (`publications`, `researchers`, `posts`, `facilities`, `hero_slides`, `testimonials`).
   - `role:admin` saja: modul sistem/master struktur (`users`, `site_links`, `pages`, `faculties`, `study_programs`) -> editor mendapat HTTP 403.
6. **Pengujian**: tambah feature test untuk CRUD entitas baru (`posts`, `researchers`, dll.), penanganan slug unik saat judul sama, dan verifikasi HTTP 403 saat editor mengakses modul admin-only baru. `phpunit.xml` tetap SQLite in-memory (`:memory:`).
