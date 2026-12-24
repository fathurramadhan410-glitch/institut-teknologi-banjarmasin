<x-layouts.app :title="$post['judul']">
    <x-page-header
        :title="$post['judul']"
        :subtitle="$post['ringkasan']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'href' => route('home')],
            ['label' => 'Berita dan Pengumuman', 'href' => route('berita.index')],
            ['label' => ucfirst($post['tipe']), 'href' => route('berita.index', ['tipe' => $post['tipe']])],
        ]"
    >
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <x-badge variant="glass">{{ ucfirst($post['tipe']) }}</x-badge>
            <span class="font-body text-body-sm text-light-surface-container-high tabular-nums">
                Diterbitkan {{ \Illuminate\Support\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('d F Y') }}
            </span>
        </div>
    </x-page-header>

    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg">
                @php($gambarUrl = \App\Support\PortalMedia::url($post['gambar']))
                @if ($gambarUrl !== '')
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant">
                        <img src="{{ $gambarUrl }}" alt="{{ $post['judul'] }}" class="w-full max-h-[460px] object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface leading-relaxed max-w-prose">
                    @foreach (preg_split('/\R{2,}/', trim($post['isi'])) as $paragraph)
                        <p class="text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <x-button variant="tertiary" :href="route('berita.index', ['tipe' => $post['tipe']])">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar {{ ucfirst($post['tipe']) }}</span>
                    </x-button>
                </div>
            </article>

            @if ($related->isNotEmpty())
                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <h2 class="font-title text-title-lg text-light-on-surface">{{ ucfirst($post['tipe']) }} Lainnya</h2>
                    <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ route('berita.show', $item['slug']) }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface transition-colors">
                                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                    {{ \Illuminate\Support\Carbon::parse($item['published_at'])->locale('id')->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="font-title text-title-md text-light-on-surface text-balance">{{ $item['judul'] }}</h3>
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </section>
</x-layouts.app>
