<x-admin.layouts.app title="Manajemen Pengguna">
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between mb-gutter-lg">
        <div>
            <p class="font-label text-label-sm uppercase tracking-[0.18em] text-light-secondary mb-2">Administrator</p>
            <h1 class="font-headline text-headline-md text-[#0F2942]">Manajemen Pengguna</h1>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant max-w-2xl">Kelola akun admin dan editor portal ITB Banjarmasin.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F2942] px-5 py-3 font-label text-label-lg text-white hover:bg-[#163A5C] transition-colors shrink-0">
            <span class="material-symbols-outlined text-[1.25rem]" aria-hidden="true">person_add</span>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-light-outline-variant/20 shadow-ambient mb-gutter-md">
        <form method="GET" action="{{ route('admin.users.index') }}" class="p-gutter-md grid grid-cols-1 md:grid-cols-[1fr_220px_auto] gap-gutter-sm items-end">
            <div>
                <label for="q" class="block font-label text-label-md text-light-on-surface mb-1.5">Cari pengguna</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Nama atau email..."
                    class="w-full rounded-lg border border-light-outline-variant bg-white px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10">
            </div>
            <div>
                <label for="role" class="block font-label text-label-md text-light-on-surface mb-1.5">Role</label>
                <select id="role" name="role" class="w-full rounded-lg border border-light-outline-variant bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10">
                    <option value="">Semua role</option>
                    <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
                    <option value="editor" @selected($filters['role'] === 'editor')>Editor</option>
                </select>
            </div>
            <div class="flex gap-gutter-sm">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F2942] px-5 py-3 font-label text-label-lg text-white hover:bg-[#163A5C] transition-colors">Filter</button>
                @if($filters['q'] !== '' || $filters['role'] !== '')
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg border border-light-outline-variant px-5 py-3 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low transition-colors">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-light-outline-variant/20 shadow-ambient overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant/20">
                    <tr>
                        <th class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Email</th>
                        <th class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Role</th>
                        <th class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Dibuat</th>
                        <th class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant/15">
                    @forelse($users as $item)
                        <tr class="align-top">
                            <td class="px-gutter-md py-4 font-body text-body-md text-light-on-surface">
                                <div class="font-label text-label-lg text-[#0F2942]">{{ $item->name }}</div>
                                @if(auth()->id() === $item->id)
                                    <span class="mt-1 inline-flex rounded-full bg-[#0F2942]/10 px-2.5 py-1 font-label text-[11px] text-[#0F2942]">Akun Anda</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-4 font-body text-body-md text-light-on-surface-variant">{{ $item->email }}</td>
                            <td class="px-gutter-md py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-sm {{ $item->role === 'admin' ? 'bg-[#0F2942]/10 text-[#0F2942]' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">{{ ucfirst($item->role) }}</span>
                            </td>
                            <td class="px-gutter-md py-4 font-mono text-label-md text-light-on-surface-variant">{{ $item->created_at?->format('d M Y') }}</td>
                            <td class="px-gutter-md py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="inline-flex items-center justify-center rounded-lg border border-light-outline-variant px-3 py-2 font-label text-label-md text-[#0F2942] hover:bg-light-surface-container-low transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 px-3 py-2 font-label text-label-md text-red-700 hover:bg-red-50 transition-colors">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada pengguna yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-gutter-md py-gutter-md border-t border-light-outline-variant/15">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin.layouts.app>
