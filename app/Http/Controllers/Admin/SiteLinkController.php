<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View {
        $q = trim((string) $request->query('q', ''));
        $links = SiteLink::query()->when($q !== '', fn($qq)=>$qq->whereLike('label',"%{$q}%")->orWhereLike('kelompok',"%{$q}%"))->orderBy('kelompok')->orderBy('urutan')->paginate(10)->withQueryString();
        return view('admin.site-links.index', compact('links','q'));
    }
    public function create(): View { return view('admin.site-links.create', ['link' => new SiteLink(['urutan'=>0])]); }
    public function store(SiteLinkRequest $request): RedirectResponse { $data=$request->validated(); $data['urutan']=(int)($data['urutan']??0); SiteLink::query()->create($data); return redirect()->route('admin.site-links.index')->with('status','Tautan berhasil ditambahkan.'); }
    public function edit(SiteLink $site_link): View { return view('admin.site-links.edit', ['link'=>$site_link]); }
    public function update(SiteLinkRequest $request, SiteLink $site_link): RedirectResponse { $data=$request->validated(); $data['urutan']=(int)($data['urutan']??0); $site_link->update($data); return redirect()->route('admin.site-links.index')->with('status','Tautan berhasil diperbarui.'); }
    public function destroy(SiteLink $site_link): RedirectResponse { $site_link->delete(); return redirect()->route('admin.site-links.index')->with('status','Tautan berhasil dihapus.'); }
}