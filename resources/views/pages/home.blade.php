<x-layouts.app title="Beranda">
    {{-- Hero Section Terang: gradasi putih kiri ke kanan, foto gedung jelas tengah-kanan, 4 kartu kaca buram biru es --}}
    <section
        x-data="{
            active: 0,
            slides: {{ Js::from($slides) }},
            timer: null,
            start() { this.timer = setInterval(() => this.next(), 6500); },
            stop() { if (this.timer) clearInterval(this.timer); },
            go(i) { this.active = i; this.stop(); this.start(); },
            next() { this.active = (this.active + 1) % this.slides.length; }
        }"
        x-init="start()"
        @mouseenter="stop()"
        @mouseleave="start()"
        aria-label="Sorotan Kampus"
        class="relative bg-white overflow-hidden border-b border-light-outline-variant"
    >
        <div class="relative min-h-[520px] lg:min-h-[560px] flex items-center">
            @foreach ($slides as $i => $slide)
                <img
                    src="{{ \App\Support\PortalMedia::url($slide['gambar'], 'images/hero_kampus_1.jpg') }}"
                    alt="{{ $slide['alt'] }}"
                    x-show="active === {{ $i }}"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @if ($i > 0) x-cloak @endif
                    class="absolute inset-0 w-full h-full object-cover object-[72%_center]"
                >
            @endforeach

            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/88 to-white/10 lg:to-transparent"></div>

            <div class="relative z-10 max-w-7xl mx-auto w-full px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                    <p class="inline-flex items-center gap-2 font-label text-label-md tracking-wider uppercase text-navy-utama">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
                        <span>ITB BANJARMASIN ? INSTITUT TEKNOLOGI BANJARMASIN</span>
                    </p>

                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-navy-utama text-balance" x-text="slides[active].judul">
                        {{ $slides[0]['judul'] }}
                    </h1>

                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose text-pretty" x-text="slides[active].subjudul">
                        {{ $slides[0]['subjudul'] }}
                    </p>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm sm:gap-gutter-md pt-gutter-xs">
                        <x-button variant="primary" :href="route('prodi.index')" class="w-full sm:w-auto py-3.5">
                            <span>Jelajahi Program Studi</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </x-button>
                        <a href="{{ route('riset.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-lg bg-white border border-light-outline-variant text-navy-utama hover:bg-light-surface-container-low font-label text-label-lg transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                            <span>Cari Riset Dosen</span>
                        </a>
                    </div>
                </div>

                {{-- 4 Kartu Statistik Kaca Buram Bernuansa Biru Es Lembut --}}
                <div class="lg:col-span-5 grid grid-cols-2 gap-gutter-sm lg:gap-gutter-md">
                    @php
                        $statIcons = ['account_balance', 'menu_book', 'article', 'trending_up'];
                        $statTints = ['bg-white/70', 'bg-light-secondary-container/75', 'bg-light-secondary-container/75', 'bg-white/70'];
                    @endphp
                    @foreach ($stats as $i => $stat)
                        <div class="p-gutter-md lg:p-gutter-lg rounded-xl {{ $statTints[$i] ?? 'bg-white/70' }} backdrop-blur-md border border-white/80 shadow-sm flex flex-col gap-gutter-xs">
                            <span class="material-symbols-outlined text-title-lg text-navy-utama" aria-hidden="true">{{ $statIcons[$i] ?? 'school' }}</span>
                            <span class="font-display text-headline-sm lg:text-headline-md text-navy-utama tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if (count($slides) > 1)
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-gutter-sm">
                    @foreach ($slides as $i => $slide)
                        <button type="button" @click="go({{ $i }})" :class="active === {{ $i }} ? 'w-8 bg-navy-utama' : 'w-2.5 bg-navy-utama/35 hover:bg-navy-utama/60'" aria-label="Slide {{ $i + 1 }}: {{ $slide['judul'] }}" class="h-2.5 rounded-full transition-all duration-200 {{ $i === 0 ? 'w-8 bg-navy-utama' : 'w-2.5 bg-navy-utama/35' }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Sambutan Rektor & Profil Pimpinan Lengkap 4 Kartu --}}
    <section id="profil" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-sm mx-auto lg:max-w-none">
                        <img src="{{ \App\Support\PortalMedia::url($profile['rektor_foto'] ?? null, 'images/rektor_portrait.jpg') }}" alt="{{ $profile['rektor_nama'] }}, {{ $profile['rektor_jabatan'] }}" class="w-full h-80 lg:h-96 object-cover object-top">
                    </div>
                </div>
                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary">Sambutan Rektor</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">{{ $profile['sambutan_judul'] }}</h2>
                    <blockquote class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">&ldquo;{{ $profile['sambutan_isi'] }}&rdquo;</blockquote>
                    <div class="pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant">
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">{{ $profile['rektor_nama'] }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $profile['rektor_jabatan'] }}</p>
                        </div>
                        <a href="{{ route('profil') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">
                            <span>Lihat Profil Pimpinan</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-gutter-xl border-t border-light-outline-variant flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Jajaran Pimpinan</span>
                    <h3 class="font-headline text-headline-md text-light-on-surface">Pimpinan Institut Teknologi Banjarmasin</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg items-stretch">
                    @foreach ($profile['pimpinan_utama'] as $leader)
                        <article class="h-full flex flex-col rounded-md overflow-hidden bg-light-surface border border-light-outline-variant">
                            <img src="{{ \App\Support\PortalMedia::url($leader['foto'] ?? null, 'images/rektor_portrait.jpg') }}" alt="{{ $leader['nama'] }}" class="w-full h-64 object-cover object-top bg-light-surface-container-low">
                            <div class="p-gutter-md flex flex-col gap-gutter-xs flex-1">
                                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wide">{{ $leader['jabatan'] }}</span>
                                <h4 class="font-title text-title-md text-light-on-surface">{{ $leader['nama'] }}</h4>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $leader['unit'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-md">
                        <img src="{{ \App\Support\PortalMedia::url($profile['direktur_pascasarjana']['foto'] ?? null, 'images/direktur_pascasarjana.jpg') }}" alt="{{ $profile['direktur_pascasarjana']['nama'] }}" class="w-16 h-16 rounded-full object-cover object-top border border-light-outline-variant shrink-0">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label text-label-sm text-light-secondary">Pimpinan Pascasarjana &amp; Lintas Disiplin</span>
                            <h4 class="font-title text-title-md text-light-on-surface">{{ $profile['direktur_pascasarjana']['nama'] }}</h4>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Direktur Sekolah Pascasarjana (merangkap jabatan sebagai Direktur Sekolah Interdisipliner)</p>
                        </div>
                    </div>
                    <a href="{{ route('pascasarjana.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary shrink-0">
                        <span>Lihat Sekolah Pascasarjana</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi Ringkas --}}
    <section class="py-gutter-xl bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
            <div class="lg:col-span-5 p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-light-secondary">Visi Institusi</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Arah Pengembangan ITB Banjarmasin</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $profile['visi'] }}</p>
            </div>
            <div class="lg:col-span-7 p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Misi Utama</span>
                    <a href="{{ route('profil') }}#visi-misi" class="font-label text-label-sm text-light-secondary hover:text-light-primary">Selengkapnya &rarr;</a>
                </div>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
                    @foreach (array_slice($profile['misi'], 0, 4) as $idx => $misi)
                        <li class="flex gap-gutter-sm items-start">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-light-primary-container text-light-primary font-mono text-mono-sm shrink-0 mt-0.5">{{ $idx + 1 }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $misi }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Grid 5 Fakultas & Sekolah Pascasarjana --}}
    <section id="fakultas" class="py-gutter-xl lg:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-header eyebrow="Struktur Akademik" title="5 Fakultas & Sekolah Pascasarjana" description="Pilihan disiplin ilmu teknik, komputasi, dan rekayasa terapan yang terakreditasi nasional dan bermitra dengan industri." :link-href="route('fakultas.index')" link-label="Lihat Semua Fakultas" />

            @php($pascasarjana = $faculties->first(fn ($f) => preg_match('/pascasarjana|interdisiplin/i', (string) ($f['nama'] ?? ''))))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($faculties as $faculty)
                    @if (preg_match('/pascasarjana|interdisiplin/i', (string) ($faculty['nama'] ?? ''))) @continue @endif
                    <article class="h-full flex flex-col justify-between rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors duration-150">
                        <div>
                            @include('partials._faculty-visual', ['faculty' => $faculty, 'sizeClass' => 'w-full h-44'])
                            <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-light-secondary">{{ $faculty['short'] }}</span>
                                <h3 class="font-title text-title-lg text-light-on-surface">{{ $faculty['nama'] }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $faculty['ringkasan'] }}</p>
                            </div>
                        </div>
                        <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant">
                            <a href="{{ route('fakultas.show', $faculty['slug']) }}" class="inline-flex items-center justify-between w-full font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                <span>Lihat Detail Fakultas</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                @endforeach

                <article class="h-full flex flex-col justify-between rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors duration-150">
                    <div>
                        <div class="relative">
                            <img src="{{ \App\Support\PortalMedia::url($pascasarjana['cover_path'] ?? $pascasarjana['visual'] ?? 'images/pascasarjana_gedung.jpg') }}" alt="Gedung Sekolah Pascasarjana Institut Teknologi Banjarmasin" class="w-full h-44 object-cover">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-navy-utama text-putih-bersih font-label text-label-sm">Program S2 &amp; S3</span>
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary">Magister, Doktor &amp; Interdisipliner</span>
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $pascasarjana['nama'] ?? 'Sekolah Pascasarjana' }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $pascasarjana['ringkasan'] ?? 'Riset tingkat lanjut bidang Teknik, Teknologi Informasi, Sains Terapan, Manajemen Industri, serta Sekolah Interdisipliner.' }}</p>
                        </div>
                    </div>
                    <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant">
                        <a href="{{ route('pascasarjana.index') }}" class="inline-flex items-center justify-between w-full font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                            <span>Info Penerimaan S2 &amp; S3</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </footer>
                </article>
            </div>
        </div>
    </section>

    {{-- Sorotan Riset & Publikasi Terbaru (tautan ke /riset/{slug}) --}}
    <section id="riset" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <span class="font-label text-label-md text-light-secondary">Direktori Ilmiah</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Sorotan Riset &amp; Publikasi Terbaru</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Karya ilmiah dan inovasi terapan dosen peneliti ITB Banjarmasin yang dipublikasikan di jurnal bereputasi.</p>
                </div>
                <x-button variant="tertiary" :href="route('riset.index')">
                    <span>Cari di Direktori Riset &amp; Dosen</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                </x-button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($highlights as $item)
                    <x-card variant="outlined" class="justify-between">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-badge :variant="$item['kategori'] === 'riset' ? 'riset' : 'publikasi'">{{ ucfirst($item['kategori']) }}</x-badge>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item['tahun'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface text-balance">{{ $item['judul'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty line-clamp-3">{{ $item['abstrak'] }}</p>
                        </div>
                        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-md text-light-on-surface truncate">{{ $item['dosen'] }}</span>
                            <a href="{{ route('riset.show', $item['slug']) }}" class="text-light-secondary hover:text-light-primary font-label text-label-md shrink-0">Detail</a>
                        </footer>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="py-gutter-xl lg:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-headline-sm md:text-headline-md text-light-on-surface">Berita Terbaru</h2>
                    <a href="{{ route('berita.index', ['tipe' => 'berita']) }}" class="font-label text-label-lg text-light-secondary hover:text-light-primary whitespace-nowrap">Semua Berita</a>
                </div>
                @if ($beritaUtama)
                    <a href="{{ route('berita.show', $beritaUtama['slug']) }}" class="group rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors flex flex-col">
                        @if (!empty($beritaUtama['gambar']))
                            <img src="{{ \App\Support\PortalMedia::url($beritaUtama['gambar'], 'images/berita_kampus.jpg') }}" alt="{{ $beritaUtama['judul'] }}" class="w-full h-56 lg:h-60 object-cover">
                        @endif
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ \Illuminate\Support\Carbon::parse($beritaUtama['published_at'])->locale('id')->translatedFormat('d F Y') }}</span>
                            <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors text-balance">{{ $beritaUtama['judul'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $beritaUtama['ringkasan'] }}</p>
                        </div>
                    </a>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($beritaLain as $post)
                        <a href="{{ route('berita.show', $post['slug']) }}" class="p-gutter-md rounded-md bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors flex flex-col gap-gutter-xs">
                            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ \Illuminate\Support\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('d F Y') }}</span>
                            <h4 class="font-title text-title-md text-light-on-surface text-balance">{{ $post['judul'] }}</h4>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-headline-sm md:text-headline-md text-light-on-surface">Pengumuman Penting</h2>
                    <a href="{{ route('berita.index', ['tipe' => 'pengumuman']) }}" class="font-label text-label-lg text-light-secondary hover:text-light-primary whitespace-nowrap">Arsip</a>
                </div>
                <div class="rounded-md bg-light-surface border border-light-outline-variant divide-y divide-light-outline-variant overflow-hidden">
                    @foreach ($pengumuman as $idx => $item)
                        <a href="{{ route('berita.show', $item['slug']) }}" class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs hover:bg-light-surface-container-low transition-colors">
                            <div class="flex items-center gap-gutter-sm">
                                <span class="inline-block w-2 h-2 rounded-full shrink-0 {{ $idx < 2 ? 'bg-biru-aksen' : 'bg-light-outline' }}"></span>
                                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ \Illuminate\Support\Carbon::parse($item['published_at'])->locale('id')->translatedFormat('d F Y') }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface text-balance">{{ $item['judul'] }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas & Testimoni --}}
    <section id="fasilitas" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-header eyebrow="Infrastruktur Kampus" title="Fasilitas Unggulan" :link-href="route('fasilitas.index')" link-label="Jelajahi Semua Fasilitas" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg">
                @foreach ($facilities as $facility)
                    <article class="rounded-md overflow-hidden bg-light-surface border border-light-outline-variant flex flex-col">
                        <img src="{{ \App\Support\PortalMedia::url($facility['gambar'], 'images/fasilitas_lab_ai.jpg') }}" alt="{{ $facility['nama'] }}" class="w-full h-52 object-cover">
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $facility['nama'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['deskripsi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg pt-gutter-sm">
                @foreach ($testimonials as $testi)
                    <blockquote class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                        <p class="font-body text-body-md md:text-body-lg text-light-on-surface text-pretty">&ldquo;{{ $testi['isi'] }}&rdquo;</p>
                        <footer class="flex items-center gap-gutter-sm">
                            @if (!empty($testi['foto']))
                                <img src="{{ \App\Support\PortalMedia::url($testi['foto']) }}" alt="{{ $testi['nama'] }}" onerror="this.style.display='none'" class="w-10 h-10 rounded-full object-cover border border-light-outline-variant shrink-0 bg-light-surface-container-low">
                            @endif
                            <div class="flex flex-col">
                                <cite class="not-italic font-title text-title-md text-light-on-surface">{{ $testi['nama'] }}</cite>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $testi['peran'] }}</span>
                            </div>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
