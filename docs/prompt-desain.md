# Prompt Desain UI/UX — Portal Institut Teknologi Banjarmasin (Google Stitch)

## Prompt Utama (Versi 1)
Buatkan desain UI/UX web portal perguruan tinggi modern, profesional, dan bersih untuk **"Institut Teknologi Banjarmasin" (ITB Banjarmasin)** dalam bahasa Indonesia.

### Gaya Visual & Tema
- **Palet Warna**: Biru navy tua (`#0F2942`) sebagai warna utama, Biru elektrik/teal (`#0284C7`) sebagai aksen interaktif, latar belakang putih bersih (`#FFFFFF`) dan abu-abu sangat muda (`#F8FAFC`), teks gelap (`#0F172A`).
- **Tipografi**: Sans-serif modern (Inter atau Plus Jakarta Sans), hierarki judul yang tegas, mudah dibaca.
- **Nuansa**: Akademik, teknologis, kredibel, dan minimalis.
- **Responsif**: Pastikan layout rapi untuk desktop (`1366px`) dan mobile (`360px`).

### Navigasi Utama (Navbar)
Beranda | Profil | Fakultas | Prodi | Pascasarjana | Riset dan Publikasi | Fasilitas | Berita dan Pengumuman | [Tombol Login Admin]

### Daftar Halaman yang Harus Dirancang
1. **Beranda (`/`)**:
   - Hero section full-width dengan slider foto kampus modern, judul besar, subjudul, dan tombol CTA ("Jelajahi Program Studi" & "Cari Riset Dosen").
   - Bagian Sambutan Rektor (foto + teks singkat).
   - Grid ringkasan 5 Fakultas & sorotan Program Pascasarjana.
   - Bagian **Sorotan Riset & Publikasi Terbaru** (kartu dengan badge kategori `Riset`/`Publikasi`, tahun, dan nama dosen).
   - Bagian Berita Terbaru & Pengumuman Penting (layout 2 kolom).
   - Grid Fasilitas Unggulan & Testimoni.
   - Footer gelap (`#0F2942`) berisi logo, alamat Banjarmasin, kontak, dan tautan sistem informasi.

2. **Profil (`/profil`)**:
   - Header halaman, sejarah singkat, kartu Visi & Misi, serta daftar struktur pimpinan.

3. **Daftar Fakultas (`/fakultas`) & Detail Fakultas (`/fakultas/{slug}`)**:
   - Halaman daftar menampilkan 5 kartu fakultas (nama, dekan, ringkasan, jumlah prodi).
   - Halaman detail menampilkan profil fakultas dan daftar seluruh Program Studi di bawah naungannya.

4. **Daftar Prodi (`/prodi`) & Detail Prodi (`/prodi/{slug}`)**:
   - Halaman daftar dengan filter Fakultas dan Jenjang (D4/S1).
   - Halaman detail menampilkan nama prodi, fakultas induk, jenjang, badge akreditasi, deskripsi, dan prospek karier.

5. **Pascasarjana (`/pascasarjana`)**:
   - Halaman program Magister (S2) dan Doktor (S3) dengan fokus keilmuan dan info penerimaan.

6. **Riset dan Publikasi (`/riset` & `/dosen`) — Modul Khusus**:
   - **Tab Riset & Publikasi**: bar pencarian kata kunci (judul/dosen), filter kategori (`Semua`, `Riset`, `Publikasi`), filter tahun, serta daftar kartu/tabel publikasi dengan tombol detail & tautan eksternal.
   - **Tab Direktori Dosen/Peneliti**: grid kartu dosen (foto profil, NIDN, nama, jabatan, bidang keahlian) lengkap dengan tombol **"Lihat Riset & Publikasi"**.

7. **Fasilitas (`/fasilitas`)**:
   - Galeri kartu fasilitas kampus (laboratorium, perpustakaan, bengkel rekayasa, ruang seminar).

8. **Berita dan Pengumuman (`/berita`)**:
   - Filter tab (`Semua`, `Berita`, `Pengumuman`), kotak pencarian, dan grid kartu berita dengan tanggal terbit.

---

## Catatan Revisi (Isi setelah mencoba di Stitch)
- **Revisi 1**: Memperbarui daftar 5 fakultas menjadi (1) Fakultas Teknik, (2) Fakultas Teknologi Informasi, (3) Fakultas Ekonomi dan Bisnis, (4) Fakultas Pertambangan dan Perminyakan, serta (5) Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA). Menambahkan kelengkapan informasi sejarah fakultas, data ringkas fakultas, dan profil Dekan pada masing-masing fakultas.
- **Revisi 2**: Menyederhanakan kartu 5 Fakultas & Pascasarjana di Beranda (menghapus daftar nama prodi, angka statistik prodi/dosen/mahasiswa, serta nama dekan — seluruh detail lengkap hanya tampil di halaman detail fakultas saat diklik). Memperbarui halaman navigasi **Prodi** agar menampilkan seluruh prodi S1–S3 dari semua fakultas beserta filter, akreditasi, prospek kerja, dan kurikulum, serta menambahkan fitur pencarian interaktif pada halaman **Riset dan Publikasi** dosen.
- **Revisi 3**: Menegaskan profil & sambutan **Dekan Fakultas** pada halaman detail 5 fakultas. Menambahkan blok 4 kartu statistik (Total Prodi, S1, S2, S3), opsi filter Sekolah Interdisiplin, serta paginasi 6 kartu per halaman pada halaman **Prodi**. Melengkapi halaman **Pascasarjana** dengan sambutan & profil **Direktur Pascasarjana**, ringkasan **29 Prodi (17 S2 & 12 S3)** (25 prodi lanjutan 5 fakultas + 4 prodi Sekolah Interdisiplin), dan menyederhanakan panel filter menjadi 3 kontrol sejajar (dropdown 5 fakultas, tombol S2/S3 tanpa tombol *Semua*, dan tombol **Sekolah Interdisiplin**) yang responsif di 1366px dan 360px.