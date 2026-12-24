<?php

namespace App\Support;

use App\Models\Facility;
use App\Models\Faculty;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PortalRepository
{
    public function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (Throwable) {
            return false;
        }
    }

    public function heroSlides(): array
    {
        if ($this->hasTable('hero_slides')) {
            try {
                $rows = HeroSlide::query()
                    ->where('is_active', true)
                    ->orderBy('urutan')
                    ->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn ($r) => [
                        'judul' => $r->judul,
                        'subjudul' => $r->subjudul,
                        'badge' => 'Institut Teknologi Banjarmasin',
                        'gambar' => $r->gambar ?: 'images/hero_kampus_1.jpg',
                        'alt' => $r->judul,
                        'tautan' => $r->tautan ?: '/prodi',
                    ])->all();
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return PortalFallbackData::heroSlides();
    }

    public function profile(): array
    {
        $fallback = PortalFallbackData::profile();
        if (!$this->hasTable('pages')) {
            return $fallback;
        }
        try {
            $pages = Page::query()->get()->keyBy('key');
            if ($pages->isEmpty()) {
                return $fallback;
            }
            $get = fn (string $key, string $field, $default = null) => data_get($pages->get($key), $field, $default);
            $visiMisi = $pages->get('visi-misi');
            $visi = $fallback['visi'];
            $misi = $fallback['misi'];
            if ($visiMisi && !empty($visiMisi->isi)) {
                $raw = (string) $visiMisi->isi;
                if (preg_match('/^(.+?)(?:\n\s*Misi\s*:?\s*\n)(.+)$/si', $raw, $m)) {
                    $visi = trim($m[1]);
                    $misi = collect(preg_split('/\r?\n/', trim($m[2])))
                        ->map(fn ($l) => trim(preg_replace('/^[-*\d\.\)\s]+/', '', (string) $l)))
                        ->filter()->values()->all() ?: $misi;
                } else {
                    $visi = trim($raw);
                }
            }
            $fallback['sambutan_judul'] = $get('sambutan', 'judul', $fallback['sambutan_judul']);
            $fallback['sambutan_isi'] = $get('sambutan', 'isi', $fallback['sambutan_isi']);
            $fallback['rektor_foto'] = $get('sambutan', 'gambar', $fallback['rektor_foto']);
            $fallback['sejarah'] = $get('sejarah', 'isi', $fallback['sejarah']);
            $fallback['visi'] = $visi;
            $fallback['misi'] = $misi;
            return $fallback;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public function faculties(): Collection
    {
        if ($this->hasTable('faculties')) {
            try {
                $rows = Faculty::query()->with('studyPrograms')->orderBy('id')->get();
                if ($rows->isNotEmpty()) {
                    $fallbackBySlug = collect(PortalFallbackData::faculties())->keyBy('slug');
                    return $rows->map(function ($r) use ($fallbackBySlug) {
                        $meta = $fallbackBySlug->get($r->slug, []);
                        $prodiCount = $r->relationLoaded('studyPrograms')
                            ? $r->studyPrograms->count()
                            : ($meta['jumlah_prodi'] ?? 0);
                        return array_merge($meta, [
                            'id' => $r->id,
                            'slug' => $r->slug,
                            'nama' => $r->nama,
                            'short' => $meta['short'] ?? $r->nama,
                            'dekan' => $r->dekan,
                            'ringkasan' => $meta['ringkasan'] ?? $r->deskripsi,
                            'tagline' => $meta['tagline'] ?? $r->deskripsi,
                            'sejarah' => $r->deskripsi ?: ($meta['sejarah'] ?? ''),
                            'gambar' => $r->gambar ?: ($meta['gambar'] ?? 'images/dekan_ft.jpg'),
                            'cover_path' => $r->cover_path,
                            'visual' => $r->cover_path ?: null,
                            'icon' => $meta['icon'] ?? 'school',
                            'jumlah_prodi' => $prodiCount,
                        ]);
                    });
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        $programs = collect(PortalFallbackData::studyPrograms());
        return collect(PortalFallbackData::faculties())->map(function ($f) use ($programs) {
            $f['jumlah_prodi'] = $programs->where('faculty_slug', $f['slug'])->count();
            $f['visual'] = null;
            return $f;
        });
    }

    public function findFaculty(string $slug): ?array
    {
        return $this->faculties()->firstWhere('slug', $slug);
    }

    public function studyPrograms(?string $facultySlug = null, ?string $jenjang = null, ?bool $onlyPascasarjana = null): Collection
    {
        $items = null;

        if ($this->hasTable('study_programs') && $this->hasTable('faculties')) {
            try {
                $rows = StudyProgram::query()->with('faculty')->orderBy('id')->get();

                if ($rows->isNotEmpty()) {
                    $fallbackBySlug = collect(PortalFallbackData::studyPrograms())->keyBy('slug');
                    $items = $rows->map(function ($r) use ($fallbackBySlug) {
                        $meta = $fallbackBySlug->get($r->slug, []);
                        return [
                            'slug' => $r->slug,
                            'nama' => $r->nama,
                            'faculty_slug' => $r->faculty?->slug ?: 'interdisiplin',
                            'faculty_nama' => $r->faculty?->nama ?: 'Sekolah Interdisiplin',
                            'jenjang' => $r->jenjang,
                            'gelar' => $meta['gelar'] ?? '',
                            'kode' => $meta['kode'] ?? '-',
                            'masa_studi' => $meta['masa_studi'] ?? ($r->jenjang === 'S3' ? '6 Semester (48 SKS)' : ($r->jenjang === 'S2' ? '4 Semester (42 SKS)' : '8 Semester (144 SKS)')),
                            'akreditasi' => $r->akreditasi,
                            'gambar' => $r->gambar,
                            'sk' => $meta['sk'] ?? 'BAN-PT / LAM',
                            'is_pascasarjana' => (bool) $r->is_pascasarjana,
                            'deskripsi' => $r->deskripsi,
                            'prospek_karier' => is_array($meta['prospek_karier'] ?? null)
                                ? $meta['prospek_karier']
                                : array_filter(array_map('trim', preg_split('/[\r\n;]+/', (string) $r->prospek_karier))),
                            'kurikulum' => $meta['kurikulum'] ?? ['Fondasi Keilmuan & Metodologi', 'Pendalaman & Praktikum/Riset', 'Publikasi Ilmiah & Tugas Akhir'],
                        ];
                    });
                }
            } catch (Throwable) {
                $items = null;
            }
        }

        if ($items === null) {
            $items = collect(PortalFallbackData::studyPrograms());
        }

        if ($onlyPascasarjana !== null) {
            $items = $items->where('is_pascasarjana', $onlyPascasarjana);
        }

        if ($facultySlug && $facultySlug !== 'all') {
            $items = $items->where('faculty_slug', $facultySlug);
        }

        if ($jenjang && $jenjang !== 'all') {
            $items = $items->where('jenjang', $jenjang);
        }

        return $items->values();
    }

    public function findStudyProgram(string $slug): ?array
    {
        return $this->studyPrograms()->firstWhere('slug', $slug);
    }

    public function researchers(string $keyword = '', int $perPage = 10, string $path = '/dosen'): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        if ($this->hasTable('researchers')) {
            try {
                if (Researcher::query()->exists()) {
                    $query = Researcher::query()->with(['faculty', 'publications'])->orderBy('nama');
                    if ($keyword !== '') {
                        $query->where(function ($q) use ($keyword) {
                            $q->whereLike('nama', "%{$keyword}%")
                                ->orWhereLike('nidn', "%{$keyword}%")
                                ->orWhereLike('bidang_keahlian', "%{$keyword}%")
                                ->orWhereLike('jabatan', "%{$keyword}%")
                                ->orWhereHas('faculty', fn ($fq) => $fq->whereLike('nama', "%{$keyword}%"));
                        });
                    }
                    $paginator = $query->paginate($perPage)->withQueryString();

                    $mapped = collect($paginator->items())->map(fn ($r) => [
                        'slug' => $r->slug,
                        'nidn' => $r->nidn,
                        'nama' => $r->nama,
                        'jabatan' => $r->jabatan,
                        'fakultas' => $r->faculty?->nama ?? '-',
                        'email' => $r->email,
                        'bidang_keahlian' => $r->bidang_keahlian ?? '-',
                        'foto' => $r->foto ?: 'images/rektor_portrait.jpg',
                        'jumlah_karya' => $r->publications->count(),
                    ]);

                    return new LengthAwarePaginator(
                        $mapped,
                        $paginator->total(),
                        $perPage,
                        $paginator->currentPage(),
                        ['path' => $path, 'query' => request()->query()]
                    );
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        $pubs = collect(PortalFallbackData::publications());
        $items = collect(PortalFallbackData::researchers())->map(function ($r) use ($pubs) {
            $r['jumlah_karya'] = $pubs->where('researcher_slug', $r['slug'])->count();
            return $r;
        });

        if ($keyword !== '') {
            $needle = mb_strtolower($keyword);
            $items = $items->filter(fn ($r) =>
                str_contains(mb_strtolower($r['nama']), $needle) ||
                str_contains(mb_strtolower($r['nidn']), $needle) ||
                str_contains(mb_strtolower($r['bidang_keahlian']), $needle) ||
                str_contains(mb_strtolower($r['fakultas']), $needle)
            );
        }

        return $this->paginateCollection($items->values(), $perPage, $page, $path);
    }

    public function publications(
        string $keyword = '',
        string $kategori = '',
        string $tahun = '',
        string $dosenSlug = '',
        int $perPage = 10,
        string $path = '/riset'
    ): LengthAwarePaginator {
        $page = LengthAwarePaginator::resolveCurrentPage();

        if ($this->hasTable('publications') && $this->hasTable('researchers')) {
            try {
                if (Publication::query()->exists()) {
                    $query = Publication::query()->with('researcher.faculty')->orderByDesc('tahun')->orderByDesc('id');

                    if ($keyword !== '') {
                        $query->where(function ($q) use ($keyword) {
                            $q->whereLike('judul', "%{$keyword}%")
                                ->orWhereLike('abstrak', "%{$keyword}%")
                                ->orWhereHas('researcher', function ($rq) use ($keyword) {
                                    $rq->whereLike('nama', "%{$keyword}%")
                                        ->orWhereLike('nidn', "%{$keyword}%")
                                        ->orWhereLike('bidang_keahlian', "%{$keyword}%")
                                        ->orWhereHas('faculty', fn ($fq) => $fq->whereLike('nama', "%{$keyword}%"));
                                });
                            if (ctype_digit($keyword)) {
                                $q->orWhere('tahun', (int) $keyword);
                            }
                        });
                    }
                    if (in_array($kategori, ['riset', 'publikasi'], true)) {
                        $query->where('kategori', $kategori);
                    }
                    if ($tahun !== '' && $tahun !== 'all' && ctype_digit($tahun)) {
                        $query->where('tahun', (int) $tahun);
                    }
                    if ($dosenSlug !== '') {
                        $query->whereHas('researcher', fn ($rq) => $rq->where('slug', $dosenSlug));
                    }

                    $paginator = $query->paginate($perPage)->withQueryString();
                    $mapped = collect($paginator->items())->map(function ($p) {
                        $meta = collect(PortalFallbackData::publications())->firstWhere('slug', $p->slug) ?? [];
                        return [
                            'slug' => $p->slug,
                            'kategori' => $p->kategori,
                            'tahun' => (int) $p->tahun,
                            'judul' => $p->judul,
                            'researcher_slug' => $p->researcher?->slug,
                            'dosen' => $p->researcher?->nama,
                            'nidn' => $p->researcher?->nidn,
                            'jabatan_dosen' => $p->researcher?->jabatan ?: 'Dosen & Peneliti',
                            'fakultas' => $p->researcher?->faculty?->nama ?? '-',
                            'bidang_keahlian' => $p->researcher?->bidang_keahlian ?? '-',
                            'abstrak' => $p->abstrak,
                            'tautan_eksternal' => $p->tautan_eksternal,
                            'foto_dosen' => $p->researcher?->foto ?: ($meta['foto_dosen'] ?? 'images/rektor_portrait.jpg'),
                            'jurnal' => $meta['jurnal'] ?? ($p->kategori === 'riset' ? 'Hibah Riset Terapan ITB Banjarmasin' : 'Jurnal Ilmiah Terindeks'),
                            'metode' => $meta['metode'] ?? 'Studi literatur, pemodelan, dan validasi lapangan.',
                            'kpi' => $meta['kpi'] ?? [
                                ['label' => 'Akurasi/Keberhasilan', 'value' => 92],
                                ['label' => 'Validasi Lapangan', 'value' => 88],
                                ['label' => 'Kesiapan Implementasi', 'value' => 84],
                            ],
                            'metrics' => $meta['metrics'] ?? [
                                ['label' => 'Sitasi Terkait', 'value' => '24'],
                                ['label' => 'Mitra/Skema', 'value' => $p->kategori === 'riset' ? 'Hibah' : 'Jurnal'],
                                ['label' => 'Status', 'value' => 'Aktif'],
                            ],
                        ];
                    });

                    return new LengthAwarePaginator(
                        $mapped,
                        $paginator->total(),
                        $perPage,
                        $paginator->currentPage(),
                        ['path' => $path, 'query' => request()->query()]
                    );
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        $fallbackResearchers = collect(PortalFallbackData::researchers())->keyBy('slug');
        $items = collect(PortalFallbackData::publications())->sortByDesc('tahun')->values()->map(function ($p) use ($fallbackResearchers) {
            $r = $fallbackResearchers->get($p['researcher_slug'] ?? '') ?? [];
            $p['fakultas'] = $p['fakultas'] ?? ($r['fakultas'] ?? '-');
            $p['bidang_keahlian'] = $p['bidang_keahlian'] ?? ($r['bidang_keahlian'] ?? '-');
            return $p;
        });

        if ($keyword !== '') {
            $needle = mb_strtolower($keyword);
            $items = $items->filter(fn ($p) =>
                str_contains(mb_strtolower($p['judul']), $needle) ||
                str_contains(mb_strtolower($p['abstrak']), $needle) ||
                str_contains(mb_strtolower($p['dosen']), $needle) ||
                str_contains(mb_strtolower($p['nidn']), $needle) ||
                str_contains((string) $p['tahun'], $needle)
            );
        }

        if (in_array($kategori, ['riset', 'publikasi'], true)) {
            $items = $items->where('kategori', $kategori);
        }

        if ($tahun !== '' && $tahun !== 'all' && ctype_digit($tahun)) {
            $items = $items->where('tahun', (int) $tahun);
        }

        if ($dosenSlug !== '') {
            $items = $items->where('researcher_slug', $dosenSlug);
        }

        return $this->paginateCollection($items->values(), $perPage, $page, $path);
    }

    public function findPublication(string $slug): ?array
    {
        $all = $this->publications(perPage: 200, path: '/riset');
        $found = collect($all->items())->firstWhere('slug', $slug);
        if ($found) {
            return $found;
        }

        $fallback = collect(PortalFallbackData::publications())->firstWhere('slug', $slug);
        if (!$fallback) {
            return null;
        }
        $researcher = collect(PortalFallbackData::researchers())->firstWhere('slug', $fallback['researcher_slug']) ?? [];
        $fallback['foto_dosen'] = $fallback['foto_dosen'] ?? ($researcher['foto'] ?? 'images/rektor_portrait.jpg');
        $fallback['jabatan_dosen'] = $researcher['jabatan'] ?? 'Dosen & Peneliti';
        $fallback['fakultas'] = $fallback['fakultas'] ?? ($researcher['fakultas'] ?? '-');
        $fallback['bidang_keahlian'] = $fallback['bidang_keahlian'] ?? ($researcher['bidang_keahlian'] ?? '-');
        $fallback['jurnal'] = $fallback['jurnal'] ?? ($fallback['kategori'] === 'riset' ? 'Hibah Riset Terapan ITB Banjarmasin' : 'Jurnal Ilmiah Terindeks');
        $fallback['metode'] = $fallback['metode'] ?? 'Studi literatur, pemodelan, dan validasi lapangan.';
        $fallback['kpi'] = $fallback['kpi'] ?? [
            ['label' => 'Akurasi/Keberhasilan', 'value' => 92],
            ['label' => 'Validasi Lapangan', 'value' => 88],
            ['label' => 'Kesiapan Implementasi', 'value' => 84],
        ];
        $fallback['metrics'] = $fallback['metrics'] ?? [
            ['label' => 'Sitasi Terkait', 'value' => '24'],
            ['label' => 'Mitra/Skema', 'value' => $fallback['kategori'] === 'riset' ? 'Hibah' : 'Jurnal'],
            ['label' => 'Status', 'value' => 'Aktif'],
        ];
        return $fallback;
    }

    public function publicationYears(): array
    {
        if ($this->hasTable('publications')) {
            try {
                $years = Publication::query()
                    ->distinct()
                    ->orderByDesc('tahun')
                    ->pluck('tahun')
                    ->all();
                if (!empty($years)) {
                    return $years;
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return collect(PortalFallbackData::publications())
            ->pluck('tahun')
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    public function findResearcher(string $slug): ?array
    {
        if ($this->hasTable('researchers')) {
            try {
                $r = Researcher::query()->with(['faculty', 'publications'])->where('slug', $slug)->first();
                if ($r) {
                    return [
                        'slug' => $r->slug,
                        'nidn' => $r->nidn,
                        'nama' => $r->nama,
                        'jabatan' => $r->jabatan,
                        'email' => $r->email,
                        'fakultas' => $r->faculty?->nama ?? '-',
                        'bidang_keahlian' => $r->bidang_keahlian ?? '-',
                        'foto' => $r->foto ?: 'images/rektor_portrait.jpg',
                    ];
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return collect(PortalFallbackData::researchers())->firstWhere('slug', $slug);
    }

    public function facilities(): Collection
    {
        if ($this->hasTable('facilities')) {
            try {
                $rows = Facility::query()->orderBy('id')->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn ($f) => [
                        'slug' => $f->slug,
                        'nama' => $f->nama,
                        'kategori' => $f->kategori,
                        'deskripsi' => $f->deskripsi,
                        'gambar' => $f->gambar ?: 'images/fasilitas_lab_ai.jpg',
                    ]);
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return collect(PortalFallbackData::facilities());
    }

    public function posts(string $tipe = '', string $keyword = '', int $perPage = 10, string $path = '/berita'): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        if ($this->hasTable('posts')) {
            try {
                if (Post::query()->exists()) {
                    $query = Post::query()->with('user')->orderByDesc('published_at')->orderByDesc('id');
                    if (in_array($tipe, ['berita', 'pengumuman'], true)) {
                        $query->where('tipe', $tipe);
                    }
                    if ($keyword !== '') {
                        $query->where(function ($q) use ($keyword) {
                            $q->whereLike('judul', "%{$keyword}%")
                                ->orWhereLike('ringkasan', "%{$keyword}%")
                                ->orWhereLike('isi', "%{$keyword}%");
                        });
                    }
                    $paginator = $query->paginate($perPage)->withQueryString();
                    $mapped = collect($paginator->items())->map(fn ($p) => [
                        'slug' => $p->slug,
                        'tipe' => $p->tipe,
                        'judul' => $p->judul,
                        'ringkasan' => $p->ringkasan,
                        'isi' => $p->isi,
                        'gambar' => $p->gambar,
                        'published_at' => (string) $p->getRawOriginal('published_at'),
                    ]);

                    return new LengthAwarePaginator(
                        $mapped,
                        $paginator->total(),
                        $perPage,
                        $paginator->currentPage(),
                        ['path' => $path, 'query' => request()->query()]
                    );
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        $items = collect(PortalFallbackData::posts())->sortByDesc('published_at')->values();
        if (in_array($tipe, ['berita', 'pengumuman'], true)) {
            $items = $items->where('tipe', $tipe);
        }
        if ($keyword !== '') {
            $needle = mb_strtolower($keyword);
            $items = $items->filter(fn ($p) =>
                str_contains(mb_strtolower($p['judul']), $needle) ||
                str_contains(mb_strtolower($p['ringkasan']), $needle) ||
                str_contains(mb_strtolower($p['isi']), $needle)
            );
        }

        return $this->paginateCollection($items->values(), $perPage, $page, $path);
    }

    public function findPost(string $slug): ?array
    {
        if ($this->hasTable('posts')) {
            try {
                $p = Post::query()->with('user')->where('slug', $slug)->first();
                if ($p) {
                    return [
                        'slug' => $p->slug,
                        'tipe' => $p->tipe,
                        'judul' => $p->judul,
                        'ringkasan' => $p->ringkasan,
                        'isi' => $p->isi,
                        'gambar' => $p->gambar,
                        'published_at' => (string) $p->getRawOriginal('published_at'),
                    ];
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return collect(PortalFallbackData::posts())->firstWhere('slug', $slug);
    }

    public function testimonials(): Collection
    {
        if ($this->hasTable('testimonials')) {
            try {
                $rows = Testimonial::query()->orderBy('id')->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn ($t) => [
                        'nama' => $t->nama,
                        'peran' => $t->peran,
                        'isi' => $t->isi,
                        'foto' => $t->foto,
                    ]);
                }
            } catch (Throwable) {
                // fallback below
            }
        }

        return collect(PortalFallbackData::testimonials());
    }

    private function paginateCollection(Collection $items, int $perPage, int $page, string $path): LengthAwarePaginator
    {
        $total = $items->count();
        $slice = $items->forPage($page, $perPage)->values();

        return new LengthAwarePaginator(
            $slice,
            $total,
            $perPage,
            $page,
            [
                'path' => $path,
                'query' => request()->query(),
            ]
        );
    }

    public function siteLinks(): Collection
    {
        if ($this->hasTable('site_links')) {
            try {
                return SiteLink::query()->orderBy('kelompok')->orderBy('urutan')->orderBy('id')->get();
            } catch (Throwable) {
                return collect();
            }
        }
        return collect();
    }
}
