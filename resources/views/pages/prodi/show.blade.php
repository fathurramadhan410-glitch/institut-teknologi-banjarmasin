@php
    $isPasca = $isPascasarjanaView ?? $program['is_pascasarjana'];
    $parentLabel = $isPasca ? 'Pascasarjana' : 'Program Studi';
    $parentHref = $isPasca ? route('pascasarjana.index') : route('prodi.index');
    $jenjangText = match ($program['jenjang']) {
        'D4' => 'D4 • Sarjana Terapan',
        'S1' => 'S1 • Sarjana',
        'S2' => 'S2 • Magister',
        'S3' => 'S3 • Doktor',
        default => $program['jenjang'],
    };
@endphp

<x-layouts.app :title="$program['nama']">
    <x-page-header
        :title="$program['nama']"
        :subtitle="$program['deskripsi']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => $parentLabel, 'href' => $parentHref],
            ['label' => $program['nama']],
        ]"
    >
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <x-badge variant="glass">{{ $jenjangText }}</x-badge>
            <x-badge variant="glass">Akreditasi {{ $program['akreditasi'] }}</x-badge>
            <span class="font-mono text-mono-sm text-light-surface-container-high tabular-nums">
                Kode: {{ $program['kode'] }}@if (!empty($program['gelar'])) • Gelar: {{ $program['gelar'] }}@endif
            </span>
        </div>
    </x-page-header>

    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            {{-- Kolom Kiri: Data Prodi & Prospek Karier --}}
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                @if (!empty($program['gambar']))
                    <x-card variant="outlined" class="p-0 overflow-hidden">
                        <img src="{{ \App\Support\PortalMedia::url($program['gambar']) }}" alt="{{ $program['nama'] }}" onerror="this.style.display='none'" class="w-full h-48 object-cover">
                    </x-card>
                @endif
                <x-card variant="subtle">
                    <h2 class="font-title text-title-lg text-light-on-surface">Data Program Studi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div>
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Jenjang &amp; Gelar</dt>
                            <dd class="font-title text-title-md text-light-on-surface">
                                {{ $program['jenjang'] }}@if (!empty($program['gelar'])) ({{ $program['gelar'] }})@endif
                            </dd>
                        </div>
                        <div>
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Masa Studi</dt>
                            <dd class="font-title text-title-md text-light-on-surface tabular-nums">{{ $program['masa_studi'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Status Akreditasi</dt>
                            <dd class="font-title text-title-md text-success">{{ $program['akreditasi'] }} ({{ $program['sk'] }})</dd>
                        </div>
                        <div>
                            <dt class="font-body text-body-sm text-light-on-surface-variant">Fakultas Induk</dt>
                            <dd class="font-title text-title-md text-light-on-surface">{{ $program['faculty_nama'] }}</dd>
                        </div>
                    </dl>
                </x-card>

                <x-card variant="outlined">
                    <h2 class="font-title text-title-lg text-light-on-surface">Prospek Kerja &amp; Karier Lulusan</h2>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant list-disc pl-5">
                        @foreach ($program['prospek_karier'] as $karier)
                            <li>{{ $karier }}</li>
                        @endforeach
                    </ul>
                </x-card>
            </div>

            {{-- Kolom Kanan: Ringkasan Kurikulum --}}
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <x-card variant="outlined">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-light-on-surface">Ringkasan Kurikulum</h2>
                        <x-badge variant="publikasi">Kurikulum Berbasis OBE</x-badge>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        {{ $program['deskripsi'] }}
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md pt-gutter-xs">
                        @php
                            $stageLabels = $program['jenjang'] === 'S3'
                                ? ['Tahap 1 (Sem 1–2)', 'Tahap 2 (Sem 3–4)', 'Tahap 3 (Sem 5–6)']
                                : ($program['jenjang'] === 'S2'
                                    ? ['Fondasi (Sem 1)', 'Riset & Inti (Sem 2–3)', 'Tesis (Sem 4)']
                                    : ['Tahap Dasar (Sem 1–2)', 'Tahap Inti (Sem 3–5)', 'Konsentrasi (Sem 6–8)']);
                        @endphp
                        @foreach ($program['kurikulum'] as $idx => $tahap)
                            <div class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-light-secondary">{{ $stageLabels[$idx] ?? 'Tahap ' . ($idx + 1) }}</span>
                                <p class="font-body text-body-sm text-light-on-surface">{{ $tahap }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
                        @if ($program['faculty_slug'] !== 'interdisiplin')
                            <x-button variant="tertiary" :href="route('fakultas.show', $program['faculty_slug'])">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke {{ $program['faculty_nama'] }}</span>
                            </x-button>
                        @endif
                        <x-button variant="primary" :href="$parentHref">
                            <span>Lihat Semua {{ $parentLabel }}</span>
                        </x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="py-gutter-xl bg-light-surface-container-low border-t border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Program Studi Lainnya di {{ $program['faculty_nama'] }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
                    @foreach ($related as $item)
                        <x-card variant="interactive" :href="route('prodi.show', $item['slug'])">
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center justify-between gap-gutter-xs">
                                    <x-badge :variant="in_array($item['jenjang'], ['S2', 'S3'], true) ? 'riset' : 'publikasi'">{{ $item['jenjang'] }}</x-badge>
                                    <x-badge variant="success">{{ $item['akreditasi'] }}</x-badge>
                                </div>
                                <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors">{{ $item['nama'] }}</h3>
                            </div>
                            <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between font-label text-label-sm text-light-secondary">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
