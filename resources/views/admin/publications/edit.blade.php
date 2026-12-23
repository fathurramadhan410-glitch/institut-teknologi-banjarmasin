<x-admin.layouts.app title="Edit Riset & Publikasi">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-1">
            <a href="{{ route('admin.publications.index') }}" class="inline-flex items-center gap-1.5 w-fit font-label text-label-md text-light-secondary hover:text-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke daftar</span>
            </a>
            <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.08em] pt-1">Modul Admin</p>
            <h1 class="font-headline text-headline-md text-[#0F2942]">Edit Riset &amp; Publikasi</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Perbarui data riset/publikasi: <span class="font-semibold text-light-on-surface">{{ $publication->judul }}</span></p>
        </div>

        <form method="POST" action="{{ route('admin.publications.update', $publication) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.publications._form')
        </form>
    </div>
</x-admin.layouts.app>
