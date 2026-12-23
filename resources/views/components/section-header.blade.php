@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'linkHref' => null,
    'linkLabel' => null,
    'linkIcon' => 'arrow_forward',
])

<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs max-w-2xl">
        @if ($eyebrow)
            <span class="font-label text-label-md text-light-secondary">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
            {{ $title }}
        </h2>
        @if ($description)
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $description }}
            </p>
        @endif
    </div>
    @if ($linkHref && $linkLabel)
        <a href="{{ $linkHref }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors whitespace-nowrap">
            <span>{{ $linkLabel }}</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $linkIcon }}</span>
        </a>
    @endif
</div>
