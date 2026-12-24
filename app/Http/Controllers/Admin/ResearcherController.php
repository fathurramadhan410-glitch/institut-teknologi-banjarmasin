<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResearcherRequest;
use App\Models\Faculty;
use App\Models\Researcher;
use App\Support\GeneratesUniqueSlug;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;

    private function storeFoto(ResearcherRequest $request, ?Researcher $researcher = null): string
    {
        $path = $request->file('foto_file')->storePublicly('researchers');

        $this->deleteFotoIfStored($researcher?->foto);

        return Storage::url($path);
    }

    private function deleteFotoIfStored(?string $foto): void
    {
        if (!$foto) {
            return;
        }

        $defaultDisk = config('filesystems.default');
        $path = null;

        if (Str::contains($foto, '/researchers/')) {
            $path = 'researchers/' . Str::before(Str::after($foto, '/researchers/'), '?');
        } elseif (Str::startsWith($foto, 'researchers/')) {
            $path = $foto;
        } else {
            $baseUrl = rtrim((string) config("filesystems.disks.{$defaultDisk}.url"), '/');
            if ($baseUrl !== '' && Str::startsWith($foto, $baseUrl . '/')) {
                $path = ltrim(Str::after($foto, $baseUrl . '/'), '/');
            }
        }

        if ($path) {
            Storage::disk($defaultDisk)->delete($path);
        }
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $researchers = Researcher::query()
            ->with('faculty')
            ->when($q !== '', fn ($query) => $query->where(function ($qq) use ($q) {
                $qq->whereLike('nama', "%{$q}%")->orWhereLike('nidn', "%{$q}%")->orWhereLike('bidang_keahlian', "%{$q}%");
            }))
            ->orderBy('nama')->paginate(10)->withQueryString();
        return view('admin.researchers.index', compact('researchers', 'q'));
    }

    public function create(): View
    {
        return view('admin.researchers.create', [
            'researcher' => new Researcher(),
            'faculties' => Faculty::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(ResearcherRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto_file']);
        if ($request->hasFile('foto_file')) {
            try {
                $data['foto'] = $this->storeFoto($request);
            } catch (\Throwable $e) {
                return $this->portalUploadFailure($request, $e, 'foto');
            }
        }
        $data['slug'] = $this->makeUniqueSlug(Researcher::class, $data['slug'] ?? $data['nama']);
        Researcher::query()->create($data);
        return redirect()->route('admin.researchers.index')->with('status', 'Data dosen/peneliti berhasil ditambahkan.');
    }

    public function edit(Researcher $researcher): View
    {
        return view('admin.researchers.edit', [
            'researcher' => $researcher,
            'faculties' => Faculty::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(ResearcherRequest $request, Researcher $researcher): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto_file']);
        if ($request->hasFile('foto_file')) {
            try {
                $data['foto'] = $this->storeFoto($request, $researcher);
            } catch (\Throwable $e) {
                return $this->portalUploadFailure($request, $e, 'foto');
            }
        }
        $data['slug'] = $this->makeUniqueSlug(Researcher::class, $data['slug'] ?? $data['nama'], $researcher->id);
        $researcher->update($data);
        return redirect()->route('admin.researchers.index')->with('status', 'Data dosen/peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        $this->deleteFotoIfStored($researcher->foto);
        $researcher->delete();
        return redirect()->route('admin.researchers.index')->with('status', 'Data dosen/peneliti berhasil dihapus.');
    }
}