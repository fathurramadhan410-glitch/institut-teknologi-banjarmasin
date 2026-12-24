<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription ?? 'Portal Admin Institut Teknologi Banjarmasin' }}">
    <title>{{ isset($title) ? $title . ' — Admin ITB Banjarmasin' : 'Admin — Institut Teknologi Banjarmasin' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-light-on-background font-body antialiased overflow-x-clip">
@php
    $userRole = (string) auth()->user()?->role;
    $isAdmin = $userRole === 'admin';
    $roleLabel = strtoupper($userRole);

    $navGroups = [
        [
            'label' => 'Menu Utama',
            'roles' => ['admin', 'editor'],
            'items' => [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>'],
            ],
        ],
        [
            'label' => 'Publikasi & Berita',
            'roles' => ['admin', 'editor'],
            'items' => [
                ['route' => 'admin.publications.index', 'pattern' => 'admin.publications.*', 'label' => 'Riset & Publikasi', 'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h6"/>'],
                ['route' => 'admin.researchers.index', 'pattern' => 'admin.researchers.*', 'label' => 'Dosen & Peneliti', 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
                ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Berita', 'icon' => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M10 8h8M10 12h8M10 16h5"/>'],
            ],
        ],
        [
            'label' => 'Konten Kampus',
            'roles' => ['admin'],
            'items' => [
                ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'label' => 'Fasilitas', 'icon' => '<path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 10h1M14 10h1M9 14h1M14 14h1M10 21v-4h4v4"/>'],
                ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'label' => 'Hero Slide', 'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>'],
                ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni', 'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/><path d="M8 9h8M8 13h5"/>'],
                ['route' => 'admin.faculties.index', 'pattern' => 'admin.faculties.*', 'label' => 'Fakultas', 'icon' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 12l9 5 9-5M3 17l9 5 9-5"/>'],
                ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'label' => 'Prodi', 'icon' => '<circle cx="12" cy="5" r="2"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/><path d="M12 7v4M6 17v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>'],
                ['route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'label' => 'Halaman', 'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>'],
                ['route' => 'admin.site-links.index', 'pattern' => 'admin.site-links.*', 'label' => 'Tautan Situs', 'icon' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>'],
            ],
        ],
        [
            'label' => 'Sistem',
            'roles' => ['admin'],
            'items' => [
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Pengguna', 'icon' => '<circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75M21 21v-2a4 4 0 0 0-3-3.87"/>'],
            ],
        ],
    ];

    $visibleGroups = collect($navGroups)->filter(fn ($group) => in_array($userRole, $group['roles'], true))->values();
    $activeItem = $visibleGroups->flatMap(fn ($group) => $group['items'])
        ->first(fn ($item) => request()->routeIs($item['pattern']));
    $activeTitle = $activeItem['label'] ?? ($title ?? 'Panel Admin');
@endphp
    <div class="min-h-screen flex bg-slate-50 overflow-x-clip" x-data="{ open: false }">
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden" @click="open = false" aria-hidden="true"></div>

        <aside id="admin-sidebar" x-cloak
            :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0F2942] text-white flex flex-col transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:z-30 lg:shrink-0 lg:translate-x-0"
            aria-label="Sidebar Admin">
            <div class="px-4 py-5 border-b border-white/10 flex items-center justify-between gap-2 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0" @click="open = false">
                    <svg class="w-9 h-9 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                        <path d="M18 3 30 7.5v9.2c0 7.4-5 13.7-12 16.3C11 30.4 6 24.1 6 16.7V7.5L18 3Z" fill="white" fill-opacity="0.14" stroke="white" stroke-opacity="0.75" stroke-width="1.6"/>
                        <path d="m12.5 18 3.7 3.7 7.3-7.4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="flex flex-col min-w-0">
                        <span class="font-display font-bold tracking-wider uppercase text-title-sm leading-tight truncate">ADMIN ITB</span>
                        <span class="font-body text-[11px] text-white/75 leading-tight truncate">Institut Teknologi Banjarmasin</span>
                    </div>
                </a>
                <button type="button" @click="open = false" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-white/80 hover:bg-white/10 hover:text-white shrink-0" aria-label="Tutup menu navigasi">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Navigasi admin">
                @foreach ($visibleGroups as $group)
                    <div>
                        <p class="px-3 mb-2 font-label text-[11px] uppercase tracking-wider text-white/50">{{ $group['label'] }}</p>
                        <div class="flex flex-col gap-1">
                            @foreach ($group['items'] as $item)
                                @php $active = request()->routeIs($item['pattern']); @endphp
                                <a href="{{ route($item['route']) }}" @click="open = false"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-label-md transition-colors {{ $active ? 'bg-white/15 text-white font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                                    @if ($active) aria-current="page" @endif>
                                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0 mb-3">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center shrink-0 font-display font-bold text-title-sm">
                        {{ strtoupper(substr((string) auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-label text-label-sm text-white truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-white/15 border border-white/20 font-label text-[10px] uppercase tracking-wider">{{ $roleLabel }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border border-white/25 text-white font-label text-label-md hover:bg-white/10 transition-colors">
                        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 bg-white border-b border-slate-200">
                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="open = true" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 text-[#0F2942] hover:bg-slate-50 shrink-0" aria-label="Buka menu navigasi" aria-controls="admin-sidebar" :aria-expanded="open">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </button>
                        <p class="lg:hidden font-display font-bold text-title-md text-[#0F2942] truncate">ADMIN ITB</p>
                        <h1 class="hidden lg:block font-headline text-title-lg text-[#0F2942] truncate">{{ $activeTitle }}</h1>
                    </div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg border border-slate-200 text-[#0F2942] font-label text-label-md hover:bg-slate-50 shrink-0">
                        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>
                        <span>Lihat Situs</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 min-w-0 bg-slate-50 p-4 sm:p-6 lg:p-8">
                <div class="max-w-7xl mx-auto min-w-0">
                    @if (session('status'))
                        <div class="mb-gutter-md rounded-lg border border-green-200 bg-green-50 px-4 py-3 font-body text-body-sm text-green-800 flex items-start gap-2" role="status">
                            <span class="material-symbols-outlined text-title-md mt-0.5" aria-hidden="true">check_circle</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-gutter-md rounded-lg border border-red-200 bg-red-50 px-4 py-3 font-body text-body-sm text-light-error flex items-start gap-2" role="alert">
                            <span class="material-symbols-outlined text-title-md mt-0.5" aria-hidden="true">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if ($errors->any() && !($hideGlobalErrors ?? false))
                        <div class="mb-gutter-md rounded-lg border border-red-200 bg-red-50 px-4 py-3 font-body text-body-sm text-light-error" role="alert">
                            <p class="font-label text-label-md mb-1">Periksa kembali input berikut:</p>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-2 font-body text-body-sm text-light-on-surface-variant">
                    <span>&copy; {{ date('Y') }} Institut Teknologi Banjarmasin</span>
                    <span>Panel Admin Portal</span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
