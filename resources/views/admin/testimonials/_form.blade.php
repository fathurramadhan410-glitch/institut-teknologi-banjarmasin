@php $isEdit = $testimonial->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Nama <span class="text-red-600">*</span></label><input name="nama" type="text" required value="{{ old('nama', $testimonial->nama) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('nama')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Peran</label><input name="peran" type="text" value="{{ old('peran', $testimonial->peran) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('peran')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Isi <span class="text-red-600">*</span></label><textarea name="isi" rows="5" required class="w-full rounded-lg border border-light-outline-variant px-4 py-3">{{ old('isi', $testimonial->isi) }}</textarea> @error('isi')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Foto (path/url)</label><input name="foto" type="text" value="{{ old('foto', $testimonial->foto) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('foto')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.testimonials.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
