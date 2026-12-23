@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'hint' => null,
    'icon' => null,
    'id' => null,
])

@php
    $inputId = $id ?? $name;
@endphp

<div class="flex flex-col gap-gutter-xs min-w-0">
    @if ($label)
        <label for="{{ $inputId }}" class="font-label text-label-md text-light-on-surface">{{ $label }}</label>
    @endif
    <div class="relative flex items-center">
        @if ($icon)
            <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 pointer-events-none" aria-hidden="true">{{ $icon }}</span>
        @endif
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if ($hint) aria-describedby="{{ $inputId }}-hint" @endif
            {{ $attributes->merge([
                'class' => 'w-full ' . ($icon ? 'pl-10 pr-3.5' : 'px-3.5') . ' py-2.5 rounded-lg border border-light-outline-variant bg-light-surface font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-biru-aksen focus:ring-1 focus:ring-biru-aksen transition-colors',
            ]) }}
        >
    </div>
    @if ($hint)
        <span id="{{ $inputId }}-hint" class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
    @endif
</div>
