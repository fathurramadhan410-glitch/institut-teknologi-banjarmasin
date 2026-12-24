<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use UploadsPortalMedia;

    public function index(Request $request): View
    {
        $slides = HeroSlide::query()->orderBy('urutan')->orderBy('id')->paginate(10)->withQueryString();
        return view('admin.hero-slides.index', compact('slides'));
    }
    public function create(): View { return view('admin.hero-slides.create', ['slide' => new HeroSlide(['is_active' => true, 'urutan' => 0])]); }
    public function store(HeroSlideRequest $request): RedirectResponse {
        $data = $request->validated();
        try { $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'hero-slides'); } catch (\Throwable $e) { return $this->portalUploadFailure($request, $e); }
        $data['is_active'] = $request->boolean('is_active'); $data['urutan'] = (int)($data['urutan'] ?? 0);
        HeroSlide::query()->create($data);
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil ditambahkan.');
    }
    public function edit(HeroSlide $hero_slide): View { return view('admin.hero-slides.edit', ['slide' => $hero_slide]); }
    public function update(HeroSlideRequest $request, HeroSlide $hero_slide): RedirectResponse {
        $data = $request->validated();
        try { $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'hero-slides', $hero_slide->gambar); } catch (\Throwable $e) { return $this->portalUploadFailure($request, $e); }
        $data['is_active'] = $request->boolean('is_active'); $data['urutan'] = (int)($data['urutan'] ?? 0);
        $hero_slide->update($data);
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }
    public function destroy(HeroSlide $hero_slide): RedirectResponse {
        $this->deletePortalImage($hero_slide->gambar, 'hero-slides');
        $hero_slide->delete();
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }
}