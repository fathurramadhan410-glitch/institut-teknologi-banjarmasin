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
                ->assertRedirect(route($module['route'] . '.index'));

            $row = ($module['model'])::query()->latest('id')->firstOrFail();
            $url = (string) $row->{$module['column']};
            $this->assertStringContainsString('/' . $module['folder'] . '/', $url);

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
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->firstOrFail();
        $original = $post->gambar;

        $this->actingAs($admin)->put('/admin/berita/' . $post->id, [
            'judul' => 'Berita Tetap Gambar (Update)',
            'tipe' => 'berita',
            'isi' => 'Isi berita uji update tanpa gambar baru.',
        ])->assertRedirect(route('admin.posts.index'));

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
}
