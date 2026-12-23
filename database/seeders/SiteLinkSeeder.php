<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => 'https://siakad.itb-banjarmasin.ac.id', 'kelompok' => 'sistem', 'urutan' => 1],
            ['label' => 'E-Learning', 'url' => 'https://elearning.itb-banjarmasin.ac.id', 'kelompok' => 'sistem', 'urutan' => 2],
            ['label' => 'Perpustakaan Digital', 'url' => 'https://library.itb-banjarmasin.ac.id', 'kelompok' => 'sistem', 'urutan' => 3],
            ['label' => 'PMB', 'url' => 'https://pmb.itb-banjarmasin.ac.id', 'kelompok' => 'sistem', 'urutan' => 4],
        ];
        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(['label' => $link['label'], 'kelompok' => $link['kelompok']], $link);
        }
    }
}