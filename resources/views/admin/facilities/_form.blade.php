@php $isEdit = $facility->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Nama <span class="text-red-600">*</span></label><input name="nama" type="text" required value="{{ old('nama', $facility->nama) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('nama')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Slug (opsional)</label><input name="slug" type="text" placeholder="otomatis-dari-nama" value="{{ old('slug', $facility->slug) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Kategori</label><input name="kategori" type="text" value="{{ old('kategori', $facility->kategori) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('kategori')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Deskripsi</label><textarea name="deskripsi" rows="5" class="w-full rounded-lg border border-light-outline-variant px-4 py-3">{{ old('deskripsi', $facility->deskripsi) }}</textarea> @error('deskripsi')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  @include('admin.partials._image-field', ['model' => $facility, 'column' => 'gambar', 'field' => 'gambar_file', 'label' => 'Gambar Fasilitas'])
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.facilities.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
