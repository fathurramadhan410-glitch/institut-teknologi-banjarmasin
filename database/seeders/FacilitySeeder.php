<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalFallbackData::facilities() as $item) {
            Facility::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'nama' => $item['nama'],
                    'kategori' => $item['kategori'] ?? null,
                    'deskripsi' => $item['deskripsi'] ?? null,
                    'gambar' => $item['gambar'] ?? null,
                ]
            );
        }
    }
}