<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Faculty;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make('password123'),
        ]);
    }

    private function modules(): array
    {
        return [
            [
                'route' => 'admin.posts',
                'model' => Post::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'berita',
                'data' => ['judul' => 'Berita Uji Gambar', 'tipe' => 'berita', 'isi' => 'Isi berita uji unggah gambar.'],
            ],
            [
                'route' => 'admin.facilities',
                'model' => Facility::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'fasilitas',
                'data' => ['nama' => 'Fasilitas Uji Gambar'],
            ],
            [
                'route' => 'admin.hero-slides',
                'model' => HeroSlide::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'hero-slides',
                'data' => ['judul' => 'Hero Uji Gambar'],
            ],
            [
                'route' => 'admin.testimonials',
                'model' => Testimonial::class,
                'column' => 'foto',
                'field' => 'foto_file',
                'folder' => 'testimoni',
                'data' => ['nama' => 'Testimoni Uji Foto', 'isi' => 'Isi testimoni uji unggah foto.'],
            ],
            [
                'route' => 'admin.faculties',
                'model' => Faculty::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'fakultas',
                'data' => ['nama' => 'Fakultas Uji Gambar'],
            ],
            [
                'route' => 'admin.study-programs',
                'model' => StudyProgram::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'prodi',
                'data' => ['nama' => 'Prodi Uji Gambar', 'jenjang' => 'S1'],
            ],
            [
                'route' => 'admin.pages',
                'model' => Page::class,
                'column' => 'gambar',
                'field' => 'gambar_file',
                'folder' => 'halaman',
                'data' => ['key' => 'halaman-uji-gambar', 'judul' => 'Halaman Uji Gambar'],
            ],
        ];
    }

    private function diskPath(string $url, string $folder): string
    {
        return $folder . '/' . Str::after($url, '/' . $folder . '/');
    }

    public function test_ketujuh_modul_menyediakan_form_upload_dan_menyimpan_gambar_ke_disk(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        foreach ($this->modules() as $module) {
            $create = $this->actingAs($admin)->get(route($module['route'] . '.create'));
            $create->assertStatus(200)
                ->assertSee('enctype="multipart/form-data"', false)
                ->assertSee('type="file"', false)
                ->assertSee('name="' . $module['field'] . '"', false)
                ->assertDontSee('Gambar (path/url)');

            $this->actingAs($admin)
                ->post(route($module['route'] . '.store'), $module['data'] + [
                    $module['field'] => UploadedFile::fake()->image('gambar-uji.jpg'),
                ])
                ->assertRedirect(route($module['route'] . '.index'))
                ->assertSessionHas('status')
                ->assertSessionMissing('error');

            $row = ($module['model'])::query()->latest('id')->firstOrFail();
            $url = (string) $row->{$module['column']};
            $this->assertStringContainsString('/' . $module['folder'] . '/', $url);
            $this->assertNotSame('gambar-uji.jpg', basename($this->diskPath($url, $module['folder'])));
            $this->assertMatchesRegularExpression('/^[A-Za-z0-9_-]{32,}\.(jpg|jpeg|png|webp)$/i', basename($this->diskPath($url, $module['folder'])));

            $path = $this->diskPath($url, $module['folder']);
            Storage::disk($disk)->assertExists($path);

            $edit = $this->actingAs($admin)->get(route($module['route'] . '.edit', $row));
            $edit->assertStatus(200)
                ->assertSee('enctype="multipart/form-data"', false)
                ->assertSee('type="file"', false)
                ->assertSee('src="' . e(\App\Support\PortalMedia::url($url)) . '"', false);
        }
    }

    public function test_update_tanpa_file_baru_mempertahankan_gambar_lama(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Berita Tetap Gambar',
            'tipe' => 'berita',
            'isi' => 'Isi berita uji Upload.',
            'gambar_file' => UploadedFile::fake()->image('pertama.jpg'),
        ])->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');

        $post = Post::query()->firstOrFail();
        $original = $post->gambar;

        $this->actingAs($admin)->put('/admin/berita/' . $post->id, [
            'judul' => 'Berita Tetap Gambar (Update)',
            'tipe' => 'berita',
            'isi' => 'Isi berita uji update tanpa gambar baru.',
        ])->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');

        $post->refresh();
        $this->assertSame($original, $post->gambar);
        Storage::disk($disk)->assertExists($this->diskPath($original, 'berita'));
    }

    public function test_ganti_dan_hapus_file_lama_aman_untuk_path_storage_dan_path_legacy(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/fasilitas', [
            'nama' => 'Lab Uji Hapus File',
            'gambar_file' => UploadedFile::fake()->image('lama.png'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->firstOrFail();
        $firstPath = $this->diskPath($facility->gambar, 'fasilitas');
        Storage::disk($disk)->assertExists($firstPath);

        $this->actingAs($admin)->put('/admin/fasilitas/' . $facility->id, [
            'nama' => 'Lab Uji Hapus File',
            'gambar_file' => UploadedFile::fake()->image('baru.webp'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $secondPath = $this->diskPath($facility->gambar, 'fasilitas');
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk($disk)->assertMissing($firstPath);
        Storage::disk($disk)->assertExists($secondPath);

        $this->actingAs($admin)->delete('/admin/fasilitas/' . $facility->id)
            ->assertRedirect(route('admin.facilities.index'));
        Storage::disk($disk)->assertMissing($secondPath);

        foreach (['C:\\Users\\Admin\\Pictures\\foto.jpg', 'https://example.com/berita/lama.jpg'] as $legacy) {
            $legacyPost = Post::query()->create([
                'judul' => 'Berita Legacy ' . Str::random(5),
                'slug' => 'berita-legacy-' . Str::lower(Str::random(6)),
                'tipe' => 'berita',
                'isi' => 'Isi berita dengan path lama.',
                'gambar' => $legacy,
            ]);

            $this->actingAs($admin)->put('/admin/berita/' . $legacyPost->id, [
                'judul' => 'Berita Legacy Update',
                'tipe' => 'berita',
                'isi' => 'Isi berita dengan path lama diperbarui.',
            ])->assertRedirect(route('admin.posts.index'));

            $this->assertSame($legacy, $legacyPost->fresh()->gambar);
            $this->actingAs($admin)->delete('/admin/berita/' . $legacyPost->id)
                ->assertRedirect(route('admin.posts.index'));
        }
    }

    public function test_validasi_menolak_file_yang_bukan_gambar(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Berita File Invalid',
            'tipe' => 'berita',
            'isi' => 'Isi berita uji validasi file.',
            'gambar_file' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors(['gambar_file']);

        $this->assertDatabaseMissing('posts', ['judul' => 'Berita File Invalid']);
    }

    public function test_gagal_upload_s3_menampilkan_flash_error_bukan_redirect_diam(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $originalManager = Storage::getFacadeRoot();
        Storage::shouldReceive('disk')->withArgs(fn ($name) => $name === null || $name === $disk)
            ->andThrow(new \RuntimeException('S3 menolak tulis'));
        $admin = $this->makeUser('admin');

        try {
            $this->actingAs($admin)
                ->from(route('admin.posts.edit', 1))
                ->post(route('admin.posts.store'), [
                    'judul' => 'Berita Gagal Upload',
                    'tipe' => 'berita',
                    'isi' => 'Isi berita gagal upload.',
                    'gambar_file' => UploadedFile::fake()->image('gagal.jpg'),
                ])
                ->assertRedirect(route('admin.posts.edit', 1))
                ->assertSessionHas('error', 'Gagal mengunggah gambar ke penyimpanan. Periksa koneksi storage lalu coba lagi.')
                ->assertSessionMissing('status');

            $this->assertDatabaseMissing('posts', ['judul' => 'Berita Gagal Upload']);
        } finally {
            Storage::swap($originalManager);
        }
    }

    public function test_berita_dan_pengumuman_menampilkan_gambar_masing_masing_tidak_kembar(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'judul' => 'Berita Gambar Satu',
            'tipe' => 'berita',
            'isi' => 'Isi berita satu.',
            'gambar_file' => UploadedFile::fake()->image('berita-satu.jpg'),
        ])->assertSessionHas('status');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'judul' => 'Pengumuman Gambar Dua',
            'tipe' => 'pengumuman',
            'isi' => 'Isi pengumuman dua.',
            'gambar_file' => UploadedFile::fake()->image('pengumuman-dua.png'),
        ])->assertSessionHas('status');

        $berita = Post::query()->where('tipe', 'berita')->firstOrFail();
        $pengumuman = Post::query()->where('tipe', 'pengumuman')->firstOrFail();

        $this->assertNotSame($berita->gambar, $pengumuman->gambar);

        $response = $this->get(route('berita.index'));
        $response->assertStatus(200)
            ->assertSee('src="' . e(\App\Support\PortalMedia::url($berita->gambar)) . '"', false)
            ->assertSee('src="' . e(\App\Support\PortalMedia::url($pengumuman->gambar)) . '"', false)
            ->assertDontSee('src="' . e(asset('images/berita_kampus.jpg')) . '"', false);

        $beritaShow = $this->get(route('berita.show', $berita->slug));
        $beritaShow->assertSee('src="' . e(\App\Support\PortalMedia::url($berita->gambar)) . '"', false);

        $pengumumanShow = $this->get(route('berita.show', $pengumuman->slug));
        $pengumumanShow->assertSee('src="' . e(\App\Support\PortalMedia::url($pengumuman->gambar)) . '"', false)
            ->assertDontSee('src="' . e(\App\Support\PortalMedia::url($berita->gambar)) . '"', false);
    }

    public function test_upload_gambar_lebih_besar_dari_2mb_diterima(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'judul' => 'Berita Gambar 3MB',
            'tipe' => 'berita',
            'isi' => 'Isi berita gambar besar.',
            'gambar_file' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');

        $post = Post::query()->firstOrFail();
        Storage::disk($disk)->assertExists($this->diskPath($post->gambar, 'berita'));
    }
}
