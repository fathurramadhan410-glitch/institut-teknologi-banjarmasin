@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-sm">
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan
            <span class="font-medium text-light-on-surface">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-light-on-surface">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-medium text-light-on-surface">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface-container-low text-light-outline font-label text-label-md cursor-not-allowed">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface text-light-primary hover:border-biru-aksen hover:text-light-secondary font-label text-label-md transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            {{-- Page numbers --}}
            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center min-w-9 h-9 px-3 rounded-lg bg-light-primary text-light-on-primary font-mono text-mono-sm tabular-nums">
                        {{ $page }}
                    </span>
                @elseif ($page === 1 || $page === $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 1)
                    <a href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center min-w-9 h-9 px-3 rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:border-biru-aksen hover:text-light-secondary font-mono text-mono-sm tabular-nums transition-colors">
                        {{ $page }}
                    </a>
                @elseif ($page === 2 && $paginator->currentPage() > 3)
                    <span class="px-1 text-light-outline">…</span>
                @elseif ($page === $paginator->lastPage() - 1 && $paginator->currentPage() < $paginator->lastPage() - 2)
                    <span class="px-1 text-light-outline">…</span>
                @endif
            @endfor

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface text-light-primary hover:border-biru-aksen hover:text-light-secondary font-label text-label-md transition-colors">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface-container-low text-light-outline font-label text-label-md cursor-not-allowed">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
