<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalFallbackData::faculties() as $item) {
            Faculty::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'nama' => $item['nama'],
                    'dekan' => $item['dekan'] ?? null,
                    'deskripsi' => $item['sejarah'] ?? ($item['ringkasan'] ?? null),
                    'gambar' => $item['gambar'] ?? null,
                ]
            );
        }
    }
}