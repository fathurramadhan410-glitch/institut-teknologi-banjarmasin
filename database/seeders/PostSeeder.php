<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Support\PortalFallbackData;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id');
        foreach (PortalFallbackData::posts() as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $authorId,
                    'judul' => $item['judul'],
                    'tipe' => $item['tipe'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'gambar' => $item['gambar'],
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}