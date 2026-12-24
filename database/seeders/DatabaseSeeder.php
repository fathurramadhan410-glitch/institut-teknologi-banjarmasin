<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@itb-banjarmasin.ac.id'],
            [
                'name' => 'Administrator ITB Banjarmasin',
                'role' => 'admin',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'Admin123!')),
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@itb-banjarmasin.ac.id'],
            [
                'name' => 'Editor Portal ITB Banjarmasin',
                'role' => 'editor',
                'password' => Hash::make(env('SEED_EDITOR_PASSWORD', 'Editor123!')),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            PageSeeder::class,
            HeroSlideSeeder::class,
            FacultySeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            ResearcherSeeder::class,
            PublicationSeeder::class,
            PostSeeder::class,
            SekolahPascasarjanaFacultySeeder::class,
        ]);
    }
}