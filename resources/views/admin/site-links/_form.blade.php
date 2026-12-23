@php $isEdit = $link->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Label <span class="text-red-600">*</span></label><input name="label" type="text" required value="{{ old('label', $link->label) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('label')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">URL <span class="text-red-600">*</span></label><input name="url" type="text" required value="{{ old('url', $link->url) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('url')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Kelompok</label><input name="kelompok" type="text" value="{{ old('kelompok', $link->kelompok) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('kelompok')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Urutan</label><input name="urutan" type="number" value="{{ old('urutan', $link->urutan) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('urutan')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.site-links.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
