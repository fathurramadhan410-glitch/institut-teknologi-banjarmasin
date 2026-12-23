<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_values(PortalFallbackData::heroSlides()) as $i => $item) {
            HeroSlide::query()->updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'subjudul' => $item['subjudul'] ?? null,
                    'gambar' => $item['gambar'] ?? null,
                    'tautan' => $item['tautan'] ?? null,
                    'urutan' => $i + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}