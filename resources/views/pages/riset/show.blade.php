<x-layouts.app :title="$publication['judul']">
    <section class="bg-navy-utama text-putih-bersih py-gutter-xl lg:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="font-label text-label-md text-light-surface-container-high">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-putih-bersih transition-colors">Beranda</a></li>
                    <li aria-hidden="true" class="text-white/50">/</li>
                    <li><a href="{{ route('riset.index') }}" class="hover:text-putih-bersih transition-colors">Riset &amp; Publikasi</a></li>
                    <li aria-hidden="true" class="text-white/50">/</li>
                    <li class="text-putih-bersih font-semibold">Detail Publikasi</li>
                </ol>
            </nav>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 border border-white/20 font-label text-label-sm text-white">{{ ucfirst($publication['kategori']) }}</span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container/20 border border-light-secondary-container/40 font-label text-label-sm text-light-secondary-container tabular-nums">Tahun {{ $publication['tahun'] }}</span>
                <span class="font-body text-body-sm text-light-surface-container-high">{{ $publication['jurnal'] ?? 'Publikasi Ilmiah ITB Banjarmasin' }}</span>
            </div>

            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-putih-bersih text-balance max-w-5xl">{{ $publication['judul'] }}</h1>
            <p class="font-body text-body-md md:text-body-lg text-light-surface-container-high max-w-3xl text-pretty">Karya ilmiah dosen Institut Teknologi Banjarmasin yang terdokumentasi pada portal riset dan publikasi kampus.</p>
        </div>
    </section>

    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <article class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary">Informasi Publikasi</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Abstrak</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $publication['abstrak'] }}</p>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Nama Dosen / Peneliti</dt>
                            <dd class="font-title text-title-md text-light-on-surface">{{ $publication['dosen'] }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">NIDN</dt>
                            <dd class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ $publication['nidn'] }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Fakultas / Unit</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $publication['fakultas'] ?? ($researcher['fakultas'] ?? '-') }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Bidang Keahlian</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $publication['bidang_keahlian'] ?? ($researcher['bidang_keahlian'] ?? '-') }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Tahun</dt>
                            <dd class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ $publication['tahun'] }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Kategori</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ ucfirst($publication['kategori']) }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="font-label text-label-sm text-light-secondary uppercase tracking-wide">Metode / Fokus</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $publication['metode'] ?? '-' }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-light-secondary">Visualisasi Singkat</span>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Ringkasan Indikator Keluaran</h2>
                        </div>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Visualisasi ringkas berbasis data portal</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                        @foreach (($publication['kpi'] ?? []) as $kpi)
                            <div class="p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
                                <span class="font-label text-label-sm text-light-on-surface-variant">{{ $kpi['label'] }}</span>
                                <span class="font-display text-headline-sm text-navy-utama tabular-nums">{{ $kpi['value'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-gutter-md pt-gutter-sm">
                        @foreach (($publication['metrics'] ?? []) as $metric)
                            <div class="flex flex-col gap-1.5">
                                <div class="flex items-center justify-between gap-gutter-sm font-body text-body-sm">
                                    <span class="text-light-on-surface">{{ $metric['label'] }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $metric['value'] }}%</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-light-surface-container-high overflow-hidden" role="img" aria-label="{{ $metric['label'] }} {{ $metric['value'] }} persen">
                                    <div class="h-full rounded-full bg-biru-aksen" style="width: {{ $metric['value'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary">Penulis / Dosen</span>
                    <div class="flex items-center gap-gutter-md">
                        <img src="{{ \App\Support\PortalMedia::url($publication['foto_dosen'] ?? null, 'images/dekan_ft.jpg') }}" alt="{{ $publication['dosen'] }}" class="w-16 h-16 rounded-full object-cover object-top border border-light-outline-variant bg-light-surface-container-low shrink-0">
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <p class="font-title text-title-md text-light-on-surface">{{ $publication['dosen'] }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $publication['jabatan_dosen'] ?? 'Dosen Peneliti' }}</p>
                        </div>
                    </div>
                    <dl class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                        <div class="flex justify-between gap-gutter-sm font-body text-body-sm">
                            <dt class="text-light-on-surface-variant">NIDN</dt>
                            <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $publication['nidn'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-gutter-sm font-body text-body-sm">
                            <dt class="text-light-on-surface-variant">Fakultas</dt>
                            <dd class="text-light-on-surface text-right">{{ $publication['fakultas'] ?? ($researcher['fakultas'] ?? '-') }}</dd>
                        </div>
                        <div class="flex justify-between gap-gutter-sm font-body text-body-sm">
                            <dt class="text-light-on-surface-variant">Bidang Keahlian</dt>
                            <dd class="text-light-on-surface text-right">{{ $publication['bidang_keahlian'] ?? ($researcher['bidang_keahlian'] ?? '-') }}</dd>
                        </div>
                    </dl>
                    @if ($researcher)
                        <a href="{{ Route::has('dosen.show') ? route('dosen.show', $researcher['slug']) : route('riset.index', ['dosen' => $researcher['slug']]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary">
                            <span>Lihat Karya Dosen</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif
                </div>

                <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary">Akses Publikasi</span>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Tautan eksternal menuju sumber publikasi atau DOI (jika tersedia).</p>
                    <a href="{{ $publication['tautan_eksternal'] ?? route('riset.index') }}" target="{{ !empty($publication['tautan_eksternal']) ? '_blank' : '_self' }}" @if(!empty($publication['tautan_eksternal'])) rel="noopener noreferrer" @endif class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded-lg bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
                        <span>{{ !empty($publication['tautan_eksternal']) ? 'Buka Tautan Publikasi' : 'Kembali ke Direktori Riset' }}</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ !empty($publication['tautan_eksternal']) ? 'open_in_new' : 'arrow_forward' }}</span>
                    </a>
                    <a href="{{ route('riset.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded-lg border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">
                        <span>Kembali ke Daftar Riset</span>
                    </a>
                </div>
            </aside>
        </div>
    </section>

    @if (!empty($related))
        <section class="py-gutter-xl bg-light-surface border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Publikasi Terkait</span>
                    <h2 class="font-headline text-headline-sm md:text-headline-md text-light-on-surface">Riset &amp; Publikasi Lainnya</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg">
                    @foreach ($related as $item)
                        <article class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm justify-between">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-light-secondary-container/60 text-light-secondary font-label text-label-sm">{{ ucfirst($item['kategori']) }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item['tahun'] }}</span>
                                </div>
                                <h3 class="font-title text-title-md text-light-on-surface text-balance">{{ $item['judul'] }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['dosen'] }}</p>
                            </div>
                            <a href="{{ route('riset.show', $item['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
