<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\GeneratesUniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use GeneratesUniqueSlug;
    public function index(Request $request): View {
        $q = trim((string) $request->query('q', ''));
        $pages = Page::query()->when($q !== '', fn($qq)=>$qq->whereLike('judul',"%{$q}%")->orWhereLike('key',"%{$q}%"))->orderBy('key')->paginate(10)->withQueryString();
        return view('admin.pages.index', compact('pages','q'));
    }
    public function create(): View { return view('admin.pages.create', ['page' => new Page()]); }
    public function store(PageRequest $request): RedirectResponse {
        $data=$request->validated(); $data['slug']=$this->makeUniqueSlug(Page::class,$data['slug'] ?? $data['key']);
        Page::query()->create($data);
        return redirect()->route('admin.pages.index')->with('status','Halaman berhasil ditambahkan.');
    }
    public function edit(Page $page): View { return view('admin.pages.edit', compact('page')); }
    public function update(PageRequest $request, Page $page): RedirectResponse {
        $data=$request->validated(); $data['slug']=$this->makeUniqueSlug(Page::class,$data['slug'] ?? $data['key'],$page->id);
        $page->update($data);
        return redirect()->route('admin.pages.index')->with('status','Halaman berhasil diperbarui.');
    }
    public function destroy(Page $page): RedirectResponse { $page->delete(); return redirect()->route('admin.pages.index')->with('status','Halaman berhasil dihapus.'); }
}