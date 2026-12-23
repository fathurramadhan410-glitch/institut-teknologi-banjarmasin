@props([
    'variant' => 'status', // status | primary | success | warning | numeric | neutral | dot
])

@php
    $classes = match ($variant) {
        'status', 'riset' => 'inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm whitespace-nowrap',
        'primary', 'publikasi' => 'inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm whitespace-nowrap',
        'success' => 'inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container text-success border border-light-outline-variant font-label text-label-sm whitespace-nowrap',
        'warning' => 'inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-warning border border-amber-200 font-label text-label-sm whitespace-nowrap',
        'numeric' => 'inline-flex items-center justify-center min-w-6 px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-sm tabular-nums whitespace-nowrap',
        'glass' => 'inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full bg-putih-bersih/15 border border-putih-bersih/20 text-putih-bersih font-label text-label-sm whitespace-nowrap',
        'dot' => 'inline-block w-2.5 h-2.5 rounded-full bg-biru-aksen shrink-0',
        default => 'inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm whitespace-nowrap',
    };
@endphp

@if ($variant === 'dot')
    <span role="status" {{ $attributes->merge(['class' => $classes]) }}></span>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
@endif
