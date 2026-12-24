@php
    $sizeClass = $sizeClass ?? 'w-full h-44';
    $visualUrl = \App\Support\PortalMedia::url($faculty['visual'] ?? null);
@endphp
@if ($visualUrl !== '')
    <div class="relative {{ $sizeClass }} bg-light-surface-container-low border-b border-light-outline-variant overflow-hidden">
        <img src="{{ $visualUrl }}" alt="Logo / Gambar {{ $faculty['nama'] }}" class="w-full h-full object-contain p-4">
    </div>
@else
    <div class="relative {{ $sizeClass }} bg-light-primary-container/40 border-b border-light-outline-variant flex items-center justify-center overflow-hidden" role="img" aria-label="Ikon {{ $faculty['short'] ?? $faculty['nama'] }}">
        <svg viewBox="0 0 64 64" class="w-20 h-20 text-light-primary" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            @switch($faculty['slug'] ?? '')
                @case('ft')
                    <path d="M8 48h48M12 48l9-22 11 22 11-22 9 22" />
                    <path d="M21 26h22M32 26v22" />
                    @break
                @case('fti')
                    <rect x="18" y="18" width="28" height="28" rx="3" />
                    <rect x="25" y="25" width="14" height="14" rx="1" />
                    <path d="M24 11v7M32 11v7M40 11v7M24 46v7M32 46v7M40 46v7M11 24h7M11 32h7M11 40h7M46 24h7M46 32h7M46 40h7" />
                    @break
                @case('feb')
                    <path d="M10 50h44M17 50V36M27 50V28M37 50V32M47 50V20" />
                    <path d="M14 24l10-8 9 5 15-11" />
                    <path d="M40 10h8v8" />
                    @break
                @case('fpp')
                    <path d="M8 50l16-24 10 14 7-9 15 19H8Z" />
                    <path d="M32 50V18M26 24h12M28 32h8M30 40h4" />
                    @break
                @case('fmipa')
                    <circle cx="32" cy="32" r="3.5" />
                    <ellipse cx="32" cy="32" rx="22" ry="9" />
                    <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(60 32 32)" />
                    <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(120 32 32)" />
                    @break
                @default
                    <path d="M32 10L10 22l22 12 22-12L32 10Z" />
                    <path d="M18 29v12c0 5 28 5 28 0V29" />
                    <path d="M54 22v16" />
            @endswitch
        </svg>
    </div>
@endif
