<x-layouts.app :title="$faculty['nama']">
    {{-- Header & Switcher 5 Fakultas (sesuai DetailFakultasDesktop/Mobile.html) --}}
    <x-page-header
        :title="$faculty['nama']"
        :subtitle="$faculty['tagline']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Fakultas', 'href' => route('fakultas.index')],
            ['label' => $faculty['short']],
        ]"
    >
        <div class="flex flex-wrap gap-gutter-xs sm:gap-gutter-sm" role="tablist" aria-label="Pilih Fakultas">
            @foreach ($allFaculties as $item)
                @if (($item['slug'] ?? '') === 'sekolah-pascasarjana-dan-interdisiplin' || preg_match('/pascasarjana|interdisiplin/i', (string) ($item['nama'] ?? '')))
                    @continue
                @endif
                <a
                    href="{{ route('fakultas.show', $item['slug']) }}"
                    @if ($item['slug'] === $faculty['slug']) aria-current="page" @endif
                    class="px-3.5 py-2 rounded-lg font-label text-label-sm sm:text-label-md transition-colors {{ $item['slug'] === $faculty['slug'] ? 'bg-light-secondary text-light-on-secondary' : 'bg-putih-bersih/10 text-putih-bersih hover:bg-putih-bersih/20' }}"
                >
                    {{ $item['short'] }}
                </a>
            @endforeach
        </div>
    </x-page-header>

    {{-- Data Ringkas, Sejarah Singkat & Profil Dekan --}}
    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
                    <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Tahun Berdiri</span>
                        <p class="font-display text-headline-sm lg:text-headline-md text-light-primary tabular-nums mt-1">{{ $faculty['tahun_berdiri'] ?? '—' }}</p>
                    </div>
                    <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Program Studi</span>
                        <p class="font-display text-headline-sm lg:text-headline-md text-light-primary tabular-nums mt-1">{{ $programs->count() }}</p>
                    </div>
                    <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Jumlah Dosen</span>
                        <p class="font-display text-headline-sm lg:text-headline-md text-light-primary tabular-nums mt-1">{{ $faculty['jumlah_dosen'] ?? '—' }}</p>
                    </div>
                    <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Mahasiswa Aktif</span>
                        <p class="font-display text-headline-sm lg:text-headline-md text-light-primary tabular-nums mt-1">{{ $faculty['mahasiswa_aktif'] ?? '—' }}</p>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary">Sejarah Singkat Fakultas</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface">Perjalanan &amp; Fokus Pengembangan</h2>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        {{ $faculty['sejarah'] }}
                    </p>
                </div>
            </div>

            {{-- Sambutan Dekan --}}
            <aside class="lg:col-span-4 p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary">Sambutan Dekan Fakultas</span>
                    <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">format_quote</span>
                </div>
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface">
                    <img src="{{ \App\Support\PortalMedia::url($faculty['gambar'], 'images/dekan_ft.jpg') }}" alt="{{ $faculty['dekan'] }}" class="w-full h-72 object-cover object-top">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-lg text-light-on-surface">{{ $faculty['dekan'] }}</h3>
                    <p class="font-body text-body-md text-light-secondary font-medium">{{ $faculty['dekan_jabatan'] ?? 'Dekan ' . $faculty['short'] }}</p>
                </div>
                @if (!empty($faculty['dekan_sambutan']))
                    <blockquote class="font-body text-body-md text-light-on-surface text-pretty border-t border-light-outline-variant pt-gutter-sm">
                        &ldquo;{{ $faculty['dekan_sambutan'] }}&rdquo;
                    </blockquote>
                @endif
            </aside>
        </div>
    </section>

    {{-- Daftar Program Studi di Bawah Naungan Fakultas --}}
    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Program Studi</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface">
                        Daftar Program Studi di {{ $faculty['short'] }}
                    </h2>
                </div>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $programs->count() }} Program Studi Tersedia</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($programs as $prodi)
                    <x-card variant="interactive" :href="route('prodi.show', $prodi['slug'])">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-badge :variant="in_array($prodi['jenjang'], ['S2', 'S3'], true) ? 'riset' : 'publikasi'">
                                    {{ $prodi['jenjang'] }}@if (!empty($prodi['gelar'])) • {{ $prodi['gelar'] }}@endif
                                </x-badge>
                                <x-badge variant="success">Akreditasi {{ $prodi['akreditasi'] }}</x-badge>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors">{{ $prodi['nama'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $prodi['deskripsi'] }}</p>
                        </div>
                        <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between font-label text-label-md text-light-secondary">
                            <span>Lihat Detail Prodi</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
