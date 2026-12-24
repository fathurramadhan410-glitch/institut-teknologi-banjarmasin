<?php

namespace App\Http\Controllers;

use App\Support\PortalRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __construct(private readonly PortalRepository $portal)
    {
    }

    public function home(): View
    {
        $faculties = $this->portal->faculties();
        $allPrograms = $this->portal->studyPrograms();
        $publications = $this->portal->publications(perPage: 3, path: '/');
        $latestBerita = $this->portal->posts(tipe: 'berita', perPage: 3, path: '/');
        $latestPengumuman = $this->portal->posts(tipe: 'pengumuman', perPage: 4, path: '/');
        $facilities = $this->portal->facilities()->take(3);

        $stats = [
            ['value' => (string) $faculties->filter(fn ($f) => !preg_match('/pascasarjana|interdisiplin/i', (string) ($f['nama'] ?? '')))->count(), 'label' => 'Fakultas Unggulan'],
            ['value' => (string) $allPrograms->count(), 'label' => 'Program Studi D4–S3'],
            ['value' => '420+', 'label' => 'Publikasi Terindeks'],
            ['value' => '94%', 'label' => 'Serapan Lulusan'],
        ];

        return view('pages.home', [
            'slides' => $this->portal->heroSlides(),
            'profile' => $this->portal->profile(),
            'stats' => $stats,
            'faculties' => $faculties,
            'highlights' => collect($publications->items()),
            'beritaUtama' => $latestBerita->first(),
            'beritaLain' => collect($latestBerita->items())->skip(1)->values(),
            'pengumuman' => collect($latestPengumuman->items()),
            'facilities' => $facilities,
            'testimonials' => $this->portal->testimonials(),
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'profile' => $this->portal->profile(),
            'faculties' => $this->portal->faculties(),
        ]);
    }

    public function fakultasIndex(): View
    {
        return view('pages.fakultas.index', [
            'faculties' => $this->portal->faculties(),
        ]);
    }

    public function fakultasShow(string $slug): View|\Illuminate\Http\RedirectResponse
    {
        $faculty = $this->portal->findFaculty($slug);
        abort_if($faculty === null, 404);

        if (preg_match('/pascasarjana|interdisiplin/i', (string) ($faculty['nama'] ?? ''))) {
            return redirect()->route('pascasarjana.index');
        }

        $programs = $this->portal->studyPrograms(facultySlug: $slug);

        return view('pages.fakultas.show', [
            'faculty' => $faculty,
            'allFaculties' => $this->portal->faculties(),
            'programs' => $programs,
        ]);
    }

    public function prodiIndex(Request $request): View
    {
        $facultySlug = trim((string) $request->query('fakultas', 'all'));
        $jenjang = strtoupper(trim((string) $request->query('jenjang', 'all')));
        if (!in_array($jenjang, ['ALL', 'D4', 'S1', 'S2', 'S3'], true)) {
            $jenjang = 'ALL';
        }
        $jenjangFilter = $jenjang === 'ALL' ? 'all' : $jenjang;

        $allPrograms = $this->portal->studyPrograms();
        $filtered = $this->portal->studyPrograms(
            facultySlug: $facultySlug,
            jenjang: $jenjangFilter
        );

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('pages.prodi.index', [
            'faculties' => $this->portal->faculties(),
            'programs' => $paginator,
            'selectedFakultas' => $facultySlug,
            'selectedJenjang' => $jenjangFilter,
            'stats' => [
                'total' => $allPrograms->count(),
                'sarjana' => $allPrograms->whereIn('jenjang', ['D4', 'S1'])->count(),
                'magister' => $allPrograms->where('jenjang', 'S2')->count(),
                'doktor' => $allPrograms->where('jenjang', 'S3')->count(),
            ],
        ]);
    }

    public function prodiShow(string $slug): View
    {
        $program = $this->portal->findStudyProgram($slug);
        abort_if($program === null, 404);

        $related = $this->portal->studyPrograms(facultySlug: $program['faculty_slug'])
            ->reject(fn ($p) => $p['slug'] === $slug)
            ->take(3)
            ->values();

        return view('pages.prodi.show', [
            'program' => $program,
            'related' => $related,
        ]);
    }

    public function pascasarjanaIndex(): View
    {
        $pasca = $this->portal->studyPrograms(onlyPascasarjana: true);
        $faculties = $this->portal->faculties();

        $groups = $faculties->filter(fn ($f) => !preg_match('/pascasarjana|interdisiplin/i', (string) ($f['nama'] ?? '')))->map(function ($f) use ($pasca) {
            $items = $pasca->where('faculty_slug', $f['slug'])->values();
            return [
                'id' => $f['slug'],
                'kelompok' => 'A. Program Lanjutan dari 5 Fakultas',
                'title' => $f['nama'],
                's2_count' => $items->where('jenjang', 'S2')->count(),
                's3_count' => $items->where('jenjang', 'S3')->count(),
                'items' => $items->all(),
            ];
        })->values()->all();

        $interdisiplin = $pasca->where('faculty_slug', 'interdisiplin')->values();
        if ($interdisiplin->isNotEmpty()) {
            $groups[] = [
                'id' => 'interdisiplin',
                'kelompok' => 'B. Sekolah Interdisiplin – Program Lintas Jurusan',
                'title' => 'Sekolah Interdisiplin',
                's2_count' => $interdisiplin->where('jenjang', 'S2')->count(),
                's3_count' => $interdisiplin->where('jenjang', 'S3')->count(),
                'items' => $interdisiplin->all(),
            ];
        }

        return view('pages.pascasarjana.index', [
            'profile' => $this->portal->profile(),
            'faculties' => $faculties,
            'groups' => $groups,
            'stats' => [
                's2' => $pasca->where('jenjang', 'S2')->count(),
                's3' => $pasca->where('jenjang', 'S3')->count(),
                'total' => $pasca->count(),
                's2_fak' => $pasca->where('jenjang', 'S2')->where('faculty_slug', '!=', 'interdisiplin')->count(),
                's2_int' => $pasca->where('jenjang', 'S2')->where('faculty_slug', 'interdisiplin')->count(),
                's3_fak' => $pasca->where('jenjang', 'S3')->where('faculty_slug', '!=', 'interdisiplin')->count(),
                's3_int' => $pasca->where('jenjang', 'S3')->where('faculty_slug', 'interdisiplin')->count(),
            ],
        ]);
    }

    public function pascasarjanaShow(string $slug): View
    {
        $program = $this->portal->findStudyProgram($slug);
        abort_if($program === null || !$program['is_pascasarjana'], 404);

        $related = $this->portal->studyPrograms(facultySlug: $program['faculty_slug'], onlyPascasarjana: true)
            ->reject(fn ($p) => $p['slug'] === $slug)
            ->take(3)
            ->values();

        return view('pages.prodi.show', [
            'program' => $program,
            'related' => $related,
            'isPascasarjanaView' => true,
        ]);
    }

    public function risetIndex(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $kategori = strtolower(trim((string) $request->query('kategori', '')));
        $tahun = trim((string) $request->query('tahun', ''));
        $dosenSlug = trim((string) $request->query('dosen', ''));

        $activeDosen = $dosenSlug !== '' ? $this->portal->findResearcher($dosenSlug) : null;

        $publications = $this->portal->publications(
            keyword: $keyword,
            kategori: $kategori,
            tahun: $tahun,
            dosenSlug: $dosenSlug,
            perPage: 10,
            path: route('riset.index')
        );

        return view('pages.riset.index', [
            'publications' => $publications,
            'years' => $this->portal->publicationYears(),
            'keyword' => $keyword,
            'kategori' => $kategori,
            'tahun' => $tahun,
            'dosenSlug' => $dosenSlug,
            'activeDosen' => $activeDosen,
        ]);
    }

    public function risetShow(string $slug): View
    {
        $publication = $this->portal->findPublication($slug);
        abort_if($publication === null, 404);

        $researcher = $this->portal->findResearcher($publication['researcher_slug']);
        $related = collect($this->portal->publications(dosenSlug: $publication['researcher_slug'], perPage: 6, path: route('riset.index'))->items())
            ->reject(fn ($item) => $item['slug'] === $slug)
            ->take(3)
            ->values();

        return view('pages.riset.show', [
            'publication' => $publication,
            'researcher' => $researcher,
            'related' => $related,
        ]);
    }

    public function dosenIndex(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $researchers = $this->portal->researchers(
            keyword: $keyword,
            perPage: 10,
            path: route('dosen.index')
        );

        return view('pages.riset.dosen', [
            'researchers' => $researchers,
            'keyword' => $keyword,
        ]);
    }

    public function fasilitasIndex(): View
    {
        $facilities = $this->portal->facilities();
        $categories = $facilities->pluck('kategori')->unique()->values();

        return view('pages.fasilitas.index', [
            'facilities' => $facilities,
            'categories' => $categories,
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $tipe = strtolower(trim((string) $request->query('tipe', '')));
        if (!in_array($tipe, ['berita', 'pengumuman'], true)) {
            $tipe = '';
        }
        $keyword = trim((string) $request->query('q', ''));

        $posts = $this->portal->posts(
            tipe: $tipe,
            keyword: $keyword,
            perPage: 10,
            path: route('berita.index')
        );

        return view('pages.berita.index', [
            'posts' => $posts,
            'tipe' => $tipe,
            'keyword' => $keyword,
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $post = $this->portal->findPost($slug);
        abort_if($post === null, 404);

        $related = collect($this->portal->posts(tipe: $post['tipe'], perPage: 4, path: route('berita.index'))->items())
            ->reject(fn ($item) => $item['slug'] === $slug)
            ->take(3)
            ->values();

        return view('pages.berita.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
