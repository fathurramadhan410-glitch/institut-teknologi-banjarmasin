@php $isEdit = $page->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Key <span class="text-red-600">*</span></label><input name="key" type="text" required value="{{ old('key', $page->key) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('key')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Slug (opsional)</label><input name="slug" type="text" placeholder="otomatis-dari-key" value="{{ old('slug', $page->slug) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Judul <span class="text-red-600">*</span></label><input name="judul" type="text" required value="{{ old('judul', $page->judul) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('judul')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Isi</label><textarea name="isi" rows="5" class="w-full rounded-lg border border-light-outline-variant px-4 py-3">{{ old('isi', $page->isi) }}</textarea> @error('isi')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  @include('admin.partials._image-field', ['model' => $page, 'column' => 'gambar', 'field' => 'gambar_file', 'label' => 'Gambar Halaman'])
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.pages.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
