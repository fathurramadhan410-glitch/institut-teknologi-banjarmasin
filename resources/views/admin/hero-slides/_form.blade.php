@php $isEdit = $slide->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Judul <span class="text-red-600">*</span></label><input name="judul" type="text" required value="{{ old('judul', $slide->judul) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('judul')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Subjudul</label><input name="subjudul" type="text" value="{{ old('subjudul', $slide->subjudul) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('subjudul')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  @include('admin.partials._image-field', ['model' => $slide, 'column' => 'gambar', 'field' => 'gambar_file', 'label' => 'Gambar Hero Slide'])
  <div><label class="block font-label text-label-md mb-1.5">Tautan</label><input name="tautan" type="text" value="{{ old('tautan', $slide->tautan) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('tautan')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Urutan</label><input name="urutan" type="number" value="{{ old('urutan', $slide->urutan) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('urutan')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Aktif</label><label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active)) class="h-4 w-4"> Aktif</label> @error('is_active')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.hero-slides.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
