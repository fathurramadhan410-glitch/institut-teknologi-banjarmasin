<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use UploadsPortalMedia;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $testimonials = Testimonial::query()
            ->when($q !== '', fn ($query) => $query->whereLike('nama', "%{$q}%"))
            ->orderByDesc('id')->paginate(10)->withQueryString();
        return view('admin.testimonials.index', compact('testimonials', 'q'));
    }
    public function create(): View { return view('admin.testimonials.create', ['testimonial' => new Testimonial()]); }
    public function store(TestimonialRequest $request): RedirectResponse {
        try {
            $data = $this->syncPortalImage($request->validated(), $request, 'foto_file', 'foto', 'testimoni');
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e, 'foto');
        }
        Testimonial::query()->create($data);
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }
    public function edit(Testimonial $testimonial): View { return view('admin.testimonials.edit', compact('testimonial')); }
    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse {
        try {
            $data = $this->syncPortalImage($request->validated(), $request, 'foto_file', 'foto', 'testimoni', $testimonial->foto);
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e, 'foto');
        }
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }
    public function destroy(Testimonial $testimonial): RedirectResponse {
        $this->deletePortalImage($testimonial->foto, 'testimoni');
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }
}