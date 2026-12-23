<x-admin.layouts.app title="Dosen & Peneliti">
  <div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md">
      <div>
        <p class="font-label text-label-sm uppercase tracking-[0.18em] text-light-secondary mb-2">Administrasi</p>
        <h1 class="font-headline text-headline-md text-[#0F2942]">Dosen &amp; Peneliti</h1>
      </div>
      <a href="{{ route('admin.researchers.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label w-full sm:w-auto">Tambah</a>
    </div>

    <form method="GET" action="{{ route('admin.researchers.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-sm p-gutter-md rounded-xl bg-white border border-light-outline-variant">
      <div class="sm:col-span-9">
        <label for="q" class="block font-label text-label-sm text-light-on-surface mb-1.5">Cari nama / NIDN / bidang keahlian</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Contoh: Bambang, 1102036901..." class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
      </div>
      <div class="sm:col-span-3 flex items-end">
        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2.5 rounded-lg border border-[#0F2942] text-[#0F2942] font-label text-label-md hover:bg-[#0F2942]/5">Cari</button>
      </div>
    </form>

    <div class="bg-white rounded-xl border border-light-outline-variant overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left border-collapse">
          <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
            <tr>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">NIDN</th>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jabatan</th>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Fakultas / Unit</th>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Bidang Keahlian</th>
              <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/70">
            @forelse($researchers as $item)
              <tr class="align-top hover:bg-light-surface-container-low/60">
                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $item->nama ?? '-' }}</td>
                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $item->nidn ?? '-' }}</td>
                <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $item->jabatan ?? '-' }}</td>
                <td class="px-4 py-3 font-body text-body-sm text-light-on-surface">{{ $item->faculty?->nama ?? '-' }}</td>
                <td class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $item->bidang_keahlian ?? '-' }}</td>
                <td class="px-4 py-3">
                  <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('admin.researchers.edit', $item) }}" class="px-3 py-2 rounded-lg border border-light-outline-variant font-label text-label-md text-[#0F2942]">Edit</a>
                    <form method="POST" action="{{ route('admin.researchers.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="px-3 py-2 rounded-lg border border-red-200 text-red-700 font-label text-label-md">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($researchers->hasPages())
        <div class="p-4 border-t border-light-outline-variant">{{ $researchers->links() }}</div>
      @endif
    </div>
  </div>
</x-admin.layouts.app>
