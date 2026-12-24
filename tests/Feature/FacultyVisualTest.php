<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\User;
use App\Support\PortalMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class FacultyVisualTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);
    }

    private function diskPath(string $url, string $folder): string
    {
        return $folder . '/' . Str::after($url, '/' . $folder . '/');
    }

    public function test_beranda_tidak_menampilkan_foto_dekan_dan_memakai_ikon_svg_default(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.faculties.store'), [
            'nama' => 'Fakultas Teknik',
            'slug' => 'ft',
            'dekan' => 'Prof. Dr. Ir. Bambang Wijaya, M.T.',
            'gambar_file' => UploadedFile::fake()->image('dekan-ft.jpg'),
        ])->assertSessionHas('status')->assertSessionMissing('error');

        $faculty = Faculty::query()->firstOrFail();
        $dekanUrl = PortalMedia::url($faculty->gambar);
        $this->assertStringContainsString('/fakultas/', $dekanUrl);
        $this->assertNull($faculty->cover_path);

        $home = $this->get(route('home'));
        $home->assertStatus(200)
            ->assertSee('Struktur Akademik')
            ->assertDontSee('src="' . e($dekanUrl) . '"', false)
            ->assertDontSee('images/dekan_ft.jpg', false)
            ->assertSee('Ikon FT', false)
            ->assertSee('<svg viewBox="0 0 64 64"', false)
            ->assertSee('Info Penerimaan S2 &amp; S3', false);

        $detail = $this->get(route('fakultas.show', $faculty->slug));
        $detail->assertStatus(200)
            ->assertSee('src="' . e($dekanUrl) . '"', false)
            ->assertSee('object-cover object-top', false);
    }

    public function test_admin_memisahkan_input_logo_fakultas_dan_foto_dekan_serta_keduanya_tersimpan(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.faculties.create'))
            ->assertStatus(200)
            ->assertSee('Logo / Gambar Fakultas (Kartu Beranda)')
            ->assertSee('Foto Dekan (Halaman Detail)')
            ->assertSee('name="cover_file"', false)
            ->assertSee('name="gambar_file"', false);

        $this->actingAs($admin)->post(route('admin.faculties.store'), [
            'nama' => 'Fakultas Teknologi Informasi',
            'dekan' => 'Dr. Ir. Ratna Dewi, M.Kom.',
            'cover_file' => UploadedFile::fake()->image('logo-fti.png'),
            'gambar_file' => UploadedFile::fake()->image('dekan-fti.jpg'),
        ])->assertRedirect(route('admin.faculties.index'))
            ->assertSessionHas('status')
            ->assertSessionMissing('error');

        $faculty = Faculty::query()->firstOrFail();
        $coverUrl = PortalMedia::url($faculty->cover_path);
        $dekanUrl = PortalMedia::url($faculty->gambar);

        $this->assertStringContainsString('/fakultas-cover/', $coverUrl);
        $this->assertStringContainsString('/fakultas/', $dekanUrl);
        $this->assertNotSame($coverUrl, $dekanUrl);
        Storage::disk($disk)->assertExists($this->diskPath($coverUrl, 'fakultas-cover'));
        Storage::disk($disk)->assertExists($this->diskPath($dekanUrl, 'fakultas'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('src="' . e($coverUrl) . '"', false)
            ->assertSee('object-contain', false)
            ->assertDontSee('src="' . e($dekanUrl) . '"', false);

        $this->get(route('fakultas.index'))
            ->assertStatus(200)
            ->assertSee('src="' . e($coverUrl) . '"', false)
            ->assertDontSee('src="' . e($dekanUrl) . '"', false);

        $this->get(route('fakultas.show', $faculty->slug))
            ->assertStatus(200)
            ->assertSee('src="' . e($dekanUrl) . '"', false)
            ->assertDontSee('src="' . e($coverUrl) . '"', false);

        $this->actingAs($admin)->get(route('admin.faculties.edit', $faculty))
            ->assertStatus(200)
            ->assertSee('src="' . e($coverUrl) . '"', false)
            ->assertSee('src="' . e($dekanUrl) . '"', false);
    }

    public function test_ganti_cover_tanpa_file_dekan_baru_mempertahankan_foto_dekan(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.faculties.store'), [
            'nama' => 'Fakultas Ekonomi dan Bisnis',
            'cover_file' => UploadedFile::fake()->image('logo-lama.png'),
            'gambar_file' => UploadedFile::fake()->image('dekan-feb.jpg'),
        ])->assertSessionHas('status');

        $faculty = Faculty::query()->firstOrFail();
        $firstCover = $faculty->cover_path;
        $dekan = $faculty->gambar;

        $this->actingAs($admin)->put(route('admin.faculties.update', $faculty), [
            'nama' => 'Fakultas Ekonomi dan Bisnis',
            'cover_file' => UploadedFile::fake()->image('logo-baru.webp'),
        ])->assertRedirect(route('admin.faculties.index'))->assertSessionHas('status');

        $faculty->refresh();
        $this->assertSame($dekan, $faculty->gambar);
        $this->assertNotSame($firstCover, $faculty->cover_path);
        Storage::disk($disk)->assertMissing($this->diskPath($firstCover, 'fakultas-cover'));
        Storage::disk($disk)->assertExists($this->diskPath($faculty->cover_path, 'fakultas-cover'));
        Storage::disk($disk)->assertExists($this->diskPath($dekan, 'fakultas'));
    }

    public function test_fallback_lima_fakultas_tidak_memakai_foto_dekan(): void
    {
        $home = $this->get(route('home'));
        $home->assertStatus(200)
            ->assertSee('Fakultas Pertambangan dan Perminyakan')
            ->assertSee('Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)')
            ->assertDontSee('images/dekan_ft.jpg', false)
            ->assertDontSee('images/dekan_fti.jpg', false)
            ->assertDontSee('images/dekan_feb.jpg', false)
            ->assertDontSee('images/dekan_fpp.jpg', false)
            ->assertDontSee('images/dekan_fmipa.jpg', false)
            ->assertSee('Ikon FT', false)
            ->assertSee('Ikon FTI', false)
            ->assertSee('Ikon FEB', false)
            ->assertSee('Ikon FPP', false)
            ->assertSee('Ikon FMIPA', false);
    }
}
