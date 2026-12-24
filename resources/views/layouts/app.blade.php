<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription ?? 'Portal Resmi Institut Teknologi Banjarmasin — Informasi akademik, fakultas, program studi, pascasarjana, riset, publikasi dosen, fasilitas, serta berita kampus.' }}">
    <title>{{ isset($title) ? $title . ' — Institut Teknologi Banjarmasin' : 'Institut Teknologi Banjarmasin (ITB Banjarmasin)' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased overflow-x-clip">
    <div class="min-h-screen flex flex-col">
        <header x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false" class="sticky top-0 z-40 bg-navy-utama border-b border-white/15">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-16 flex items-center justify-between gap-gutter-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0 min-w-0">
                    <svg class="w-9 h-9 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M20 3L35 9V20C35 28.5 28.6 34.8 20 37.5C11.4 34.8 5 28.5 5 20V9L20 3Z" fill="#0F2942" stroke="#EAB308" stroke-width="2"/>
                        <path d="M20 6.5L31.5 11.2V19.8C31.5 26.5 26.5 31.5 20 33.8C13.5 31.5 8.5 26.5 8.5 19.8V11.2L20 6.5Z" fill="#FFFFFF" fill-opacity="0.1"/>
                        <path d="M13 13.5H27V16.5H21.7V27.5H18.3V16.5H13V13.5Z" fill="#FFFFFF"/>
                        <path d="M14.5 29.5H25.5" stroke="#EAB308" stroke-width="1.75" stroke-linecap="round"/>
                    </svg>
                    <div class="flex flex-col min-w-0">
                        <span class="font-display font-bold tracking-wider uppercase text-title-sm sm:text-title-md text-putih-bersih leading-tight truncate">ITB BANJARMASIN</span>
                        <span class="font-body text-body-sm text-light-surface-container-high leading-tight hidden sm:inline truncate">Institut Teknologi Banjarmasin</span>
                        <span class="font-body text-body-sm text-light-surface-container-high leading-tight sm:hidden truncate">Portal Akademik</span>
                    </div>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-gutter-md">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
                            ['label' => 'Profil', 'href' => route('profil'), 'active' => request()->routeIs('profil')],
                            ['label' => 'Fakultas', 'href' => route('fakultas.index'), 'active' => request()->routeIs('fakultas.*')],
                            ['label' => 'Prodi', 'href' => route('prodi.index'), 'active' => request()->routeIs('prodi.*') || request()->routeIs('program-studi.*')],
                            ['label' => 'Pascasarjana', 'href' => route('pascasarjana.index'), 'active' => request()->routeIs('pascasarjana.*')],
                            ['label' => 'Riset dan Publikasi', 'href' => route('riset.index'), 'active' => request()->routeIs('riset.*') || request()->routeIs('dosen.*')],
                            ['label' => 'Fasilitas', 'href' => route('fasilitas.index'), 'active' => request()->routeIs('fasilitas.*')],
                            ['label' => 'Berita dan Pengumuman', 'href' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
                        ];
                    @endphp
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif class="font-label text-label-lg py-1 whitespace-nowrap transition-colors duration-150 {{ $item['active'] ? 'text-putih-bersih border-b-2 border-putih-bersih' : 'text-light-surface-container-high hover:text-putih-bersih border-b-2 border-transparent' }}">{{ $item['label'] }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-gutter-sm shrink-0">
                    <a href="{{ route('login') }}" class="hidden xl:inline-flex items-center justify-center px-5 py-1.5 rounded-full border border-white/60 text-white hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-putih-bersih transition-colors duration-150 font-label text-label-lg whitespace-nowrap">Login</a>
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" aria-controls="mobile-nav-drawer" aria-label="Buka atau tutup menu navigasi" class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-white/30 bg-white/5 text-putih-bersih hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-putih-bersih transition-colors duration-150">
                        <span x-show="!mobileMenuOpen" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                        <span x-show="mobileMenuOpen" x-cloak class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                    </button>
                </div>
            </div>

            <nav id="mobile-nav-drawer" x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" aria-label="Menu Navigasi Mobile" class="xl:hidden bg-navy-gelap border-t border-white/15 px-gutter-md py-gutter-md shadow-lg">
                <div class="flex flex-col gap-1">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" @click="mobileMenuOpen = false" @if ($item['active']) aria-current="page" @endif class="px-3 py-2.5 rounded-lg font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-white/15 text-putih-bersih' : 'text-light-surface-container-high hover:bg-white/10 hover:text-putih-bersih' }}">{{ $item['label'] }}</a>
                    @endforeach
                    <div class="pt-gutter-sm mt-gutter-xs border-t border-white/15">
                        <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-full border border-white/60 text-white hover:bg-white/10 font-label text-label-lg transition-colors">Login</a>
                    </div>
                </div>
            </nav>
        </header>

        <main class="flex-1 flex flex-col min-w-0">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>

        <footer class="bg-navy-gelap text-putih-bersih">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
                <div class="md:col-span-5 flex flex-col gap-gutter-md">
                    <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm w-fit">
                        <svg class="w-10 h-10 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                            <path d="M20 3L35 9V20C35 28.5 28.6 34.8 20 37.5C11.4 34.8 5 28.5 5 20V9L20 3Z" fill="#0F2942" stroke="#EAB308" stroke-width="2"/>
                            <path d="M20 6.5L31.5 11.2V19.8C31.5 26.5 26.5 31.5 20 33.8C13.5 31.5 8.5 26.5 8.5 19.8V11.2L20 6.5Z" fill="#FFFFFF" fill-opacity="0.1"/>
                            <path d="M13 13.5H27V16.5H21.7V27.5H18.3V16.5H13V13.5Z" fill="#FFFFFF"/>
                            <path d="M14.5 29.5H25.5" stroke="#EAB308" stroke-width="1.75" stroke-linecap="round"/>
                        </svg>
                        <div class="flex flex-col">
                            <span class="font-display font-bold tracking-wider uppercase text-title-md text-putih-bersih leading-tight">ITB BANJARMASIN</span>
                            <span class="font-body text-body-sm text-light-surface-container-high leading-tight">Institut Teknologi Banjarmasin</span>
                        </div>
                    </a>
                    <p class="font-body text-body-md text-light-surface-container-high max-w-sm text-pretty">Jl. Brigjen H. Hasan Basri No. 45, Kayu Tangi, Banjarmasin, Kalimantan Selatan 70123</p>
                    <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-surface-container-high">
                        <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-light-secondary-container" aria-hidden="true">call</span><span>Telepon: (0511) 3304-812</span></span>
                        <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-light-secondary-container" aria-hidden="true">mail</span><span>Email: info@itb-banjarmasin.ac.id</span></span>
                    </div>
                </div>
                <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                    <h2 class="font-title text-title-md text-putih-bersih">Navigasi Portal</h2>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-surface-container-high">
                        <li><a href="{{ route('profil') }}" class="hover:text-putih-bersih transition-colors">Profil Institusi</a></li>
                        <li><a href="{{ route('fakultas.index') }}" class="hover:text-putih-bersih transition-colors">Fakultas &amp; Prodi</a></li>
                        <li><a href="{{ route('pascasarjana.index') }}" class="hover:text-putih-bersih transition-colors">Pascasarjana</a></li>
                        <li><a href="{{ route('riset.index') }}" class="hover:text-putih-bersih transition-colors">Riset &amp; Publikasi</a></li>
                        <li><a href="{{ route('dosen.index') }}" class="hover:text-putih-bersih transition-colors">Direktori Dosen</a></li>
                        <li><a href="{{ route('fasilitas.index') }}" class="hover:text-putih-bersih transition-colors">Fasilitas Kampus</a></li>
                        <li><a href="{{ route('berita.index') }}" class="hover:text-putih-bersih transition-colors">Berita &amp; Pengumuman</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                    <h2 class="font-title text-title-md text-putih-bersih">Sistem Informasi &amp; Layanan</h2>
                    @php($siteLinks = app(\App\Support\PortalRepository::class)->siteLinks())
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-surface-container-high">
                        @forelse ($siteLinks as $link)
                            <li><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="hover:text-putih-bersih transition-colors break-words">{{ $link->label }}</a></li>
                        @empty
                            <li><a href="{{ route('riset.index') }}" class="hover:text-putih-bersih transition-colors">Repository Riset &amp; Jurnal</a></li>
                            <li><a href="{{ route('dosen.index') }}" class="hover:text-putih-bersih transition-colors">Direktori Peneliti &amp; NIDN</a></li>
                            <li><a href="{{ route('prodi.index') }}" class="hover:text-putih-bersih transition-colors">Katalog Program Studi (D4&ndash;S3)</a></li>
                            <li><a href="{{ route('pascasarjana.index') }}" class="hover:text-putih-bersih transition-colors">Sekolah Pascasarjana &amp; Interdisipliner</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-putih-bersih transition-colors">Login Portal</a></li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/15">
                <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm font-body text-body-sm text-light-surface-container-high">
                    <span>&copy; {{ date('Y') }} Institut Teknologi Banjarmasin. Hak Cipta Dilindungi.</span>
                    <span>Banjarmasin, Kalimantan Selatan</span>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
