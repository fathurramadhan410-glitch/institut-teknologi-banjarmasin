<x-layouts.app title="Berita dan Pengumuman">
    <x-page-header
        title="Berita dan Pengumuman"
        subtitle="Informasi terkini seputar kegiatan akademik, capaian mahasiswa, kerja sama riset, serta pengumuman resmi Institut Teknologi Banjarmasin."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Berita dan Pengumuman'],
        ]"
    >
        <div class="flex flex-wrap gap-gutter-xs sm:gap-gutter-sm">
            @foreach (['' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $val => $label)
                <a
                    href="{{ route('berita.index', array_filter(['tipe' => $val, 'q' => $keyword])) }}"
                    class="px-4 py-2 rounded-lg font-label text-label-md transition-colors {{ $tipe === $val ? 'bg-light-secondary text-light-on-secondary' : 'bg-putih-bersih/10 text-putih-bersih hover:bg-putih-bersih/20' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </x-page-header>

    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <form method="GET" action="{{ route('berita.index') }}" class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row gap-gutter-md sm:items-end">
                @if ($tipe !== '')
                    <input type="hidden" name="tipe" value="{{ $tipe }}">
                @endif
                <div class="flex-1">
                    <x-input-field
                        id="berita-keyword"
                        name="q"
                        type="search"
                        label="Cari Berita atau Pengumuman"
                        icon="search"
                        :value="$keyword"
                        placeholder="Ketik judul atau kata kunci..."
                    />
                </div>
                <x-button type="submit" variant="primary" class="sm:w-auto w-full py-2.5">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari</span>
                </x-button>
            </form>

            <div class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-light-on-surface">
                    {{ $tipe === 'berita' ? 'Daftar Berita' : ($tipe === 'pengumuman' ? 'Daftar Pengumuman' : 'Semua Informasi') }}
                </h2>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $posts->total() }} Artikel</span>
            </div>

            @if ($posts->isEmpty())
                <x-card variant="outlined" class="p-gutter-xl text-center items-center">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">newspaper</span>
                    <p class="font-title text-title-md text-light-on-surface">Tidak ditemukan berita atau pengumuman yang sesuai.</p>
                    <x-button variant="tertiary" :href="route('berita.index')">Reset Filter</x-button>
                </x-card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($posts as $post)
                        <a href="{{ route('berita.show', $post['slug']) }}" class="group h-full rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors flex flex-col justify-between">
                            <div>
                                @php($gambarUrl = \App\Support\PortalMedia::url($post['gambar']))
                                @if ($gambarUrl !== '')
                                    <img src="{{ $gambarUrl }}" alt="{{ $post['judul'] }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-36 bg-navy-utama/5 border-b border-light-outline-variant flex items-center justify-center">
                                        <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">campaign</span>
                                    </div>
                                @endif
                                <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                                    <div class="flex items-center justify-between gap-gutter-xs">
                                        <x-badge :variant="$post['tipe'] === 'berita' ? 'publikasi' : 'warning'">
                                            {{ ucfirst($post['tipe']) }}
                                        </x-badge>
                                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                            {{ \Illuminate\Support\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors text-balance">{{ $post['judul'] }}</h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant text-pretty line-clamp-3">{{ $post['ringkasan'] }}</p>
                                </div>
                            </div>
                            <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between font-label text-label-md text-light-secondary">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <x-pagination :paginator="$posts" />
            @endif
        </div>
    </section>
</x-layouts.app>
