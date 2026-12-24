<x-layouts.app title="Profil Institusi">
    <x-page-header
        title="Profil Institut Teknologi Banjarmasin"
        subtitle="Mengenal sejarah, visi, misi, tujuan, serta jajaran pimpinan yang mendorong keunggulan akademik dan riset lahan basah di Kalimantan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Profil'],
        ]"
    />

    <section class="py-gutter-xl lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ \App\Support\PortalMedia::url($profile['rektor_foto'] ?? null, 'images/rektor_portrait.jpg') }}" alt="{{ $profile['rektor_nama'] }}" class="w-full h-80 lg:h-96 object-cover object-top">
                    <div class="p-gutter-md border-t border-light-outline-variant">
                        <p class="font-title text-title-md text-light-on-surface">{{ $profile['rektor_nama'] }}</p>
                        <p class="font-body text-body-sm text-light-secondary font-medium">{{ $profile['rektor_jabatan'] }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary">Sejarah Singkat</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface">{{ $profile['sambutan_judul'] }}</h2>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty">{{ $profile['sejarah'] }}</p>
                    <blockquote class="mt-gutter-xs p-gutter-lg rounded-md bg-light-surface-container-low border-l-4 border-biru-aksen font-body text-body-md text-light-on-surface text-pretty">&ldquo;{{ $profile['sambutan_isi'] }}&rdquo;</blockquote>
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="py-gutter-xl lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-section-header eyebrow="Arah Strategis" title="Visi, Misi & Tujuan" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
                <x-card variant="outlined" class="lg:col-span-5">
                    <div class="w-10 h-10 rounded-lg bg-light-primary-container text-light-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Visi</h3>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty">{{ $profile['visi'] }}</p>
                </x-card>

                <x-card variant="outlined" class="lg:col-span-7">
                    <div class="w-10 h-10 rounded-lg bg-light-secondary-container text-light-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Misi</h3>
                    <ol class="flex flex-col gap-gutter-sm">
                        @foreach ($profile['misi'] as $idx => $misi)
                            <li class="flex gap-gutter-sm items-start">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-sm shrink-0 mt-0.5">{{ $idx + 1 }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ol>
                </x-card>

                <x-card variant="outlined" class="lg:col-span-12">
                    <div class="flex items-center gap-gutter-sm">
                        <div class="w-10 h-10 rounded-lg bg-light-surface-container text-light-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">track_changes</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Tujuan Institusi</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                        @foreach ($profile['tujuan'] as $idx => $tujuan)
                            <div class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
                                <span class="font-mono text-mono-sm text-light-secondary">0{{ $idx + 1 }}</span>
                                <p class="font-body text-body-md text-light-on-surface text-pretty">{{ $tujuan }}</p>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            </div>
        </div>
    </section>

    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-section-header eyebrow="Tata Kelola" title="Jajaran Pimpinan Institut" description="Pimpinan utama Institut Teknologi Banjarmasin yang mengoordinasikan penyelenggaraan akademik, sumber daya, serta riset dan inovasi." />

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($profile['pimpinan_utama'] as $leader)
                    <article class="h-full rounded-md overflow-hidden bg-light-surface border border-light-outline-variant flex flex-col">
                        <img src="{{ \App\Support\PortalMedia::url($leader['foto'] ?? null, 'images/rektor_portrait.jpg') }}" alt="{{ $leader['nama'] }}" class="w-full h-72 object-cover object-top bg-light-surface-container-low">
                        <div class="p-gutter-md flex flex-col gap-1 flex-1">
                            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wide">{{ $leader['jabatan'] }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $leader['nama'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $leader['unit'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="p-gutter-lg md:p-gutter-xl rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col md:flex-row items-start md:items-center gap-gutter-lg">
                <img src="{{ \App\Support\PortalMedia::url($profile['direktur_pascasarjana']['foto'] ?? null, 'images/direktur_pascasarjana.jpg') }}" alt="{{ $profile['direktur_pascasarjana']['nama'] }}" class="w-28 h-28 rounded-lg object-cover object-top border border-light-outline-variant bg-light-surface shrink-0">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <span class="font-label text-label-md text-light-secondary">Sekolah Pascasarjana &amp; Sekolah Interdisipliner</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $profile['direktur_pascasarjana']['nama'] }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">Direktur Sekolah Pascasarjana merangkap jabatan sebagai Direktur Sekolah Interdisipliner, memimpin integrasi pendidikan S2, S3, dan riset lintas disiplin di ITB Banjarmasin.</p>
                </div>
                <a href="{{ route('pascasarjana.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary shrink-0">
                    <span>Lihat Pascasarjana</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
