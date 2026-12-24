<x-layouts.app title="Sekolah Pascasarjana">
    <x-page-header
        title="Sekolah Pascasarjana (Magister & Doktor)"
        subtitle="Pendidikan riset tingkat lanjut yang mengintegrasikan program magister dan doktor dari 5 fakultas bersama program lintas disiplin unggulan di Sekolah Interdisiplin ITB Banjarmasin."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Sekolah Pascasarjana'],
        ]"
    />

    {{-- Sambutan Direktur Sekolah Pascasarjana & 3 Kartu Statistik --}}
    <section class="py-gutter-xl lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-sm mx-auto lg:max-w-none">
                    <img src="{{ asset('images/direktur_pascasarjana.jpg') }}" alt="Prof. Dr. Ir. H. Ahmad Fauzi, M.Sc., Ph.D." class="w-full h-80 lg:h-96 object-cover object-top">
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary">Sambutan Direktur Sekolah Pascasarjana</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface text-balance">
                        Membangun Kepemimpinan Riset &amp; Inovasi Berdampak
                    </h2>
                    <blockquote class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        &ldquo;Sekolah Pascasarjana ITB Banjarmasin hadir sebagai inkubator peneliti, inovator industri, dan pemimpin kebijakan. Melalui kolaborasi erat antara 5 fakultas dan Sekolah Interdisiplin, kami mendorong riset doktoral dan magister yang menjawab tantangan nyata transformasi energi, teknologi digital, dan pengelolaan lahan basah.&rdquo;
                    </blockquote>
                    <div class="flex flex-col pt-gutter-xs">
                        <span class="font-title text-title-lg text-light-on-surface">Prof. Dr. Ir. H. Ahmad Fauzi, M.Sc., Ph.D.</span>
                        <span class="font-body text-body-md text-light-secondary font-medium">Direktur Sekolah Pascasarjana</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Merangkap jabatan sebagai Direktur Sekolah Interdisipliner</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                    <div class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
                        <span class="font-label text-label-md text-light-on-surface-variant">Program Magister (S2)</span>
                        <p class="font-display text-headline-lg text-light-primary tabular-nums">{{ $stats['s2'] }}</p>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stats['s2_fak'] }} Fakultas + {{ $stats['s2_int'] }} Interdisiplin</span>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
                        <span class="font-label text-label-md text-light-on-surface-variant">Program Doktor (S3)</span>
                        <p class="font-display text-headline-lg text-light-primary tabular-nums">{{ $stats['s3'] }}</p>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stats['s3_fak'] }} Fakultas + {{ $stats['s3_int'] }} Interdisiplin</span>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-primary-container border border-light-outline-variant flex flex-col gap-1">
                        <span class="font-label text-label-md text-light-primary">Total Program Studi</span>
                        <p class="font-display text-headline-lg text-light-primary tabular-nums">{{ $stats['total'] }}</p>
                        <span class="font-body text-body-sm text-light-on-primary-container">5 Fakultas + Sekolah Interdisiplin</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Panel Filter (3 Kontrol Sejajar) & Daftar Lengkap 29 Program (Alpine.js) --}}
    <section
        x-data="{
            fakultas: 'all',
            jenjang: null,
            onlyInterdisiplin: false,
            groups: {{ Js::from($groups) }},
            onFakultasChange() {
                this.onlyInterdisiplin = false;
            },
            toggleJenjang(j) {
                this.jenjang = this.jenjang === j ? null : j;
            },
            toggleInterdisiplin() {
                this.onlyInterdisiplin = !this.onlyInterdisiplin;
                if (this.onlyInterdisiplin) this.fakultas = 'all';
            },
            get filteredGroups() {
                return this.groups
                    .filter(g => {
                        if (this.onlyInterdisiplin) return g.id === 'interdisiplin';
                        if (this.fakultas !== 'all') return g.id === this.fakultas;
                        return true;
                    })
                    .map(g => {
                        const items = g.items.filter(item => !this.jenjang || item.jenjang === this.jenjang);
                        return { ...g, items };
                    })
                    .filter(g => g.items.length > 0);
            },
            get totalShown() {
                return this.filteredGroups.reduce((sum, g) => sum + g.items.length, 0);
            }
        }"
        class="py-gutter-xl lg:py-section bg-light-surface-container-low"
    >
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Katalog Program Pascasarjana</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface">
                        Daftar Lengkap {{ $stats['total'] }} Program S2 &amp; S3
                    </h2>
                </div>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" x-text="`Menampilkan ${totalShown} Program Studi`">
                    Menampilkan {{ $stats['total'] }} Program Studi
                </span>
            </div>

            {{-- 3 Kontrol Sejajar Dalam Satu Baris --}}
            <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-xs">
                        <label for="pasca-filter-fakultas" class="font-label text-label-md text-light-on-surface">Fakultas</label>
                        <select
                            id="pasca-filter-fakultas"
                            x-model="fakultas"
                            @change="onFakultasChange()"
                            class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen"
                        >
                            <option value="all">Semua Fakultas</option>
                            @foreach ($faculties as $faculty)
                                @if (preg_match('/pascasarjana|interdisiplin/i', (string) ($faculty['nama'] ?? ''))) @continue @endif
                                <option value="{{ $faculty['slug'] }}">{{ $faculty['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Jenjang</span>
                        <div class="grid grid-cols-2 gap-gutter-xs" role="group" aria-label="Filter Jenjang Pascasarjana">
                            <button
                                type="button"
                                @click="toggleJenjang('S2')"
                                :aria-pressed="(jenjang === 'S2').toString()"
                                :class="jenjang === 'S2' ? 'bg-light-secondary text-light-on-secondary border-light-secondary' : 'bg-light-surface-container text-light-on-surface border-light-outline-variant hover:border-biru-aksen'"
                                class="px-3 py-2.5 rounded-lg border font-label text-label-sm sm:text-label-md transition-colors"
                            >
                                Magister (S2)
                            </button>
                            <button
                                type="button"
                                @click="toggleJenjang('S3')"
                                :aria-pressed="(jenjang === 'S3').toString()"
                                :class="jenjang === 'S3' ? 'bg-light-secondary text-light-on-secondary border-light-secondary' : 'bg-light-surface-container text-light-on-surface border-light-outline-variant hover:border-biru-aksen'"
                                class="px-3 py-2.5 rounded-lg border font-label text-label-sm sm:text-label-md transition-colors"
                            >
                                Doktor (S3)
                            </button>
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Program Lintas Jurusan</span>
                        <button
                            type="button"
                            @click="toggleInterdisiplin()"
                            :aria-pressed="onlyInterdisiplin.toString()"
                            :class="onlyInterdisiplin ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container text-light-primary border-light-outline-variant hover:border-biru-aksen'"
                            class="w-full inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 rounded-lg border font-label text-label-md transition-colors"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">hub</span>
                            <span>Sekolah Interdisiplin</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Render Grup Program Studi --}}
            <div class="flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                <template x-for="(group, gIdx) in filteredGroups" :key="group.id">
                    <div class="flex flex-col gap-gutter-md">
                        <template x-if="gIdx === 0 || filteredGroups[gIdx - 1].kelompok !== group.kelompok">
                            <div class="pt-gutter-xs border-b border-light-outline-variant pb-gutter-xs">
                                <span class="font-label text-label-lg text-light-primary" x-text="group.kelompok"></span>
                            </div>
                        </template>

                        <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-lg">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                                <h3 class="font-headline text-headline-sm text-light-on-surface" x-text="group.title"></h3>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" x-text="`${group.items.length} Program`"></span>
                            </div>

                            <template x-if="group.items.some(i => i.jenjang === 'S2')">
                                <div class="flex flex-col gap-gutter-sm">
                                    <span class="font-label text-label-md text-light-secondary">Program Magister (S2)</span>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                                        <template x-for="item in group.items.filter(i => i.jenjang === 'S2')" :key="item.slug">
                                            <a
                                                :href="`{{ url('/pascasarjana') }}/${item.slug}`"
                                                class="group h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors"
                                            >
                                                <div class="flex flex-col gap-gutter-sm">
                                                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                                        <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm" x-text="`${item.jenjang}${item.gelar ? ' • ' + item.gelar : ''}`"></span>
                                                        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-success border border-light-outline-variant font-label text-label-sm" x-text="`Akreditasi ${item.akreditasi}`"></span>
                                                    </div>
                                                    <h4 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors" x-text="item.nama"></h4>
                                                </div>
                                                <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between font-label text-label-sm text-light-secondary">
                                                    <span>Lihat Detail Prodi</span>
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <template x-if="group.items.some(i => i.jenjang === 'S3')">
                                <div class="flex flex-col gap-gutter-sm">
                                    <span class="font-label text-label-md text-light-primary">Program Doktor (S3)</span>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                                        <template x-for="item in group.items.filter(i => i.jenjang === 'S3')" :key="item.slug">
                                            <a
                                                :href="`{{ url('/pascasarjana') }}/${item.slug}`"
                                                class="group h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors"
                                            >
                                                <div class="flex flex-col gap-gutter-sm">
                                                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                                        <span class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-primary font-label text-label-sm" x-text="`${item.jenjang}${item.gelar ? ' • ' + item.gelar : ''}`"></span>
                                                        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-success border border-light-outline-variant font-label text-label-sm" x-text="`Akreditasi ${item.akreditasi}`"></span>
                                                    </div>
                                                    <h4 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors" x-text="item.nama"></h4>
                                                </div>
                                                <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between font-label text-label-sm text-light-secondary">
                                                    <span>Lihat Detail Prodi</span>
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</x-layouts.app>
