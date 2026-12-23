<x-admin.layouts.app title="Dashboard">
    <div class="flex flex-col gap-gutter-lg">
        <div class="rounded-2xl bg-[#0F2942] text-white p-gutter-md lg:p-gutter-lg flex flex-col md:flex-row md:items-end md:justify-between gap-gutter-md">
            <div class="min-w-0">
                <p class="font-label text-label-md uppercase tracking-[0.08em] text-white/70">Ringkasan Portal</p>
                <h1 class="mt-1 font-headline text-headline-md break-words">Dashboard Admin</h1>
                <p class="mt-2 font-body text-body-md text-white/80">
                    Selamat datang, {{ auth()->user()->name }}. Ringkasan data konten portal Institut Teknologi Banjarmasin.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 self-start md:self-end px-3 py-1.5 rounded-full bg-white/15 border border-white/20 font-label text-label-sm uppercase shrink-0">
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">verified_user</span>
                {{ auth()->user()->role }}
            </span>
        </div>

        <section class="flex flex-col gap-gutter-sm" aria-labelledby="statistik-heading">
            <h2 id="statistik-heading" class="font-headline text-title-lg text-[#0F2942]">Statistik Konten</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-sm md:gap-gutter-md">
                @php
                    $cards = [
                        ['label' => 'Berita', 'value' => $stats['berita'], 'icon' => 'newspaper', 'route' => 'admin.posts.index'],
                        ['label' => 'Pengumuman', 'value' => $stats['pengumuman'], 'icon' => 'campaign', 'route' => 'admin.posts.index'],
                        ['label' => 'Dosen & Peneliti', 'value' => $stats['dosen'], 'icon' => 'groups', 'route' => 'admin.researchers.index'],
                        ['label' => 'Riset & Publikasi', 'value' => $stats['publikasi'], 'icon' => 'article', 'route' => 'admin.publications.index'],
                    ];
                    if ($isAdmin) {
                        $cards[] = ['label' => 'Fakultas', 'value' => $stats['fakultas'], 'icon' => 'school', 'route' => 'admin.faculties.index'];
                        $cards[] = ['label' => 'Program Studi', 'value' => $stats['prodi'], 'icon' => 'account_tree', 'route' => 'admin.study-programs.index'];
                    }
                @endphp
                @foreach ($cards as $card)
                    <a href="{{ route($card['route']) }}" class="min-w-0 bg-white rounded-xl border border-light-outline-variant p-gutter-md hover:border-[#0F2942]/40 transition-colors flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-label text-label-md text-light-on-surface-variant break-words">{{ $card['label'] }}</span>
                            <span class="material-symbols-outlined text-title-md text-[#0F2942] shrink-0" aria-hidden="true">{{ $card['icon'] }}</span>
                        </div>
                        <p class="font-display font-bold text-headline-md text-[#0F2942] tabular-nums">{{ $card['value'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="flex flex-col gap-gutter-sm" aria-labelledby="akses-heading">
            <h2 id="akses-heading" class="font-headline text-title-lg text-[#0F2942]">Akses Cepat</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-sm md:gap-gutter-md">
                @foreach ($shortcuts as $shortcut)
                    <a href="{{ route($shortcut['route']) }}" class="min-w-0 bg-white rounded-xl border border-light-outline-variant px-gutter-md py-gutter-md flex items-center gap-3 hover:bg-light-surface-container-low transition-colors">
                        <span class="w-10 h-10 rounded-lg bg-[#0F2942]/10 text-[#0F2942] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $shortcut['icon'] }}</span>
                        </span>
                        <span class="font-label text-label-md text-light-on-surface break-words">{{ $shortcut['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-admin.layouts.app>
