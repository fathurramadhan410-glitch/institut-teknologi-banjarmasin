---
name: "ITB Banjarmasin Design System"
description: "Sistem desain akademik modern, kredibel, dan teknologis untuk Portal Institut Teknologi Banjarmasin."
---

## Overview

Sistem desain ini dirancang untuk **Portal Institut Teknologi Banjarmasin (ITB Banjarmasin)** dengan pendekatan **Corporate / Modern & Minimalist Academic**. Antarmuka mengedepankan keterbacaan tinggi, hierarki informasi yang tegas, serta nuansa teknologis yang bersih bagi calon mahasiswa, sivitas akademika, dosen peneliti, dan mitra industri.

## Colors

Palet warna berakar pada identitas **Navy Akademik (`#0F2942`)** untuk wibawa institusi dan header utama, dipadukan dengan **Navy Gelap (`#0B1C2E`)** pada footer, serta satu aksen **Biru Baja (`#0B5C8A`)** yang digunakan secara hemat untuk tombol utama, tautan penting, dan penanda fokus (memenuhi rasio kontras WCAG AA ≥ 4.5:1 dengan teks putih). Latar belakang **Putih Bersih (`#FFFFFF`)** dan **Abu-abu Sangat Halus (`#F4F6F8`)** menjaga ruang bernapas visual yang tenang, sementara **Teks Gelap (`#0F172A`)** memastikan keterbacaan optimal.

```yaml
colors:
  navy-utama: "#0F2942"
  navy-gelap: "#0B1C2E"
  biru-aksen: "#0B5C8A"
  putih-bersih: "#FFFFFF"
  abu-muda: "#F4F6F8"
  teks-gelap: "#0F172A"
  success: "#15803D"
  warning: "#B45309"
  light:
    primary: "#0F2942"
    on-primary: "#FFFFFF"
    primary-container: "#E9F1FF"
    on-primary-container: "#0F2942"
    secondary: "#0B5C8A"
    on-secondary: "#FFFFFF"
    secondary-container: "#E7F2FF"
    on-secondary-container: "#003351"
    tertiary: "#49607C"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F6F8"
    surface-container: "#EDF1F5"
    surface-container-high: "#E2E8F0"
    on-surface: "#0F172A"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
  dark:
    primary: "#B0C9E8"
    on-primary: "#0F2942"
    primary-container: "#19324B"
    on-primary-container: "#E9F1FF"
    secondary: "#93CCFF"
    on-secondary: "#003351"
    secondary-container: "#004B73"
    on-secondary-container: "#E7F2FF"
    tertiary: "#95ADCC"
    on-tertiary: "#19324B"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0B1622"
    on-background: "#F1F5F9"
    surface: "#0F1E2E"
    surface-container-lowest: "#09121C"
    surface-container-low: "#152638"
    surface-container: "#1B3046"
    surface-container-high: "#233C56"
    on-surface: "#F1F5F9"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
```

## Typography

Tipografi menggunakan **Plus Jakarta Sans** untuk judul dan elemen penekanan dengan karakter geometris modern, **Instrument Sans** untuk teks isi agar nyaman dibaca pada paragraf akademik maupun tabel data, serta **Spline Sans Mono** untuk kode numerik seperti NIDN, tahun publikasi, dan kode program studi.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.2px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** 12 kolom dengan lebar maksimal `1280px` pada layar desktop `1366px` dan **Fluid Grid** 4 kolom pada layar mobile `360px`–`390px`. Skala jarak berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antar bagian tetap konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`) daripada bayangan berat. Permukaan dasar putih (`#FFFFFF`) diselingi oleh bagian bernuansa abu-abu sangat muda (`#F8FAFC`) untuk memisahkan topik tanpa garis pembatas yang berlebihan. Kartu interaktif memakai garis tepi tipis `1px` dan bayangan halus hanya saat hover.

## Shapes

Bahasa bentuk bersifat terstruktur dan modern: sudut membulat `8px` (`DEFAULT`) untuk tombol dan input, `12px` (`md`) untuk kartu konten fakultas, riset, dan berita, serta `9999px` (`full`) untuk lencana kategori (`Riset`, `Publikasi`, akreditasi) dan avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, presisi, dan fungsional. Transisi status tombol dan tautan berlangsung singkat agar responsif, sementara perpindahan panel slider atau laci navigasi mobile melambat halus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara**: Akademik, kredibel, ringkas, dan informatif dalam Bahasa Indonesia baku yang modern (menghindari jargon pemasaran yang berlebihan).
- **Kapitalisasi**: *Title Case* untuk nama institusi, fakultas, dan tombol aksi utama; *Sentence case* untuk ringkasan, deskripsi program, dan berita.
- **Label aksi**: Menggunakan kata kerja yang jelas tujuannya, seperti *"Jelajahi Program Studi"*, *"Cari Riset Dosen"*, dan *"Lihat Riset & Publikasi"*.
- **Format angka & tanggal**: Format tanggal Indonesia (`12 Desember 2026`), angka statistik menggunakan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
