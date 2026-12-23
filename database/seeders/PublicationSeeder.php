<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Researcher;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        $researchers = Researcher::query()->pluck('id', 'slug');

        foreach (PortalFallbackData::publications() as $item) {
            $researcherId = $researchers[$item['researcher_slug']] ?? null;
            if (!$researcherId) {
                continue;
            }

            Publication::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'researcher_id' => $researcherId,
                    'kategori' => $item['kategori'],
                    'tahun' => (int) $item['tahun'],
                    'judul' => $item['judul'],
                    'abstrak' => $item['abstrak'],
                    'tautan_eksternal' => $item['tautan_eksternal'] ?? null,
                ]
            );
        }
    }
}
