<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase2StructureTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_editor_mengakses_modul_konten_dan_ditolak_pada_modul_admin(): void
    {
        $editor = $this->makeUser('editor');

        foreach ([
            '/admin', '/admin/riset', '/admin/peneliti', '/admin/berita',
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertStatus(200);
        }

        foreach ([
            '/admin/users', '/admin/site-links', '/admin/pages',
            '/admin/fakultas', '/admin/prodi',
            '/admin/fasilitas', '/admin/hero-slides', '/admin/testimoni',
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertStatus(403);
        }
    }

    public function test_admin_crud_berita_dengan_slug_unik_dan_tampil_di_publik(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Pembukaan Laboratorium Baru',
            'tipe' => 'berita',
            'ringkasan' => 'Fasilitas riset terbaru di kampus ITB Banjarmasin.',
            'isi' => 'Laboratorium baru diresmikan untuk mendukung riset dosen dan mahasiswa.',
            'published_at' => '2026-12-20 09:00',
        ])->assertRedirect(route('admin.posts.index'));

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Pembukaan Laboratorium Baru',
            'tipe' => 'pengumuman',
            'isi' => 'Pengumuman tambahan terkait pembukaan laboratorium.',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'pembukaan-laboratorium-baru']);
        $this->assertDatabaseHas('posts', ['slug' => 'pembukaan-laboratorium-baru-2']);

        $this->get('/berita')
            ->assertStatus(200)
            ->assertSee('Pembukaan Laboratorium Baru');

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Judul Tanpa Isi',
            'tipe' => 'berita',
        ])->assertSessionHasErrors(['isi']);

        $post = Post::query()->where('slug', 'pembukaan-laboratorium-baru-2')->firstOrFail();
        $this->actingAs($admin)->put('/admin/berita/' . $post->id, [
            'judul' => 'Pembukaan Laboratorium Baru (Revisi)',
            'tipe' => 'pengumuman',
            'isi' => 'Isi revisi pengumuman laboratorium.',
        ])->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'judul' => 'Pembukaan Laboratorium Baru (Revisi)']);

        $this->actingAs($admin)->delete('/admin/berita/' . $post->id)
            ->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_crud_fakultas_prodi_pages_dan_site_links(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/fakultas', [
            'nama' => 'Fakultas Teknologi Uji',
            'dekan' => 'Dr. Uji Coba',
            'deskripsi' => 'Fakultas untuk pengujian struktur database.',
        ])->assertRedirect(route('admin.faculties.index'));
        $faculty = Faculty::query()->where('slug', 'fakultas-teknologi-uji')->firstOrFail();
        $this->assertDatabaseHas('faculties', ['id' => $faculty->id]);

        $this->actingAs($admin)->post('/admin/prodi', [
            'faculty_id' => $faculty->id,
            'nama' => 'Teknik Uji Lingkungan',
            'jenjang' => 'S1',
            'akreditasi' => 'A',
            'is_pascasarjana' => false,
        ])->assertRedirect(route('admin.study-programs.index'));
        $program = StudyProgram::query()->where('slug', 'teknik-uji-lingkungan')->firstOrFail();
        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'faculty_id' => $faculty->id]);

        $this->actingAs($admin)->post('/admin/pages', [
            'key' => 'sambutan',
            'judul' => 'Sambutan Rektor Hasil Update',
            'isi' => 'Pesan sambutan yang diambil langsung dari tabel pages.',
        ])->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', ['key' => 'sambutan', 'slug' => 'sambutan']);

        $this->get('/profil')
            ->assertStatus(200)
            ->assertSee('Sambutan Rektor Hasil Update');

        $this->actingAs($admin)->post('/admin/site-links', [
            'label' => 'Portal Uji',
            'url' => 'https://example.com/portal-uji',
            'kelompok' => 'sistem',
            'urutan' => 9,
        ])->assertRedirect(route('admin.site-links.index'));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Portal Uji');

        $this->actingAs($admin)->put('/admin/prodi/' . $program->id, [
            'faculty_id' => $faculty->id,
            'nama' => 'Teknik Uji Lingkungan (Update)',
            'jenjang' => 'S2',
            'akreditasi' => 'B',
            'is_pascasarjana' => true,
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'jenjang' => 'S2',
            'is_pascasarjana' => true,
        ]);

        $this->actingAs($admin)->delete('/admin/prodi/' . $program->id)
            ->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        $this->actingAs($admin)->delete('/admin/fakultas/' . $faculty->id)
            ->assertRedirect(route('admin.faculties.index'));
        $this->assertDatabaseMissing('faculties', ['id' => $faculty->id]);
    }

    public function test_admin_crud_fasilitas_dan_slug_unik_serta_editor_ditolak(): void
    {
        $admin = $this->makeUser('admin');
        $editor = $this->makeUser('editor');

        $this->actingAs($editor)->get('/admin/fasilitas')->assertStatus(403);
        $this->actingAs($editor)->post('/admin/fasilitas', [
            'nama' => 'Lab Riset Terpadu',
            'kategori' => 'laboratorium',
        ])->assertStatus(403);

        $this->actingAs($admin)->post('/admin/fasilitas', [
            'nama' => 'Lab Riset Terpadu',
            'kategori' => 'laboratorium',
        ])->assertRedirect(route('admin.facilities.index'));
        $this->actingAs($admin)->post('/admin/fasilitas', [
            'nama' => 'Lab Riset Terpadu',
            'kategori' => 'laboratorium',
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', ['slug' => 'lab-riset-terpadu']);
        $this->assertDatabaseHas('facilities', ['slug' => 'lab-riset-terpadu-2']);

        $this->get('/fasilitas')
            ->assertStatus(200)
            ->assertSee('Lab Riset Terpadu');
    }

    public function test_dashboard_admin_dan_editor_menampilkan_statistik_sesuai_role(): void
    {
        $admin = $this->makeUser('admin');
        $editor = $this->makeUser('editor');

        Post::query()->create([
            'user_id' => $admin->id, 'judul' => 'Berita Uji', 'slug' => 'berita-uji',
            'tipe' => 'berita', 'isi' => 'Isi berita uji.', 'published_at' => '2026-12-20',
        ]);
        Post::query()->create([
            'user_id' => $admin->id, 'judul' => 'Pengumuman Uji', 'slug' => 'pengumuman-uji',
            'tipe' => 'pengumuman', 'isi' => 'Isi pengumuman uji.', 'published_at' => '2026-12-21',
        ]);
        $researcher = \App\Models\Researcher::query()->create([
            'slug' => 'dosen-uji', 'nidn' => '0011223344', 'nama' => 'Dosen Uji',
        ]);
        \App\Models\Publication::query()->create([
            'researcher_id' => $researcher->id, 'slug' => 'publikasi-uji',
            'kategori' => 'publikasi', 'tahun' => 2026,
            'judul' => 'Publikasi Uji', 'abstrak' => 'Abstrak uji.',
        ]);
        $faculty = Faculty::query()->create([
            'nama' => 'Fakultas Uji Dashboard', 'slug' => 'fakultas-uji-dashboard', 'dekan' => 'Dekan Uji',
        ]);
        StudyProgram::query()->create([
            'faculty_id' => $faculty->id, 'nama' => 'Prodi Uji Dashboard',
            'slug' => 'prodi-uji-dashboard', 'jenjang' => 'S1',
        ]);

        $editorResponse = $this->actingAs($editor)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Admin')
            ->assertSee('Statistik Konten')
            ->assertSee('Berita')
            ->assertSee('Pengumuman')
            ->assertSee('Dosen & Peneliti')
            ->assertSee('Riset & Publikasi')
            ->assertDontSee('Fakultas')
            ->assertDontSee('Program Studi');
        $this->assertSame(4, substr_count($editorResponse->getContent(), 'tabular-nums">1<'));

        $adminResponse = $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Admin')
            ->assertSee('Fakultas')
            ->assertSee('Program Studi');
        $this->assertSame(6, substr_count($adminResponse->getContent(), 'tabular-nums">1<'));
    }

   public function test_editor_dapat_unggah_dan_mengganti_foto_profil_peneliti(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $editor = $this->makeUser('editor');

        $this->actingAs($editor)->post('/admin/peneliti', [
            'nama' => 'Dosen Berfoto',
            'nidn' => '9988776655',
            'foto_file' => UploadedFile::fake()->image('foto-pertama.jpg'),
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher = \App\Models\Researcher::query()->where('nidn', '9988776655')->firstOrFail();
        $firstPath = 'researchers/' . Str::after($researcher->foto, '/researchers/');
        $this->assertStringContainsString('/researchers/', $researcher->foto);
        Storage::disk($disk)->assertExists($firstPath);

        $this->actingAs($editor)->put('/admin/peneliti/' . $researcher->id, [
            'nama' => 'Dosen Berfoto',
            'nidn' => '9988776655',
            'foto_file' => UploadedFile::fake()->image('foto-kedua.png'),
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher->refresh();
        $secondPath = 'researchers/' . Str::after($researcher->foto, '/researchers/');
        $this->assertNotSame($firstPath, $secondPath);
        $this->assertStringContainsString('/researchers/', $researcher->foto);
        Storage::disk($disk)->assertExists($secondPath);
        Storage::disk($disk)->assertMissing($firstPath);
    }

    public function test_database_seeder_mengisi_semua_tabel_utama_dan_paginasi_berjalan(): void
    {
        $this->seed();

        $this->assertDatabaseHas('pages', ['key' => 'visi-misi', 'slug' => 'visi-misi']);
        $this->assertGreaterThan(0, \App\Models\HeroSlide::query()->count());
        $this->assertGreaterThan(0, Faculty::query()->count());
        $this->assertGreaterThan(0, StudyProgram::query()->count());
        $this->assertGreaterThan(0, \App\Models\Facility::query()->count());
        $this->assertGreaterThan(0, \App\Models\Testimonial::query()->count());
        $this->assertGreaterThan(0, \App\Models\SiteLink::query()->count());
        $this->assertGreaterThan(0, Post::query()->count());
        $this->assertGreaterThan(0, \App\Models\Researcher::query()->count());
        $this->assertGreaterThan(0, \App\Models\Publication::query()->count());

        $this->get('/berita?page=1')->assertStatus(200)->assertSee('Berita dan Pengumuman');
        $this->get('/dosen?page=2')->assertStatus(200);
        $this->get('/riset?page=2')->assertStatus(200);

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->get('/admin/hero-slides')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/testimoni')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/berita')->assertStatus(200);
    }

    public function test_fakultas_unit_dan_bidang_keahlian_terpisah_pada_peneliti_dan_publikasi(): void
    {
        $editor = $this->makeUser('editor');
        $faculty = Faculty::query()->create([
            'nama' => 'Fakultas Integrasi Nusantara',
            'slug' => 'fakultas-integrasi-nusantara',
            'dekan' => 'Dr. Integrasi',
        ]);

        $this->actingAs($editor)->post('/admin/peneliti', [
            'nama' => 'Dosen Integrasi',
            'nidn' => '1122334455',
            'faculty_id' => 999999,
            'bidang_keahlian' => 'Rekayasa Lahan Basah',
        ])->assertSessionHasErrors(['faculty_id']);

        $this->actingAs($editor)->post('/admin/peneliti', [
            'nama' => 'Dosen Integrasi',
            'nidn' => '1122334455',
            'faculty_id' => $faculty->id,
            'bidang_keahlian' => 'Rekayasa Lahan Basah',
        ])->assertRedirect(route('admin.researchers.index'));

        $researcher = \App\Models\Researcher::query()->where('nidn', '1122334455')->firstOrFail();
        $this->assertDatabaseHas('researchers', [
            'id' => $researcher->id,
            'faculty_id' => $faculty->id,
            'bidang_keahlian' => 'Rekayasa Lahan Basah',
        ]);

        $this->actingAs($editor)->get('/admin/peneliti')
            ->assertStatus(200)
            ->assertSee('Fakultas / Unit')
            ->assertSee('Bidang Keahlian')
            ->assertSee('Fakultas Integrasi Nusantara')
            ->assertSee('Rekayasa Lahan Basah');

        $this->actingAs($editor)->get('/admin/peneliti/' . $researcher->id . '/edit')
            ->assertStatus(200)
            ->assertSee('Fakultas / Unit')
            ->assertSee('value="' . $faculty->id . '" selected', false);

        $this->actingAs($editor)->post('/admin/riset', [
            'researcher_id' => $researcher->id,
            'kategori' => 'riset',
            'tahun' => 2026,
            'judul' => 'Riset Integrasi Lahan Basah',
            'abstrak' => 'Abstrak riset integrasi lahan basah untuk pengujian fitur.',
        ])->assertRedirect(route('admin.publications.index'));

        $publication = \App\Models\Publication::query()->where('slug', 'riset-integrasi-lahan-basah')->firstOrFail();
        $this->assertDatabaseHas('publications', [
            'id' => $publication->id,
            'researcher_id' => $researcher->id,
        ]);

        $this->actingAs($editor)->get('/admin/riset/create')
            ->assertStatus(200)
            ->assertSee('name="researcher_id"', false)
            ->assertSee('x-data', false)
            ->assertSee('Ketik nama dosen atau NIDN');

        $this->actingAs($editor)->post('/admin/riset', [
            'researcher_id' => $researcher->id,
            'kategori' => 'riset',
            'tahun' => 2026,
            'judul' => 'Riset Validasi Gagal',
            'abstrak' => 'Pendek',
        ])->assertSessionHasErrors(['abstrak']);
        $this->actingAs($editor)->get('/admin/riset/create')
            ->assertStatus(200)
            ->assertSee('selectedId: &quot;' . $researcher->id . '&quot;', false);

        $this->actingAs($editor)->get('/admin/riset/' . $publication->id . '/edit')
            ->assertStatus(200)
            ->assertSee('selectedId: &quot;' . $researcher->id . '&quot;', false)
            ->assertSee('Dosen Integrasi — NIDN 1122334455 — Fakultas Integrasi Nusantara', false);

        $this->get('/dosen')
            ->assertStatus(200)
            ->assertSee('Fakultas Integrasi Nusantara')
            ->assertSee('Rekayasa Lahan Basah')
            ->assertSee('Dosen Integrasi');

        $this->get('/riset/' . $publication->slug)
            ->assertStatus(200)
            ->assertSee('Fakultas / Unit')
            ->assertSee('Bidang Keahlian')
            ->assertSee('Fakultas Integrasi Nusantara')
            ->assertSee('Rekayasa Lahan Basah');
    }

    public function test_seeder_memetakan_fakultas_pada_peneliti(): void
    {
        $this->seed();

        $researchers = \App\Models\Researcher::query()->with('faculty')->get();
        $this->assertGreaterThan(0, $researchers->count());
        $this->assertGreaterThan(0, $researchers->whereNotNull('faculty_id')->count());

        foreach ($researchers as $researcher) {
            if ($researcher->faculty_id !== null) {
                $this->assertNotNull($researcher->faculty);
                $this->assertNotSame($researcher->bidang_keahlian, $researcher->faculty->nama);
            }
        }
    }

    public function test_site_link_request_menolak_skema_url_berbahaya(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/site-links', [
            'label' => 'Tautan Berbahaya',
            'url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['url']);

        $this->assertDatabaseMissing('site_links', ['label' => 'Tautan Berbahaya']);
    }

    public function test_database_seeder_menghasilkan_enam_unit_akademik_tanpa_duplikasi(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $faculties = Faculty::query()->orderBy('id')->pluck('slug')->all();

        $this->assertCount(6, $faculties);
        $this->assertEqualsCanonicalizing([
            'ft', 'fti', 'feb', 'fpp', 'fmipa', 'sekolah-pascasarjana-dan-interdisiplin',
        ], $faculties);
    }

    public function test_dropdown_prodi_dan_switcher_fakultas_tidak_munculkan_opsi_ganda(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->get('/prodi')
            ->assertStatus(200)
            ->assertSee('value="interdisiplin"', false)
            ->assertDontSee('>Sekolah Pascasarjana dan Interdisiplin<', false);

        $this->get('/fakultas/ft')
            ->assertStatus(200)
            ->assertDontSee('>Sekolah Pascasarjana dan Interdisiplin<', false);
    }
}