<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Researcher;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResearcherSeeder extends Seeder
{
    public function run(): void
    {
        $facultiesBySlug = Faculty::query()->get()->keyBy('slug');
        $facultySlugByLabel = [
            'Fakultas Teknik' => 'ft',
            'Fakultas Teknologi Informasi' => 'fti',
            'Fakultas Ekonomi dan Bisnis' => 'feb',
            'Fakultas Pertambangan dan Perminyakan' => 'fpp',
            'FMIPA' => 'fmipa',
            'Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)' => 'fmipa',
        ];

        foreach (PortalFallbackData::researchers() as $item) {
            $label = $item['fakultas'] ?? null;
            $facultySlug = $facultySlugByLabel[$label] ?? null;

            Researcher::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'nidn' => $item['nidn'],
                    'nama' => $item['nama'],
                    'jabatan' => $item['jabatan'] ?? null,
                    'email' => $item['email'] ?? null,
                    'bidang_keahlian' => $item['bidang_keahlian'] ?? null,
                    'foto' => $item['foto'] ?? null,
                    'faculty_id' => $facultySlug ? ($facultiesBySlug->get($facultySlug)?->id) : null,
                ]
            );
        }
    }
}
