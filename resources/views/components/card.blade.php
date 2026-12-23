@props([
    'variant' => 'outlined', // elevated | outlined | action | interactive | subtle
    'href' => null,
])

@php
    $classes = match ($variant) {
        'elevated' => 'flex flex-col gap-gutter-md p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant shadow-sm',
        'action' => 'h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors duration-150',
        'interactive' => 'group h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-biru-aksen transition-colors duration-150',
        'subtle' => 'flex flex-col gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant',
        default => 'h-full flex flex-col gap-gutter-md p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <article {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </article>
@endif
