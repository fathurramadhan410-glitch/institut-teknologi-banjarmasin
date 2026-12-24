<x-layouts.app title="Program Studi">
    <x-page-header
        title="Direktori Program Studi (D4, S1, S2 & S3)"
        subtitle="Jelajahi seluruh program studi sarjana, sarjana terapan, magister, dan doktor di bawah 5 fakultas dan Sekolah Interdisiplin Institut Teknologi Banjarmasin."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Program Studi'],
        ]"
    />

    {{-- 4 Kartu Statistik (sesuai ProdiDesktop.html) --}}
    <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-sm lg:gap-gutter-lg">
            <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-label text-label-sm lg:text-label-md text-light-on-surface-variant">Total Prodi</span>
                    <p class="font-display text-headline-sm lg:text-headline-lg text-light-primary tabular-nums">{{ $stats['total'] }}</p>
                    <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline">5 Fakultas &amp; Interdisiplin</span>
                </div>
                <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-md bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">school</span>
                </div>
            </div>

            <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-label text-label-sm lg:text-label-md text-light-on-surface-variant">Sarjana &amp; D4</span>
                    <p class="font-display text-headline-sm lg:text-headline-lg text-light-primary tabular-nums">{{ $stats['sarjana'] }}</p>
                    <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline">S1 &amp; Sarjana Terapan</span>
                </div>
                <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-md bg-light-secondary-container text-light-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">menu_book</span>
                </div>
            </div>

            <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-label text-label-sm lg:text-label-md text-light-on-surface-variant">Magister (S2)</span>
                    <p class="font-display text-headline-sm lg:text-headline-lg text-light-primary tabular-nums">{{ $stats['magister'] }}</p>
                    <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline">5 Fakultas &amp; Interdisiplin</span>
                </div>
                <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-md bg-light-secondary-container text-light-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">workspace_premium</span>
                </div>
            </div>

            <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-label text-label-sm lg:text-label-md text-light-on-surface-variant">Doktor (S3)</span>
                    <p class="font-display text-headline-sm lg:text-headline-lg text-light-primary tabular-nums">{{ $stats['doktor'] }}</p>
                    <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline">Riset &amp; Inovasi Lanjutan</span>
                </div>
                <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-md bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">biotech</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter & Grid Kartu Program Studi --}}
    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <form method="GET" action="{{ route('prodi.index') }}" class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                <div class="lg:col-span-5 flex flex-col gap-gutter-xs">
                    <label for="filter-fakultas" class="font-label text-label-md text-light-on-surface">Filter Fakultas</label>
                    <select
                        id="filter-fakultas"
                        name="fakultas"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen"
                    >
                        <option value="all" @selected($selectedFakultas === 'all')>Semua Fakultas</option>
                        @foreach ($faculties as $faculty)
                            @if (preg_match('/pascasarjana|interdisiplin/i', (string) ($faculty['nama'] ?? '')))
                                @continue
                            @endif
                            <option value="{{ $faculty['slug'] }}" @selected($selectedFakultas === $faculty['slug'])>{{ $faculty['nama'] }}</option>
                        @endforeach
                        <option value="interdisiplin" @selected($selectedFakultas === 'interdisiplin')>Sekolah Interdisiplin</option>
                    </select>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="filter-jenjang" class="font-label text-label-md text-light-on-surface">Filter Jenjang</label>
                    <select
                        id="filter-jenjang"
                        name="jenjang"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen"
                    >
                        <option value="all" @selected($selectedJenjang === 'all')>Semua Jenjang</option>
                        <option value="D4" @selected($selectedJenjang === 'D4')>D4</option>
                        <option value="S1" @selected($selectedJenjang === 'S1')>S1</option>
                        <option value="S2" @selected($selectedJenjang === 'S2')>S2</option>
                        <option value="S3" @selected($selectedJenjang === 'S3')>S3</option>
                    </select>
                </div>

                <div class="lg:col-span-3 flex items-center lg:justify-end">
                    <x-button type="submit" variant="primary" class="w-full lg:w-auto py-2.5">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_list</span>
                        <span>Terapkan</span>
                    </x-button>
                </div>
            </form>

            @if ($programs->isEmpty())
                <x-card variant="outlined" class="p-gutter-xl text-center items-center">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">search_off</span>
                    <p class="font-title text-title-md text-light-on-surface">Tidak ada program studi yang sesuai dengan filter.</p>
                    <x-button variant="tertiary" :href="route('prodi.index')">Reset Filter</x-button>
                </x-card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($programs as $prodi)
                        <x-card variant="interactive" :href="route('prodi.show', $prodi['slug'])">
                            <div class="flex flex-col gap-gutter-sm">
                                @if (!empty($prodi['gambar']))
                                    <img src="{{ \App\Support\PortalMedia::url($prodi['gambar']) }}" alt="{{ $prodi['nama'] }}" onerror="this.style.display='none'" class="w-full h-36 object-cover rounded-md border border-light-outline-variant">
                                @endif
                                <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                    <x-badge :variant="in_array($prodi['jenjang'], ['S2', 'S3'], true) ? 'riset' : 'publikasi'">
                                        {{ $prodi['jenjang'] }}@if (!empty($prodi['gelar'])) • {{ $prodi['gelar'] }}@endif
                                    </x-badge>
                                    <x-badge variant="success">Akreditasi {{ $prodi['akreditasi'] }}</x-badge>
                                </div>
                                <h2 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors">{{ $prodi['nama'] }}</h2>
                                <span class="font-label text-label-sm text-light-secondary">{{ $prodi['faculty_nama'] }}</span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $prodi['deskripsi'] }}</p>
                            </div>
                            <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between font-label text-label-md text-light-secondary">
                                <span>Lihat Detail Prodi</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                <x-pagination :paginator="$programs" />
            @endif
        </div>
    </section>
</x-layouts.app>
