<?php

namespace Database\Seeders;

use App\Models\Faculty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SekolahPascasarjanaFacultySeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('faculties')) {
            return;
        }

        $data = [
            'nama' => 'Sekolah Pascasarjana dan Interdisiplin',
            'dekan' => 'Prof. Dr. Ir. H. Ahmad Fauzi, M.Sc., Ph.D.',
            'deskripsi' => 'Program Magister (S2) dan Doktor (S3) dari lima fakultas serta program lintas disiplin unggulan di bidang lahan basah dan kota cerdas.',
            'gambar' => 'images/pascasarjana_gedung.jpg',
        ];

        if (Schema::hasColumn('faculties', 'cover_path')) {
            $data['cover_path'] = 'images/pascasarjana_gedung.jpg';
        }

        Faculty::query()->updateOrCreate(
            ['slug' => 'sekolah-pascasarjana-dan-interdisiplin'],
            $data
        );
    }
}
