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
## Revisi 4 (v4) — Penyempurnaan Identitas, Hero Terang, Navigasi, & UX

Lakukan Revisi 4 pada seluruh layar portal **Institut Teknologi Banjarmasin (ITB Banjarmasin)** — baik versi Desktop (1366 px) maupun Mobile (360 px) — dengan gaya visual editorial akademik yang tenang, profesional, adaptif, dan tidak terasa seperti template AI generik.

Terapkan seluruh perubahan wajib berikut:

1. **Header & Footer Berwarna (Seimbang):**
   - Ubah latar **Header / Navbar** menjadi warna solid **Navy Akademik (`#0F2942`)** dengan tinggi ramping, bersih, dan teks navigasi putih satu baris (**Beranda**, **Profil**, **Fakultas**, **Prodi**, **Pascasarjana**, **Riset dan Publikasi**, **Fasilitas**, **Berita dan Pengumuman**).
   - Selaraskan **Footer** dengan warna senada **Navy Gelap (`#0B1C2E`)** dan teks putih/abu-abu terang yang rapi.

2. **Logo Resmi "ITB BANJARMASIN":**
   - Kiri header menampilkan logo emblem/perisai berwarna emas-putih berdampingan dengan teks tebal **"ITB BANJARMASIN"** di atas dan subteks kecil **"Institut Teknologi Banjarmasin"** di bawahnya.

3. **Tombol Akses Kanan Atas:**
   - Ubah tombol di sudut kanan atas menjadi satu tombol **outline/pill transparan** (`rounded-full border border-white/60 text-white`) bertuliskan **"Login"** saja.
   - Jangan gunakan kata "Login Admin" dan jangan tambahkan ikon/logo apa pun di dalam tombol tersebut.

4. **Beranda, Hero Section Terang, & Palet Warna:**
   - Gunakan foto **gedung kampus modern berlantai banyak dengan fasad kaca, plaza pejalan kaki, kolam refleksi air, pepohonan hijau, dan mahasiswa beraktivitas** di suasana pagi/siang yang cerah, dengan posisi bangunan utama terlihat jelas di area **tengah hingga kanan**.
   - Beri lapisan **gradasi putih lembut dari kiri ke kanan** (`bg-gradient-to-r from-white via-white/85 to-transparent`) agar teks di sisi kiri tajam dan mudah dibaca, sementara foto gedung, kolam, dan pepohonan di tengah–kanan tetap tampil natural, cerah, dan transparan (jangan dilapisi filter gelap).
   - Konten sisi kiri Hero:
     - Label kecil huruf kapital dengan ikon garis tipis: **"ITB BANJARMASIN — INSTITUT TEKNOLOGI BANJARMASIN"** (`#0F2942`).
     - Judul utama besar dan tegas (`#0F2942`): **"Mencetak Inovator Teknologi Berdaya Saing Global dari Kalimantan"**.
     - Subjudul singkat (`#334155`): *"Institut Teknologi Banjarmasin mengintegrasikan pendidikan tinggi rekayasa, sains data, dan riset terapan lahan basah untuk menjawab tantangan industri masa depan."*
     - Dua tombol sejajar: **"Jelajahi Program Studi →"** (latar biru baja `#0B5C8A`, teks putih, `rounded-lg`) dan **"Cari Riset Dosen"** dengan ikon kaca pembesar (latar putih, border tipis `border-slate-300`, teks `#0F2942`, `rounded-lg`).
   - **4 Kartu Statistik Sisi Kanan (Grid 2×2, Kaca Buram Lembut):**
     - Posisikan di sisi kanan di atas foto gedung dengan gaya *frosted glass* bernuansa biru es lembut (`bg-[#E7F2FF]/70` atau `bg-white/65`, `backdrop-blur-md`, `border border-white/80`, `rounded-xl`, `shadow-sm`) agar tidak polos putih.
     - Masing-masing kartu berisi ikon garis tipis navy di atas, angka besar bold (`#0F2942`), dan label kecil (`#334155`):
       1. **5** — Fakultas Unggulan
       2. **18** — Program Studi D4–S3
       3. **420+** — Publikasi Terindeks
       4. **94%** — Serapan Lulusan
   - **Indikator Slider:** Di tengah bawah hero, gunakan 1 pil memanjang Navy (`#0F2942`) untuk slide aktif dan 1 titik bulat kecil transparan (`bg-[#0F2942]/35`) untuk slide kedua.
   - Palet warna halaman isi: dominan putih bersih (`#FFFFFF`) dan abu-abu sangat halus (`#F4F6F8`), warna utama navy (`#0F2942`), dan aksen biru baja (`#0B5C8A`) secara hemat. Hindari gradient mencolok dan efek glow berlebihan. Pastikan responsif penuh di lebar 1366 px dan 360 px.

5. **Halaman Profil (Pimpinan Lengkap tanpa Kartu Kosong):**
   - Lengkapi formasi pimpinan universitas menjadi **4 kartu penuh** agar tidak ada ruang/kartu kosong:
     1. Rektor
     2. Wakil Rektor I (Bidang Akademik & Kemahasiswaan)
     3. Wakil Rektor II (Bidang Keuangan & Sumber Daya)
     4. Wakil Rektor III (Bidang Riset, Inovasi & Kerja Sama)
   - Cantumkan juga pada data pimpinan bahwa **Direktur Sekolah Pascasarjana** merangkap jabatan sebagai pimpinan/Direktur **Sekolah Interdisipliner**.

6. **Fakultas & Sekolah Pascasarjana:**
   - Ganti foto profil kartu **Fakultas** dari foto dekan menjadi **foto fasilitas/laboratorium/aktivitas yang sesuai dengan tema masing-masing fakultas**.
   - Untuk **Sekolah Pascasarjana**, jangan gunakan kartu blok warna biru polos. Gunakan gambar gedung/visual atau logo khusus yang lebih menarik dan berwibawa.
   - Pada halaman **Pascasarjana**, di bagian sambutan Direktur Sekolah Pascasarjana, sebutkan secara jelas bahwa beliau juga merangkap jabatan sebagai pimpinan/Direktur **Sekolah Interdisipliner**.

7. **Halaman Program Studi:**
   - Ubah filter jenjang (`D4`, `S1`, `S2`, `S3`) dari tombol-tombol klik menjadi **dropdown `<select>`** yang sejajar rapi dengan filter dropdown Fakultas yang sudah ada.
   - **Hapus** tulisan/label **"12 program studi"**.

8. **Halaman Riset & Publikasi Dosen (Halaman Detail):**
   - Tambahkan tampilan **Halaman Detail Riset / Publikasi singkat** yang muncul saat sebuah karya dosen diklik.
   - Halaman detail memuat: judul riset/publikasi, nama dosen, NIDN, tahun, foto dosen (opsional), abstrak penelitian, serta elemen visualisasi/grafik/ilustrasi UI yang rapi sebagai pemanis visual bagi pengguna.

9. **Pertahankan Bagian yang Sudah Baik:**
   - Pertahankan struktur dan tata letak **Fasilitas**, **Berita**, dan **Pengumuman** yang sudah bagus, cukup selaraskan warna dan responsivitasnya dengan Revisi 4 ini.