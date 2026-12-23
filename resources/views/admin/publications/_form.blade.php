@props(['publication', 'researchers'])

@php
    $isEdit = $publication->exists;
    $selectedId = (string) old('researcher_id', $publication->researcher_id ?? '');
    $selectedResearcher = $selectedId !== '' ? $researchers->firstWhere('id', (int) $selectedId) : null;
    $formatResearcher = fn ($r) => trim($r->nama . ' — NIDN ' . $r->nidn . ($r->faculty?->nama ? ' — ' . $r->faculty->nama : ''));
    $selectedLabel = $selectedResearcher ? $formatResearcher($selectedResearcher) : '';
    $researcherOptions = $researchers->map(fn ($r) => [
        'id' => (string) $r->id,
        'label' => $formatResearcher($r),
        'nama' => $r->nama,
        'nidn' => $r->nidn,
        'faculty' => $r->faculty?->nama,
    ])->values();
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md">
    <div class="lg:col-span-8 flex flex-col gap-gutter-md">
        <div class="bg-white border border-light-outline-variant rounded-xl p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-lg text-[#0F2942]">Informasi Publikasi</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Lengkapi data utama riset/publikasi dosen.</p>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="judul" class="font-label text-label-md text-light-on-surface">Judul <span class="text-light-error">*</span></label>
                <input id="judul" name="judul" type="text" value="{{ old('judul', $publication->judul) }}" required maxlength="255" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]" placeholder="Masukkan judul riset/publikasi">
                @error('judul') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1.5">
                    <label for="kategori" class="font-label text-label-md text-light-on-surface">Kategori <span class="text-light-error">*</span></label>
                    <select id="kategori" name="kategori" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                        <option value="">Pilih kategori</option>
                        <option value="riset" @selected(old('kategori', $publication->kategori) === 'riset')>Riset</option>
                        <option value="publikasi" @selected(old('kategori', $publication->kategori) === 'publikasi')>Publikasi</option>
                    </select>
                    @error('kategori') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="tahun" class="font-label text-label-md text-light-on-surface">Tahun <span class="text-light-error">*</span></label>
                    <input id="tahun" name="tahun" type="number" min="1900" max="{{ date('Y') + 1 }}" value="{{ old('tahun', $publication->tahun ?? date('Y')) }}" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]" placeholder="{{ date('Y') }}">
                    @error('tahun') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div
                class="flex flex-col gap-1.5"
                x-data='{
                    query: "",
                    selectedId: {{ json_encode($selectedId, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
                    selectedLabel: {{ json_encode($selectedLabel, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
                    open: false,
                    researchers: {{ json_encode($researcherOptions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
                    get results() {
                        const q = this.query.trim().toLowerCase();
                        return this.researchers.filter(r => !q || r.label.toLowerCase().includes(q));
                    },
                    choose(r) { this.selectedId = r.id; this.selectedLabel = r.label; this.query = ""; this.open = false; },
                    clear() { this.selectedId = ""; this.selectedLabel = ""; this.query = ""; this.open = false; }
                }'
                x-on:click.outside="open = false"
                x-on:keydown.escape.window="open = false"
            >
                <label for="researcher-search" class="font-label text-label-md text-light-on-surface">Dosen / Peneliti <span class="text-light-error">*</span></label>
                <input type="hidden" name="researcher_id" x-model="selectedId">
                <div class="relative">
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-title-md text-light-outline" aria-hidden="true">search</span>
                        <input
                            id="researcher-search"
                            type="text"
                            autocomplete="off"
                            x-model="query"
                            x-on:focus="open = true"
                            x-on:input="open = true"
                            placeholder="Ketik nama dosen atau NIDN untuk mencari..."
                            class="w-full rounded-lg border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]"
                        >
                    </div>
                    <div x-show="open" x-cloak class="absolute z-30 mt-1 w-full rounded-lg border border-light-outline-variant bg-white shadow-lg max-h-60 overflow-y-auto">
                        <template x-for="item in results" :key="item.id">
                            <button
                                type="button"
                                x-on:click.prevent="choose(item)"
                                class="w-full text-left px-3.5 py-2.5 hover:bg-light-surface-container-low border-b border-light-outline-variant/70 last:border-b-0 flex flex-col gap-0.5"
                            >
                                <span class="font-body text-body-md text-light-on-surface" x-text="item.label"></span>
                                <span x-show="item.faculty" class="font-label text-label-sm text-light-on-surface-variant" x-text="item.faculty"></span>
                            </button>
                        </template>
                        <p x-show="results.length === 0" class="px-3.5 py-3 font-body text-body-sm text-light-on-surface-variant">Dosen/peneliti tidak ditemukan.</p>
                    </div>
                </div>
                <div x-show="selectedId" x-cloak class="flex items-center justify-between gap-gutter-sm rounded-lg border border-[#0F2942]/20 bg-[#0F2942]/5 px-3.5 py-2.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-[#0F2942] shrink-0" aria-hidden="true">person</span>
                        <span class="font-body text-body-sm text-[#0F2942] break-words" x-text="selectedLabel"></span>
                    </div>
                    <button type="button" x-on:click="clear()" class="shrink-0 inline-flex items-center gap-1 font-label text-label-sm text-light-error hover:underline">
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">close</span>
                        <span>Hapus</span>
                    </button>
                </div>
                @error('researcher_id') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="abstrak" class="font-label text-label-md text-light-on-surface">Abstrak <span class="text-light-error">*</span></label>
                <textarea id="abstrak" name="abstrak" rows="7" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]" placeholder="Tuliskan ringkasan abstrak riset/publikasi...">{{ old('abstrak', $publication->abstrak) }}</textarea>
                @error('abstrak') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 flex flex-col gap-gutter-md">
        <div class="bg-white border border-light-outline-variant rounded-xl p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-1">
                <h2 class="font-title text-title-md text-[#0F2942]">Metadata</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Pengaturan slug dan tautan sumber.</p>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="slug" class="font-label text-label-md text-light-on-surface">Slug (opsional)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $publication->slug) }}" maxlength="255" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]" placeholder="otomatis-dari-judul">
                <p class="font-body text-body-sm text-light-outline">Kosongkan untuk dibuat otomatis dari judul.</p>
                @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="tautan_eksternal" class="font-label text-label-md text-light-on-surface">Tautan Eksternal (DOI/URL)</label>
                <input id="tautan_eksternal" name="tautan_eksternal" type="url" value="{{ old('tautan_eksternal', $publication->tautan_eksternal) }}" maxlength="500" class="w-full rounded-lg border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]" placeholder="https://doi.org/...">
                @error('tautan_eksternal') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-white border border-light-outline-variant rounded-xl p-gutter-md flex flex-col gap-gutter-sm">
            <button type="submit" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-[#0F2942] text-white font-label text-label-lg hover:bg-[#123B5C] transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
            </button>
            <a href="{{ route('admin.publications.index') }}" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low transition-colors">
                <span>Batal</span>
            </a>
        </div>
    </div>
</div>
