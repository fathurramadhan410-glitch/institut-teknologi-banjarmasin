<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalFallbackData::studyPrograms() as $item) {
            $facultyId = null;
            if (!empty($item['faculty_slug']) && $item['faculty_slug'] !== 'interdisiplin') {
                $facultyId = Faculty::query()->where('slug', $item['faculty_slug'])->value('id');
            }
            $prospek = $item['prospek_karier'] ?? [];
            if (is_array($prospek)) {
                $prospek = implode('; ', $prospek);
            }
            StudyProgram::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'faculty_id' => $facultyId,
                    'nama' => $item['nama'],
                    'jenjang' => $item['jenjang'],
                    'akreditasi' => $item['akreditasi'] ?? null,
                    'deskripsi' => $item['deskripsi'] ?? null,
                    'prospek_karier' => $prospek ?: null,
                    'is_pascasarjana' => (bool) ($item['is_pascasarjana'] ?? false),
                ]
            );
        }
    }
}