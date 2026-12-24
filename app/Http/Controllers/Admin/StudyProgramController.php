<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Support\GeneratesUniqueSlug;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;
    public function index(Request $request): View {
        $q = trim((string) $request->query('q', ''));
        $programs = StudyProgram::query()->with('faculty')
            ->when($q !== '', fn($qq)=>$qq->whereLike('nama',"%{$q}%"))
            ->orderBy('jenjang')->orderBy('nama')->paginate(10)->withQueryString();
        return view('admin.study-programs.index', compact('programs','q'));
    }
    public function create(): View { return view('admin.study-programs.create', ['program' => new StudyProgram(), 'faculties' => Faculty::query()->orderBy('nama')->get()]); }
    public function store(StudyProgramRequest $request): RedirectResponse {
        $data=$request->validated();
        try { $data=$this->syncPortalImage($data,$request,'gambar_file','gambar','prodi'); } catch (\Throwable $e) { return $this->portalUploadFailure($request,$e); }
        $data['slug']=$this->makeUniqueSlug(StudyProgram::class,$data['slug'] ?? $data['nama']);
        $data['is_pascasarjana']=$request->boolean('is_pascasarjana');
        StudyProgram::query()->create($data);
        return redirect()->route('admin.study-programs.index')->with('status','Program studi berhasil ditambahkan.');
    }
    public function edit(StudyProgram $study_program): View { return view('admin.study-programs.edit', ['program'=>$study_program,'faculties'=>Faculty::query()->orderBy('nama')->get()]); }
    public function update(StudyProgramRequest $request, StudyProgram $study_program): RedirectResponse {
        $data=$request->validated();
        try { $data=$this->syncPortalImage($data,$request,'gambar_file','gambar','prodi',$study_program->gambar); } catch (\Throwable $e) { return $this->portalUploadFailure($request,$e); }
        $data['slug']=$this->makeUniqueSlug(StudyProgram::class,$data['slug'] ?? $data['nama'],$study_program->id);
        $data['is_pascasarjana']=$request->boolean('is_pascasarjana');
        $study_program->update($data);
        return redirect()->route('admin.study-programs.index')->with('status','Program studi berhasil diperbarui.');
    }
    public function destroy(StudyProgram $study_program): RedirectResponse { $this->deletePortalImage($study_program->gambar,'prodi'); $study_program->delete(); return redirect()->route('admin.study-programs.index')->with('status','Program studi berhasil dihapus.'); }
}