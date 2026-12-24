@php
    $currentValue = $model->{$column} ?? null;
    $previewUrl = \App\Support\PortalMedia::url($currentValue);
    $hasPreview = $model->exists && $previewUrl !== '';
@endphp
<div class="md:col-span-2">
  <label class="block font-label text-label-md mb-1.5">{{ $label ?? 'Gambar' }}</label>
  @if ($hasPreview)
    <div class="mb-3 flex items-center gap-3">
      <img src="{{ $previewUrl }}" alt="Preview {{ $previewAlt ?? ($label ?? 'Gambar') }}" onerror="this.style.display='none'" class="w-20 h-16 rounded-lg object-cover border border-light-outline-variant bg-light-surface-container-low">
      <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini. Kosongkan jika tidak ingin mengganti.</span>
    </div>
  @endif
  <input name="{{ $field }}" type="file" accept="image/jpeg,image/png,image/webp" @if ($errors->has($field)) aria-invalid="true" @endif class="w-full rounded-lg border px-4 py-3 file:mr-3 file:rounded-md file:border-0 file:bg-[#0F2942] file:px-3 file:py-1.5 file:text-white file:font-label {{ $errors->has($field) ? 'border-red-500' : 'border-light-outline-variant' }}">
  <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">JPG, PNG, atau WebP maks. 10 MB. Kosongkan jika tidak mengganti gambar.</p>
  @error($field)<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
</div>
