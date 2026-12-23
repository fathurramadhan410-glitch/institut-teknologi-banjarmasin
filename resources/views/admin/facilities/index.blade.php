<x-admin.layouts.app title="Fasilitas">
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6"><div><p class="font-label text-label-sm uppercase tracking-[0.18em] text-light-secondary mb-2">Administrasi</p><h1 class="font-headline text-headline-md text-[#0F2942]">Fasilitas</h1></div><a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">Tambah</a></div>
  <div class="bg-white rounded-xl border border-light-outline-variant/20 overflow-hidden"><div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left"><thead class="bg-light-surface-container-low border-b"><tr><th class="px-4 py-3 font-label text-label-md">Nama</th><th class="px-4 py-3 font-label text-label-md">Kategori</th><th class="px-4 py-3 font-label text-label-md">Deskripsi</th><th class="px-4 py-3 font-label text-label-md text-right">Aksi</th></tr></thead><tbody class="divide-y">
  @forelse($facilities as $item)
    <tr><td class="px-4 py-3 font-body text-body-md">{{ $item->nama ?? '-' }}</td><td class="px-4 py-3 font-body text-body-md">{{ $item->kategori ?? '-' }}</td><td class="px-4 py-3 font-body text-body-md">{{ $item->deskripsi ?? '-' }}</td><td class="px-4 py-3"><div class="flex justify-end gap-2"><a href="{{ route('admin.facilities.edit',$item) }}" class="px-3 py-2 rounded-lg border border-light-outline-variant font-label">Edit</a><form method="POST" action="{{ route('admin.facilities.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="px-3 py-2 rounded-lg border border-red-200 text-red-700 font-label">Hapus</button></form></div></td></tr>
  @empty
    <tr><td colspan="4" class="px-4 py-8 text-center text-light-on-surface-variant">Belum ada data.</td></tr>
  @endforelse
  </tbody></table></div>@if($facilities->hasPages())<div class="p-4 border-t">{{ $facilities->links() }}</div>@endif</div>
</x-admin.layouts.app>
