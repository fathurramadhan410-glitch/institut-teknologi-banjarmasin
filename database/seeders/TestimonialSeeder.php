<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalFallbackData::testimonials() as $item) {
            Testimonial::query()->updateOrCreate(
                ['nama' => $item['nama'], 'peran' => $item['peran']],
                ['isi' => $item['isi'], 'foto' => $item['foto'] ?? null]
            );
        }
    }
}