<x-admin.layouts.app title="Edit Pengguna">
    <div class="mb-gutter-lg">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-[#0F2942] hover:text-[#163A5C]">
            <span class="material-symbols-outlined text-[1.125rem]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar pengguna</span>
        </a>
        <h1 class="mt-4 font-headline text-headline-md text-[#0F2942]">Edit Pengguna</h1>
        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Perbarui data akun {{ $user->name }}.</p>
    </div>

    <div class="bg-white rounded-xl border border-light-outline-variant/20 shadow-ambient p-gutter-md sm:p-gutter-lg max-w-4xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-gutter-md">
            @method('PUT')
            @include('admin.users._form')
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant/15">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg border border-light-outline-variant px-5 py-3 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low transition-colors">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#0F2942] px-5 py-3 font-label text-label-lg text-white hover:bg-[#163A5C] transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
