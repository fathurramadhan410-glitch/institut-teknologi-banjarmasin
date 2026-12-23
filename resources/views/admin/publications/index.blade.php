<x-admin.layouts.app :title="$title ?? 'Riset & Publikasi'">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-gutter-md">
            <div class="flex flex-col gap-1">
                <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.08em]">Modul Admin</p>
                <h1 class="font-headline text-headline-md text-[#0F2942]">Riset &amp; Publikasi</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Kelola data riset dan publikasi dosen yang tampil di portal publik.</p>
            </div>
            <a href="{{ route('admin.publications.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F2942] text-white font-label text-label-lg hover:bg-[#123B5C] transition-colors w-full md:w-auto">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Data</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.publications.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm md:gap-gutter-md p-gutter-md rounded-xl bg-white border border-light-outline-variant">
            <div class="md:col-span-6">
                <label for="q" class="block font-label text-label-sm text-light-on-surface mb-1.5">Cari judul / abstrak / dosen / NIDN</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-title-md text-light-outline" aria-hidden="true">search</span>
                    <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Contoh: IoT, Bambang Wijaya, 2026..." class="w-full rounded-lg border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                </div>
            </div>
            <div class="md:col-span-3">
                <label for="kategori" class="block font-label text-label-sm text-light-on-surface mb-1.5">Kategori</label>
                <select id="kategori" name="kategori" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                    <option value="">Semua Kategori</option>
                    <option value="riset" @selected($kategori === 'riset')>Riset</option>
                    <option value="publikasi" @selected($kategori === 'publikasi')>Publikasi</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="tahun" class="block font-label text-label-sm text-light-on-surface mb-1.5">Tahun</label>
                <select id="tahun" name="tahun" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" @selected((string) $tahun === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1 flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2.5 rounded-lg border border-[#0F2942] text-[#0F2942] font-label text-label-md hover:bg-[#0F2942]/5 transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    <span class="md:hidden ml-1.5">Filter</span>
                </button>
            </div>
        </form>

        <div class="flex items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-sm text-light-on-surface-variant">Total: <span class="font-semibold text-light-on-surface tabular-nums">{{ $publications->total() }}</span> data</p>
            @if($keyword !== '' || $kategori !== '' || $tahun !== '')
                <a href="{{ route('admin.publications.index') }}" class="font-label text-label-md text-light-secondary hover:text-light-primary">Reset filter</a>
            @endif
        </div>

        <div class="bg-white border border-light-outline-variant rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kategori</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tahun</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Dosen / Peneliti</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tautan</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/70">
                        @forelse ($publications as $item)
                            <tr class="align-top hover:bg-light-surface-container-low/60">
                                <td class="px-4 py-3">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-title text-title-sm text-light-on-surface">{{ $item->judul }}</p>
                                        <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($item->abstrak, 120) }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->kategori === 'riset' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($item->kategori) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $item->tahun }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-body text-body-sm text-light-on-surface">{{ $item->researcher?->nama ?? '-' }}</span>
                                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item->researcher?->nidn ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($item->tautan_eksternal)
                                        <a href="{{ $item->tautan_eksternal }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-label text-label-sm text-light-secondary hover:text-light-primary">
                                            <span>Buka</span>
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">open_in_new</span>
                                        </a>
                                    @else
                                        <span class="font-body text-body-sm text-light-outline">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.publications.edit', $item) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-light-outline-variant text-[#0F2942] hover:bg-light-surface-container-low" aria-label="Edit {{ $item->judul }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.publications.destroy', $item) }}" onsubmit="return confirm('Hapus data riset/publikasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-red-200 text-light-error hover:bg-red-50" aria-label="Hapus {{ $item->judul }}">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-headline-md text-light-outline" aria-hidden="true">folder_open</span>
                                        <p class="font-title text-title-md text-light-on-surface">Belum ada data riset/publikasi.</p>
                                        <p class="font-body text-body-sm text-light-on-surface-variant">Tambahkan data pertama agar tampil di halaman publik.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$publications" />
    </div>
</x-admin.layouts.app>
