@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-navy-utama text-putih-bersih py-gutter-xl">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
        @if (!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-surface-container-high">
                @foreach ($breadcrumbs as $crumb)
                    @if (!$loop->first)
                        <span aria-hidden="true">/</span>
                    @endif
                    @if (!empty($crumb['href']) && !$loop->last)
                        <a href="{{ $crumb['href'] }}" class="hover:text-putih-bersih transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-putih-bersih font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex flex-col gap-gutter-sm max-w-3xl">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-putih-bersih text-balance">
                {{ $title }}
            </h1>
            @if ($subtitle)
                <p class="font-body text-body-md md:text-body-lg text-light-surface-container-high text-pretty">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if ($slot->isNotEmpty())
            <div class="pt-gutter-xs">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
