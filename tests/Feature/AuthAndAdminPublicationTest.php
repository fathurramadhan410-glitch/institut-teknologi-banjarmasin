<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAdminPublicationTest extends TestCase
{
    use RefreshDatabase;

    private function seedResearchersAndPublications(): Researcher
    {
        $this->seed(\Database\Seeders\ResearcherSeeder::class);
        $this->seed(\Database\Seeders\PublicationSeeder::class);

        return Researcher::query()->where('slug', 'bambang-wijaya')->firstOrFail();
    }

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_login_page_dapat_diakses(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Login Portal')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_user_dapat_login_dan_logout(): void
    {
        $user = $this->makeUser('editor');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.publications.index'));
        $this->assertAuthenticatedAs($user);

        $logout = $this->post('/logout');
        $logout->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_editor_ditolak_mengakses_manajemen_pengguna(): void
    {
        $editor = $this->makeUser('editor');

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertStatus(403);
    }

    public function test_admin_dapat_mengakses_dan_mengelola_manajemen_pengguna(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Tambah Pengguna');

        $this->actingAs($admin)
            ->get('/admin/users/create')
            ->assertStatus(200)
            ->assertSee('Simpan Pengguna');
    }

    public function test_admin_dapat_melakukan_crud_riset_publikasi(): void
    {
        $admin = $this->makeUser('admin');
        $researcher = $this->seedResearchersAndPublications();

        $this->actingAs($admin)
            ->get('/admin/riset')
            ->assertStatus(200)
            ->assertSee('Riset & Publikasi');

        $store = $this->actingAs($admin)->post('/admin/riset', [
            'researcher_id' => $researcher->id,
            'kategori' => 'riset',
            'tahun' => 2026,
            'judul' => 'Riset Uji CRUD Portal ITB',
            'slug' => 'riset-uji-crud-portal-itb',
            'abstrak' => 'Ini adalah abstrak pengujian CRUD modul riset dan publikasi pada portal ITB Banjarmasin.',
            'tautan_eksternal' => 'https://example.com/riset-uji-crud',
        ]);

        $store->assertRedirect(route('admin.publications.index'));
        $this->assertDatabaseHas('publications', [
            'slug' => 'riset-uji-crud-portal-itb',
            'judul' => 'Riset Uji CRUD Portal ITB',
            'kategori' => 'riset',
        ]);

        $publication = Publication::query()->where('slug', 'riset-uji-crud-portal-itb')->firstOrFail();

        $update = $this->actingAs($admin)->put('/admin/riset/' . $publication->id, [
            'researcher_id' => $researcher->id,
            'kategori' => 'publikasi',
            'tahun' => 2025,
            'judul' => 'Riset Uji CRUD Portal ITB (Update)',
            'slug' => 'riset-uji-crud-portal-itb',
            'abstrak' => 'Abstrak diperbarui untuk memastikan fitur update CRUD berjalan dengan benar.',
            'tautan_eksternal' => 'https://example.com/riset-uji-crud-update',
        ]);

        $update->assertRedirect(route('admin.publications.index'));
        $this->assertDatabaseHas('publications', [
            'id' => $publication->id,
            'judul' => 'Riset Uji CRUD Portal ITB (Update)',
            'kategori' => 'publikasi',
            'tahun' => 2025,
        ]);

        $delete = $this->actingAs($admin)->delete('/admin/riset/' . $publication->id);
        $delete->assertRedirect(route('admin.publications.index'));
        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
    }

    public function test_halaman_publik_riset_menampilkan_data_dari_database(): void
    {
        $this->seedResearchersAndPublications();

        $this->get('/riset')
            ->assertStatus(200)
            ->assertSee('Riset dan Publikasi Dosen ITB Banjarmasin')
            ->assertSee('Pemodelan Hidrodinamika dan Peta Risiko Banjir Rob Perkotaan Banjarmasin');

        $this->get('/riset/pemodelan-hidrodinamika-banjir-rob-banjarmasin')
            ->assertStatus(200)
            ->assertSee('Prof. Dr. Ir. Bambang Wijaya, M.T.')
            ->assertSee('Simulasi numerik pola arus Sungai Barito');
    }

    public function test_detail_publikasi_baru_dari_db_tidak_menukar_kpi_dan_metrics(): void
    {
        $researcher = $this->seedResearchersAndPublications();

        Publication::query()->create([
            'researcher_id' => $researcher->id,
            'kategori' => 'riset',
            'tahun' => 2026,
            'judul' => 'Publikasi Baru Tanpa Entri Fallback',
            'slug' => 'publikasi-baru-tanpa-entri-fallback',
            'abstrak' => 'Abstrak publikasi baru untuk memverifikasi pemetaan indikator.',
            'tautan_eksternal' => 'https://example.com/publikasi-baru',
        ]);

        $this->get('/riset/publikasi-baru-tanpa-entri-fallback')
            ->assertStatus(200)
            ->assertSee('Publikasi Baru Tanpa Entri Fallback')
            ->assertSee('Skor Dampak')
            ->assertSee('Akurasi/Keberhasilan')
            ->assertDontSee('Hibah%')
            ->assertDontSee('Aktif%')
            ->assertDontSee('width: Hibah%', false);
    }
}
