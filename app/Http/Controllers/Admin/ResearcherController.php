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
use Illuminate\View\View;

class ResearcherController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;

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
        try {
            $data = $this->syncPortalImage($data, $request, 'foto_file', 'foto', 'researchers');
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e, 'foto');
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
        try {
            $data = $this->syncPortalImage($data, $request, 'foto_file', 'foto', 'researchers', $researcher->foto);
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e, 'foto');
        }
        $data['slug'] = $this->makeUniqueSlug(Researcher::class, $data['slug'] ?? $data['nama'], $researcher->id);
        $researcher->update($data);
        return redirect()->route('admin.researchers.index')->with('status', 'Data dosen/peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        $this->deletePortalImage($researcher->foto, 'researchers');
        $researcher->delete();
        return redirect()->route('admin.researchers.index')->with('status', 'Data dosen/peneliti berhasil dihapus.');
    }
}