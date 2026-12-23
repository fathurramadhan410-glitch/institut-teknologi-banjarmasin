<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PublicationRequest;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $tahun = trim((string) $request->query('tahun', ''));

        $query = Publication::query()
            ->with('researcher')
            ->orderByDesc('tahun')
            ->orderByDesc('id');

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->whereLike('judul', "%{$keyword}%")
                    ->orWhereLike('abstrak', "%{$keyword}%")
                    ->orWhereHas('researcher', function ($rq) use ($keyword) {
                        $rq->whereLike('nama', "%{$keyword}%")
                            ->orWhereLike('nidn', "%{$keyword}%");
                    });
                if (ctype_digit($keyword)) {
                    $q->orWhere('tahun', (int) $keyword);
                }
            });
        }

        if (in_array($kategori, ['riset', 'publikasi'], true)) {
            $query->where('kategori', $kategori);
        }

        if ($tahun !== '' && ctype_digit($tahun)) {
            $query->where('tahun', (int) $tahun);
        }

        $publications = $query->paginate(10)->withQueryString();
        $years = Publication::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('admin.publications.index', [
            'publications' => $publications,
            'years' => $years,
            'keyword' => $keyword,
            'kategori' => $kategori,
            'tahun' => $tahun,
        ]);
    }

    public function create(): View
    {
        return view('admin.publications.create', [
            'researchers' => Researcher::query()->with('faculty')->orderBy('nama')->get(),
            'publication' => new Publication(),
        ]);
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['slug'] ?? $data['judul']);

        Publication::query()->create($data);

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Data riset/publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication): View
    {
        return view('admin.publications.edit', [
            'researchers' => Researcher::query()->with('faculty')->orderBy('nama')->get(),
            'publication' => $publication->load('researcher'),
        ]);
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['slug'] ?? $data['judul'], $publication->id);

        $publication->update($data);

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Data riset/publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Data riset/publikasi berhasil dihapus.');
    }

    private function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base !== '' ? $base : Str::random(8);
        $counter = 2;

        while (
            Publication::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
