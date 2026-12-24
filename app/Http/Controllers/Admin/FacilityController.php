<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\GeneratesUniqueSlug;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $facilities = Facility::query()
            ->when($q !== '', fn ($query) => $query->where(function ($qq) use ($q) {
                $qq->whereLike('nama', "%{$q}%")->orWhereLike('kategori', "%{$q}%");
            }))
            ->orderBy('nama')->paginate(10)->withQueryString();
        return view('admin.facilities.index', compact('facilities', 'q'));
    }
    public function create(): View { return view('admin.facilities.create', ['facility' => new Facility()]); }
    public function store(FacilityRequest $request): RedirectResponse {
        $data = $request->validated();
        try {
            $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'fasilitas');
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e);
        }
        $data['slug'] = $this->makeUniqueSlug(Facility::class, $data['slug'] ?? $data['nama']);
        Facility::query()->create($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }
    public function edit(Facility $facility): View { return view('admin.facilities.edit', compact('facility')); }
    public function update(FacilityRequest $request, Facility $facility): RedirectResponse {
        $data = $request->validated();
        try {
            $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'fasilitas', $facility->gambar);
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e);
        }
        $data['slug'] = $this->makeUniqueSlug(Facility::class, $data['slug'] ?? $data['nama'], $facility->id);
        $facility->update($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }
    public function destroy(Facility $facility): RedirectResponse {
        $this->deletePortalImage($facility->gambar, 'fasilitas');
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}