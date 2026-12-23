<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $profile = PortalFallbackData::profile();
        $pages = [
            ['key' => 'sambutan', 'slug' => 'sambutan', 'judul' => $profile['sambutan_judul'], 'isi' => $profile['sambutan_isi'], 'gambar' => $profile['rektor_foto'] ?? null],
            ['key' => 'sejarah', 'slug' => 'sejarah', 'judul' => 'Sejarah Institut Teknologi Banjarmasin', 'isi' => $profile['sejarah'], 'gambar' => null],
            ['key' => 'visi-misi', 'slug' => 'visi-misi', 'judul' => 'Visi & Misi', 'isi' => $profile['visi'] . "\n\nMisi:\n- " . implode("\n- ", $profile['misi']), 'gambar' => null],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['key' => $page['key']], $page);
        }
    }
}