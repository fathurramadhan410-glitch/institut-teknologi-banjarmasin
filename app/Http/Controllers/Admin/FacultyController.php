<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacultyRequest;
use App\Models\Faculty;
use App\Support\GeneratesUniqueSlug;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacultyController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;
    public function index(Request $request): View {
        $q = trim((string) $request->query('q', ''));
        $faculties = Faculty::query()->when($q !== '', fn($qq)=>$qq->whereLike('nama',"%{$q}%"))->orderBy('nama')->paginate(10)->withQueryString();
        return view('admin.faculties.index', compact('faculties','q'));
    }
    public function create(): View { return view('admin.faculties.create', ['faculty' => new Faculty()]); }
    public function store(FacultyRequest $request): RedirectResponse {
        $data=$request->validated();
        try {
            $data=$this->syncPortalImage($data,$request,'gambar_file','gambar','fakultas');
            $data=$this->syncPortalImage($data,$request,'cover_file','cover_path','fakultas-cover');
        } catch (\Throwable $e) { return $this->portalUploadFailure($request,$e); }
        $data['slug']=$this->makeUniqueSlug(Faculty::class,$data['slug'] ?? $data['nama']);
        Faculty::query()->create($data);
        return redirect()->route('admin.faculties.index')->with('status','Fakultas berhasil ditambahkan.');
    }
    public function edit(Faculty $faculty): View { return view('admin.faculties.edit', compact('faculty')); }
    public function update(FacultyRequest $request, Faculty $faculty): RedirectResponse {
        $data=$request->validated();
        try {
            $data=$this->syncPortalImage($data,$request,'gambar_file','gambar','fakultas',$faculty->gambar);
            $data=$this->syncPortalImage($data,$request,'cover_file','cover_path','fakultas-cover',$faculty->cover_path);
        } catch (\Throwable $e) { return $this->portalUploadFailure($request,$e); }
        $data['slug']=$this->makeUniqueSlug(Faculty::class,$data['slug'] ?? $data['nama'],$faculty->id);
        $faculty->update($data);
        return redirect()->route('admin.faculties.index')->with('status','Fakultas berhasil diperbarui.');
    }
    public function destroy(Faculty $faculty): RedirectResponse { $this->deletePortalImage($faculty->gambar,'fakultas'); $this->deletePortalImage($faculty->cover_path,'fakultas-cover'); $faculty->delete(); return redirect()->route('admin.faculties.index')->with('status','Fakultas berhasil dihapus.'); }
}