<x-layouts.app title="Fasilitas Kampus">
    <x-page-header
        title="Fasilitas Kampus ITB Banjarmasin"
        subtitle="Infrastruktur modern berupa laboratorium komputasi cerdas, bengkel rekayasa, perpustakaan digital, auditorium seminar, dan ruang kolaborasi mahasiswa."
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section
        x-data="{ activeCategory: 'all' }"
        class="py-gutter-xl lg:py-section bg-light-surface-container-low"
    >
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-center gap-gutter-xs sm:gap-gutter-sm" role="group" aria-label="Filter Kategori Fasilitas">
                <button
                    type="button"
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-light-secondary text-light-on-secondary border-light-secondary' : 'bg-light-surface text-light-on-surface border-light-outline-variant hover:border-biru-aksen'"
                    class="px-4 py-2 rounded-lg border font-label text-label-md transition-colors"
                >
                    Semua Fasilitas
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        @click="activeCategory = {{ Js::from($category) }}"
                        :class="activeCategory === {{ Js::from($category) }} ? 'bg-light-secondary text-light-on-secondary border-light-secondary' : 'bg-light-surface text-light-on-surface border-light-outline-variant hover:border-biru-aksen'"
                        class="px-4 py-2 rounded-lg border font-label text-label-md transition-colors"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article
                        x-show="activeCategory === 'all' || activeCategory === {{ Js::from($facility['kategori']) }}"
                        x-transition
                        class="rounded-md overflow-hidden bg-light-surface border border-light-outline-variant flex flex-col"
                    >
                        <img src="{{ \App\Support\PortalMedia::url($facility['gambar'], 'images/fasilitas_lab_ai.jpg') }}" alt="{{ $facility['nama'] }}" class="w-full h-56 object-cover">
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
                            <div class="mb-1">
                                <x-badge variant="publikasi">{{ $facility['kategori'] }}</x-badge>
                            </div>
                            <h2 class="font-title text-title-lg text-light-on-surface">{{ $facility['nama'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['deskripsi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
