<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\User;
use App\Support\PortalMedia;
use Database\Seeders\FacultySeeder;
use Database\Seeders\SekolahPascasarjanaFacultySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PascasarjanaFacultySyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_sekolah_pascasarjana_tampil_di_admin_dan_publik_tepat_satu_kali(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $this->seed(SekolahPascasarjanaFacultySeeder::class);
        $this->seed(SekolahPascasarjanaFacultySeeder::class);
        $this->assertSame(1, Faculty::query()->where('slug', 'sekolah-pascasarjana-dan-interdisiplin')->count());

        $row = Faculty::query()->where('slug', 'sekolah-pascasarjana-dan-interdisiplin')->firstOrFail();
        $fotoUrl = PortalMedia::url($row->cover_path);

        $this->actingAs($admin)->get(route('admin.faculties.index'))
            ->assertStatus(200)
            ->assertSee('Sekolah Pascasarjana dan Interdisiplin');

        foreach ([route('home'), route('fakultas.index')] as $url) {
            $html = $this->get($url)->assertStatus(200)->getContent();
            $this->assertSame(1, substr_count($html, 'Sekolah Pascasarjana dan Interdisiplin'), $url);
            $this->assertSame(1, substr_count($html, 'src="' . e($fotoUrl) . '"'), $url);
        }

        $this->get(route('fakultas.show', $row->slug))->assertRedirect(route('pascasarjana.index'));
    }

    public function test_grid_lima_fakultas_dan_blok_pascasarjana_tunggal_mengarah_ke_halaman_asli(): void
    {
        $this->seed(FacultySeeder::class);
        $this->seed(SekolahPascasarjanaFacultySeeder::class);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->assertSame(6, Faculty::query()->count());
        $this->actingAs($admin)->get(route('admin.faculties.index'))->assertStatus(200);

        $home = $this->get(route('home'))->assertStatus(200)->getContent();
        $this->assertSame(5, substr_count($home, 'Lihat Detail Fakultas'));
        $this->assertSame(1, substr_count($home, 'Info Penerimaan S2 &amp; S3'));
        $this->assertStringContainsString('href="' . e(route('pascasarjana.index')) . '"', $home);

        $index = $this->get(route('fakultas.index'))->assertStatus(200)->getContent();
        $this->assertSame(5, substr_count($index, 'Lihat Detail &amp; Program Studi'));
        $this->assertSame(1, substr_count($index, 'Sekolah Pascasarjana dan Interdisiplin'));

        $row = Faculty::query()->where('nama', 'Sekolah Pascasarjana dan Interdisiplin')->firstOrFail();
        $this->get(route('fakultas.show', $row->slug))->assertRedirect(route('pascasarjana.index'));

        $pasca = $this->get(route('pascasarjana.index'))->assertStatus(200)->getContent();
        $this->assertStringContainsString('B. Sekolah Interdisiplin', $pasca);
        $this->assertStringNotContainsString('Sekolah Pascasarjana dan Interdisiplin', $pasca);
    }

    public function test_baris_pascasarjana_dengan_slug_lain_tetap_tidak_muncul_di_loop_fakultas(): void
    {
        Faculty::query()->create([
            'nama' => 'Sekolah Pascasarjana dan Interdisiplin',
            'slug' => 'sekolah-pascasarjana',
            'gambar' => 'images/pascasarjana_gedung.jpg',
            'cover_path' => 'images/pascasarjana_gedung.jpg',
        ]);

        $home = $this->get(route('home'))->assertStatus(200)->getContent();
        $this->assertSame(1, substr_count($home, 'Sekolah Pascasarjana dan Interdisiplin'));
        $this->assertSame(0, substr_count($home, 'Lihat Detail Fakultas'));
        $this->assertStringContainsString('href="' . e(route('pascasarjana.index')) . '"', $home);
    }
}
