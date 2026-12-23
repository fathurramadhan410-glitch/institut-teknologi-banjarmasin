<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $isAdmin = auth()->user()?->role === 'admin';

        $stats = [
            'berita' => Post::query()->where('tipe', 'berita')->count(),
            'pengumuman' => Post::query()->where('tipe', 'pengumuman')->count(),
            'dosen' => Researcher::query()->count(),
            'publikasi' => Publication::query()->count(),
        ];

        if ($isAdmin) {
            $stats['fakultas'] = Faculty::query()->count();
            $stats['prodi'] = StudyProgram::query()->count();
        }

        $shortcuts = [
            ['route' => 'admin.publications.index', 'label' => 'Kelola Riset & Publikasi', 'icon' => 'article'],
            ['route' => 'admin.researchers.index', 'label' => 'Kelola Dosen & Peneliti', 'icon' => 'groups'],
            ['route' => 'admin.posts.index', 'label' => 'Kelola Berita & Pengumuman', 'icon' => 'newspaper'],
        ];

        if ($isAdmin) {
            $shortcuts = array_merge($shortcuts, [
                ['route' => 'admin.facilities.index', 'label' => 'Kelola Fasilitas', 'icon' => 'apartment'],
                ['route' => 'admin.users.index', 'label' => 'Manajemen Pengguna', 'icon' => 'manage_accounts'],
            ]);
        }

        return view('admin.dashboard', compact('stats', 'isAdmin', 'shortcuts'));
    }
}
