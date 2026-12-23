<x-layouts.app title="Riset dan Publikasi">
    <x-page-header
        title="Riset dan Publikasi Dosen ITB Banjarmasin"
        subtitle="Telusuri hasil penelitian terapan, hibah riset nasional, dan publikasi jurnal bereputasi dari dosen serta peneliti lintas fakultas."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Riset dan Publikasi'],
        ]"
    >
        {{-- Tab Navigasi Modul Khusus: Riset & Publikasi | Direktori Dosen --}}
        <div class="flex flex-wrap gap-gutter-xs sm:gap-gutter-sm">
            <a href="{{ route('riset.index') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-lg font-label text-label-md bg-light-secondary text-light-on-secondary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
                <span>Riset &amp; Publikasi</span>
            </a>
            <a href="{{ route('dosen.index') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-lg font-label text-label-md bg-putih-bersih/10 text-putih-bersih hover:bg-putih-bersih/20 transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                <span>Direktori Dosen &amp; Peneliti</span>
            </a>
        </div>
    </x-page-header>

    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">

            {{-- Form Pencarian & Filter --}}
            <form method="GET" action="{{ route('riset.index') }}" class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                @if ($dosenSlug !== '')
                    <input type="hidden" name="dosen" value="{{ $dosenSlug }}">
                @endif

                <div class="lg:col-span-5">
                    <x-input-field
                        id="riset-keyword"
                        name="q"
                        type="search"
                        label="Kata Kunci (Judul, Abstrak, Dosen/NIDN, atau Tahun)"
                        icon="search"
                        :value="$keyword"
                        placeholder="Contoh: IoT, Lahan Basah, Ahmad Fauzi, 2026..."
                    />
                </div>

                <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
                    <label for="riset-kategori" class="font-label text-label-md text-light-on-surface">Kategori</label>
                    <select id="riset-kategori" name="kategori" onchange="this.form.submit()" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen">
                        <option value="" @selected($kategori === '')>Semua Kategori</option>
                        <option value="riset" @selected($kategori === 'riset')>Riset</option>
                        <option value="publikasi" @selected($kategori === 'publikasi')>Publikasi</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
                    <label for="riset-tahun" class="font-label text-label-md text-light-on-surface">Tahun</label>
                    <select id="riset-tahun" name="tahun" onchange="this.form.submit()" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen">
                        <option value="" @selected($tahun === '')>Semua Tahun</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((string) $tahun === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex">
                    <x-button type="submit" variant="primary" class="w-full py-2.5">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Cari</span>
                    </x-button>
                </div>
            </form>

            {{-- Info Hasil & Filter Dosen Aktif --}}
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <h2 class="font-title text-title-lg text-light-on-surface">Daftar Riset &amp; Publikasi</h2>
                    @if ($activeDosen)
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-light-primary-container text-light-primary font-label text-label-sm">
                            <span>Dosen: {{ $activeDosen['nama'] }}</span>
                            <a href="{{ route('riset.index', array_filter(['q' => $keyword, 'kategori' => $kategori, 'tahun' => $tahun])) }}" aria-label="Hapus filter dosen" class="hover:text-light-error">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                            </a>
                        </span>
                    @endif
                </div>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $publications->total() }} Dokumen Ditemukan</span>
            </div>

            {{-- Grid Hasil --}}
            @if ($publications->isEmpty())
                <x-card variant="outlined" class="p-gutter-xl text-center items-center">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">search_off</span>
                    <p class="font-title text-title-md text-light-on-surface">Tidak ditemukan riset atau publikasi yang sesuai kata kunci.</p>
                    <x-button variant="tertiary" :href="route('riset.index')">Tampilkan Semua Karya</x-button>
                </x-card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($publications as $item)
                        <x-card variant="action">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <x-badge :variant="$item['kategori'] === 'riset' ? 'riset' : 'publikasi'">
                                        {{ ucfirst($item['kategori']) }}
                                    </x-badge>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item['tahun'] }}</span>
                                </div>
                                <h3 class="font-title text-title-lg text-light-on-surface text-balance">{{ $item['judul'] }}</h3>
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 font-label text-label-md text-light-secondary">
                                    <a href="{{ route('riset.index', ['dosen' => $item['researcher_slug']]) }}" class="hover:underline">{{ $item['dosen'] }}</a>
                                    <span class="text-light-outline">&bull;</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">NIDN {{ $item['nidn'] }}</span>
                                </div>
                                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $item['abstrak'] }}</p>
                            </div>
                            <footer class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                                <a href="{{ route('riset.show', $item['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                    <span>Lihat Detail Publikasi</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                                <a href="{{ route('riset.index', ['dosen' => $item['researcher_slug']]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors">
                                    <span>Karya Dosen Ini</span>
                                </a>
                            </footer>
                        </x-card>
                    @endforeach
                </div>

                <x-pagination :paginator="$publications" />
            @endif
        </div>
    </section>
</x-layouts.app>
