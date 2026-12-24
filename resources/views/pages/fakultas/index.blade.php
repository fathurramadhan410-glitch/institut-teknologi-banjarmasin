<x-layouts.app title="Daftar Fakultas">
    <x-page-header
        title="Fakultas Institut Teknologi Banjarmasin"
        subtitle="Lima fakultas unggulan yang menaungi pendidikan sarjana, sarjana terapan, magister, dan doktor di bidang rekayasa, komputasi, sains, serta bisnis teknologi."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Fakultas'],
        ]"
    />

    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            @php($pascasarjana = $faculties->first(fn ($f) => preg_match('/pascasarjana|interdisiplin/i', (string) ($f['nama'] ?? ''))))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($faculties as $faculty)
                    @if (preg_match('/pascasarjana|interdisiplin/i', (string) ($faculty['nama'] ?? ''))) @continue @endif
                    <article class="h-full rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors flex flex-col justify-between">
                        <div>
                            <div class="relative">
                                @include('partials._faculty-visual', ['faculty' => $faculty, 'sizeClass' => 'w-full h-56'])
                                <div class="absolute top-3 right-3">
                                    <x-badge variant="numeric">{{ $faculty['jumlah_prodi'] }} Prodi</x-badge>
                                </div>
                            </div>
                            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                                <div class="flex items-center gap-gutter-sm">
                                    <div class="w-9 h-9 rounded-lg bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $faculty['icon'] }}</span>
                                    </div>
                                    <h2 class="font-title text-title-lg text-light-on-surface">{{ $faculty['nama'] }}</h2>
                                </div>
                                <p class="font-body text-body-sm text-light-secondary font-medium">{{ $faculty['dekan'] }}</p>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $faculty['ringkasan'] }}</p>
                            </div>
                        </div>
                        <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low/50">
                            <a href="{{ route('fakultas.show', $faculty['slug']) }}" class="inline-flex items-center justify-between w-full font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                <span>Lihat Detail &amp; Program Studi</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                @endforeach

                <a href="{{ route('pascasarjana.index') }}" class="group h-full flex flex-col justify-between rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors">
                    <div>
                        <div class="relative h-56 bg-light-surface-container-low border-b border-light-outline-variant">
                            <img src="{{ \App\Support\PortalMedia::url($pascasarjana['cover_path'] ?? $pascasarjana['visual'] ?? 'images/pascasarjana_gedung.jpg') }}" alt="Gedung Sekolah Pascasarjana Institut Teknologi Banjarmasin" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded bg-navy-utama text-putih-bersih font-label text-label-sm">S2 &amp; S3</span>
                            </div>
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm">
                                <div class="w-9 h-9 rounded-lg bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                                </div>
                                <h2 class="font-title text-title-lg text-light-on-surface">{{ $pascasarjana['nama'] ?? 'Sekolah Pascasarjana & Interdisiplin' }}</h2>
                            </div>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $pascasarjana['ringkasan'] ?? 'Program Magister (S2) dan Doktor (S3) dari lima fakultas serta program lintas disiplin unggulan di bidang lahan basah dan kota cerdas.' }}</p>
                        </div>
                    </div>
                    <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low/50 flex items-center justify-between font-label text-label-md text-light-secondary group-hover:text-light-primary">
                        <span>Jelajahi 29 Program Pascasarjana</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </div>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
