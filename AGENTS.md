# AGENTS.md — Panduan Kerja Agen untuk Institut Teknologi Banjarmasin

## 1. Gambaran Proyek
Portal web resmi **Institut Teknologi Banjarmasin** (Project No. 3 — UAS WEB 3B SIKC).
Modul khusus: **Publikasi dan riset dosen dengan pencarian** (tabel `researchers` dan `publications`).

## 2. Tech Stack & Arsitektur
- **Framework**: Laravel 13 (PHP 8.3+)
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js (via Vite)
- **Database**: MySQL (lokal via Laragon) → migrasi ke PostgreSQL (Supabase) untuk produksi
- **Storage & Hosting**: Supabase Storage (unggahan gambar) dan Vercel (online)

## 3. Aturan Koding & Keamanan Wajib
- **Portabilitas Database**: Gunakan Eloquent ORM, `with()` (eager loading), dan `whereLike()`. Hindari raw SQL spesifik MySQL agar migrasi ke PostgreSQL berjalan mulus.
- **RBAC (Dua Role)**:
  - `admin`: akses penuh ke seluruh modul termasuk `/admin/users`.
  - `editor`: hanya boleh mengelola Berita & Pengumuman (`posts`), Dosen/Peneliti (`researchers`), dan Riset & Publikasi (`publications`). Akses ke `/admin/users` wajib menghasilkan HTTP **403**.
- **Keamanan**:
  - Jangan pernah melakukan commit file `.env`, API key, atau kredensial ke GitHub.
  - Gunakan Form Request untuk validasi di sisi server.
  - Gunakan proteksi `@csrf`, method spoofing `@method`, dan escaping Blade `{{ }}`.
  - Batasi percobaan login dengan `throttle:5,1`.
- **Struktur Menu Publik**:
  Beranda (`/`) | Profil (`/profil`) | Fakultas (`/fakultas`) | Prodi (`/prodi`) | Pascasarjana (`/pascasarjana`) | Riset dan Publikasi (`/riset`, `/dosen`) | Fasilitas (`/fasilitas`) | Berita dan Pengumuman (`/berita`).

## 4. Konvensi UI/UX & Responsivitas
- Wajib rapi dan bebas *horizontal overflow* pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Gunakan tipografi yang bersih, kontras warna tinggi, dan konsistensi komponen (tombol, kartu, tabel, badge).
- Navigasi mobile menggunakan drawer/menu hamburger berbasis Alpine.js.

## 5. Kriteria Pengujian
- Minimal 5 Feature Test lulus (`php artisan test`), mencakup akses halaman publik, pencarian riset, CRUD, dan penolakan role Editor (403) pada manajemen pengguna.