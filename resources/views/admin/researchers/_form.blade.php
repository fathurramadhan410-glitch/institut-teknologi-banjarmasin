@php $isEdit = $researcher->exists; @endphp
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div><label class="block font-label text-label-md mb-1.5">Nama <span class="text-red-600">*</span></label><input name="nama" type="text" required value="{{ old('nama', $researcher->nama) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('nama')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">NIDN <span class="text-red-600">*</span></label><input name="nidn" type="text" required value="{{ old('nidn', $researcher->nidn) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('nidn')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Slug (opsional)</label><input name="slug" type="text" placeholder="otomatis-dari-nama" value="{{ old('slug', $researcher->slug) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Jabatan</label><input name="jabatan" type="text" value="{{ old('jabatan', $researcher->jabatan) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('jabatan')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Email</label><input name="email" type="email" value="{{ old('email', $researcher->email) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label for="faculty_id" class="block font-label text-label-md mb-1.5">Fakultas / Unit</label><select id="faculty_id" name="faculty_id" class="w-full rounded-lg border border-light-outline-variant bg-white px-4 py-3"><option value="">— Pilih Fakultas / Unit —</option>@foreach ($faculties ?? [] as $faculty)<option value="{{ $faculty->id }}" @selected((string) old('faculty_id', $researcher->faculty_id) === (string) $faculty->id)>{{ $faculty->nama }}</option>@endforeach</select> @error('faculty_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div><label class="block font-label text-label-md mb-1.5">Bidang Keahlian</label><input name="bidang_keahlian" type="text" value="{{ old('bidang_keahlian', $researcher->bidang_keahlian) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3"> @error('bidang_keahlian')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
  <div class="md:col-span-2">
    <label class="block font-label text-label-md mb-1.5">Foto Profil</label>
    @if ($researcher->foto)
      <div class="mb-3 flex items-center gap-3">
        <img src="{{ \App\Support\PortalMedia::url($researcher->foto, 'images/rektor_portrait.jpg') }}" alt="Foto {{ $researcher->nama }}" onerror="this.style.display='none'" class="w-16 h-16 rounded-lg object-cover border border-light-outline-variant bg-light-surface-container-low">
        <span class="font-body text-body-sm text-light-on-surface-variant break-all">{{ $researcher->foto }}</span>
      </div>
    @endif
    <input name="foto_file" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-light-outline-variant px-4 py-3 file:mr-3 file:rounded-md file:border-0 file:bg-[#0F2942] file:px-3 file:py-1.5 file:text-white file:font-label">
    <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">JPG, PNG, atau WebP maks. 10 MB. Kosongkan jika tidak mengganti foto.</p>
    @error('foto_file')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    @error('foto')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    <div class="mt-3">
      <label for="foto" class="block font-label text-label-sm text-light-on-surface-variant mb-1">Atau path/url gambar</label>
      <input id="foto" name="foto" type="text" value="{{ old('foto', $researcher->foto) }}" class="w-full rounded-lg border border-light-outline-variant px-4 py-3">
    </div>
  </div>
</div>
<div class="mt-6 flex gap-3 justify-end"><a href="{{ route('admin.researchers.index') }}" class="px-5 py-3 rounded-lg border border-light-outline-variant font-label">Batal</a><button class="px-5 py-3 rounded-lg bg-[#0F2942] text-white font-label">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
