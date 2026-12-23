<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_semua_halaman_publik_dapat_diakses(): void
    {
        $routes = [
            '/',
            '/profil',
            '/fakultas',
            '/fakultas/fmipa',
            '/prodi',
            '/program-studi',
            '/prodi/ilmu-komputer',
            '/pascasarjana',
            '/pascasarjana/magister-teknik-informatika',
            '/riset',
            '/dosen',
            '/fasilitas',
            '/berita',
            '/berita/itb-banjarmasin-gelar-simposium-nasional-rekayasa-lahan-basah-ai',
            '/login',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_pencarian_dan_filter_riset_berfungsi(): void
    {
        $this->get('/riset?q=Barito')
            ->assertStatus(200)
            ->assertSee('Sungai Barito');

        $this->get('/riset?dosen=ahmad-fauzi')
            ->assertStatus(200)
            ->assertSee('Dr. Eng. Ahmad Fauzi, M.T.');

        $this->get('/riset?kategori=publikasi&tahun=2026')
            ->assertStatus(200)
            ->assertSee('Banjir Rob');
    }

    public function test_filter_prodi_dan_paginasi_berjalan(): void
    {
        $this->get('/prodi?fakultas=fmipa&jenjang=S1')
            ->assertStatus(200)
            ->assertSee('Ilmu Komputer')
            ->assertSee('Kimia');

        $this->get('/dosen?page=2')
            ->assertStatus(200)
            ->assertSee('Dr. Arif Hidayat, M.T.');

        $this->get('/berita?tipe=pengumuman')
            ->assertStatus(200)
            ->assertSee('Jadwal Pengisian KRS');
    }

    public function test_slug_tidak_ditemukan_menghasilkan_404(): void
    {
        $this->get('/fakultas/tidak-ada')->assertStatus(404);
        $this->get('/prodi/tidak-ada')->assertStatus(404);
        $this->get('/berita/tidak-ada')->assertStatus(404);
    }
}
