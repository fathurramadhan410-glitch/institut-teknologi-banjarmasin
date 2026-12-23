<x-layouts.app title="Direktori Dosen & Peneliti">
    <x-page-header
        title="Direktori Dosen & Peneliti"
        subtitle="Temukan profil dosen, NIDN, jabatan fungsional, dan bidang keahlian untuk menelusuri karya riset serta publikasi ilmiahnya."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Riset dan Publikasi', 'href' => route('riset.index')],
            ['label' => 'Direktori Dosen'],
        ]"
    >
        <div class="flex flex-wrap gap-gutter-xs sm:gap-gutter-sm">
            <a href="{{ route('riset.index') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-lg font-label text-label-md bg-putih-bersih/10 text-putih-bersih hover:bg-putih-bersih/20 transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
                <span>Riset &amp; Publikasi</span>
            </a>
            <a href="{{ route('dosen.index') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-lg font-label text-label-md bg-light-secondary text-light-on-secondary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                <span>Direktori Dosen &amp; Peneliti</span>
            </a>
        </div>
    </x-page-header>

    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <form method="GET" action="{{ route('dosen.index') }}" class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex flex-col sm:flex-row gap-gutter-md sm:items-end">
                <div class="flex-1">
                    <x-input-field
                        id="dosen-keyword"
                        name="q"
                        type="search"
                        label="Cari Nama Dosen, NIDN, atau Bidang Keahlian"
                        icon="search"
                        :value="$keyword"
                        placeholder="Contoh: 1105087801, Ahmad Fauzi, Kecerdasan Buatan..."
                    />
                </div>
                <x-button type="submit" variant="primary" class="sm:w-auto w-full py-2.5">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari Dosen</span>
                </x-button>
            </form>

            <div class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Peneliti</h2>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $researchers->total() }} Dosen Ditemukan</span>
            </div>

            @if ($researchers->isEmpty())
                <x-card variant="outlined" class="p-gutter-xl text-center items-center">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">person_search</span>
                    <p class="font-title text-title-md text-light-on-surface">Tidak ditemukan dosen atau peneliti yang sesuai pencarian.</p>
                    <x-button variant="tertiary" :href="route('dosen.index')">Reset Pencarian</x-button>
                </x-card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($researchers as $dosen)
                        @php
                            $rawFoto = ltrim((string) ($dosen['foto'] ?? ''), '/');
                            if (empty($rawFoto)) {
                                $fotoUrl = asset('images/rektor_portrait.jpg');
                            } elseif (str_starts_with($rawFoto, 'http')) {
                                $fotoUrl = $rawFoto;
                            } elseif (str_starts_with($rawFoto, 'images/')) {
                                $fotoUrl = asset($rawFoto);
                            } else {
                                $cleanPath = str_starts_with($rawFoto, 'storage/') ? substr($rawFoto, 8) : $rawFoto;
                                $fotoUrl = \Illuminate\Support\Facades\Storage::disk('s3')->url($cleanPath);
                            }
                        @endphp
                        <x-card variant="action">
                            <div class="flex flex-col gap-gutter-md">
                                <div class="flex items-center gap-gutter-md">
                                    <img
                                        src="{{ $fotoUrl }}"
                                        alt="{{ $dosen['nama'] }}"
                                        onerror="this.onerror=null;this.src='{{ asset('images/rektor_portrait.jpg') }}';"
                                        class="w-20 h-20 rounded-lg object-cover object-top border border-light-outline-variant shrink-0 bg-light-surface-container-low"
                                    >
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <span class="font-mono text-mono-sm text-light-secondary tabular-nums">NIDN {{ $dosen['nidn'] }}</span>
                                        <h3 class="font-title text-title-md text-light-on-surface leading-snug">{{ $dosen['nama'] }}</h3>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $dosen['jabatan'] }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5 text-body-sm font-body text-light-on-surface-variant">
                                    <span class="inline-flex items-center gap-2 min-w-0">
                                        <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">school</span>
                                        <span class="break-words">{{ $dosen['fakultas'] ?? '-' }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-2 min-w-0">
                                        <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">biotech</span>
                                        <span class="break-words">{{ $dosen['bidang_keahlian'] ?? '-' }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-2 min-w-0">
                                        <span class="material-symbols-outlined text-title-md text-light-outline shrink-0" aria-hidden="true">mail</span>
                                        <span class="truncate">{{ $dosen['email'] }}</span>
                                    </span>
                                </div>
                            </div>

                            <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                                <a href="{{ route('riset.index', ['dosen' => $dosen['slug']]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors">
                                    <span>Lihat Riset &amp; Publikasi</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                                <x-badge variant="numeric">{{ $dosen['jumlah_karya'] }}</x-badge>
                            </footer>
                        </x-card>
                    @endforeach
                </div>

                <x-pagination :paginator="$researchers" />
            @endif
        </div>
    </section>
</x-layouts.app>
