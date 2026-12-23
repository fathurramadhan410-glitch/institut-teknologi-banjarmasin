@props([
    'variant' => 'primary', // primary | secondary | tertiary | white | icon
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $base = match ($variant) {
        'secondary' => 'inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-lg bg-light-primary text-light-on-primary hover:bg-light-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-biru-aksen transition-colors duration-150 font-label text-label-lg',
        'tertiary' => 'inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-lg border border-light-outline-variant bg-light-surface text-light-primary hover:border-biru-aksen hover:text-light-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-biru-aksen transition-colors duration-150 font-label text-label-lg',
        'white' => 'inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-lg bg-putih-bersih text-navy-utama hover:bg-light-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-putih-bersih transition-colors duration-150 font-label text-label-lg',
        'icon' => 'inline-flex items-center justify-center w-10 h-10 rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-2 focus-visible:outline-biru-aksen transition-colors duration-150',
        default => 'inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-lg bg-light-secondary text-light-on-secondary hover:bg-light-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-biru-aksen transition-colors duration-150 font-label text-label-lg',
    };
    $disabledClasses = $disabled ? ' opacity-50 pointer-events-none cursor-not-allowed' : '';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base . $disabledClasses]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $base . $disabledClasses]) }}>
        {{ $slot }}
    </button>
@endif
