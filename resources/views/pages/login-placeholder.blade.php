<x-layouts.app title="Login Admin">
    <section class="py-section bg-light-surface-container-low flex-1 flex items-center">
        <div class="max-w-md w-full mx-auto px-gutter-md">
            <x-card variant="elevated" class="p-gutter-lg sm:p-gutter-xl">
                <div class="flex flex-col items-center text-center gap-gutter-sm">
                    <div class="w-12 h-12 rounded-lg bg-light-primary text-light-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <h1 class="font-headline text-headline-sm text-light-on-surface">Portal Admin &amp; Editor</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Autentikasi panel admin berbasis role (Admin &amp; Editor) akan dihubungkan pada tahap pengembangan backend berikutnya.
                    </p>
                </div>

                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                    <x-button variant="secondary" :href="route('home')" class="w-full">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda</span>
                    </x-button>
                </div>
            </x-card>
        </div>
    </section>
</x-layouts.app>
