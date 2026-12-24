<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\GeneratesUniqueSlug;
use App\Support\UploadsPortalMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use GeneratesUniqueSlug;
    use UploadsPortalMedia;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tipe = (string) $request->query('tipe', '');
        $posts = Post::query()
            ->when($q !== '', fn ($query) => $query->where(function ($qq) use ($q) {
                $qq->whereLike('judul', "%{$q}%")->orWhereLike('ringkasan', "%{$q}%");
            }))
            ->when(in_array($tipe, ['berita', 'pengumuman'], true), fn ($query) => $query->where('tipe', $tipe))
            ->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('admin.posts.index', compact('posts', 'q', 'tipe'));
    }

    public function create(): View
    {
        return view('admin.posts.create', ['post' => new Post(['tipe' => 'berita', 'published_at' => now()])]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        try {
            $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'berita');
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e);
        }
        $data['slug'] = $this->makeUniqueSlug(Post::class, $data['slug'] ?? $data['judul']);
        $data['user_id'] = $request->user()->id;
        Post::query()->create($data);
        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        try {
            $data = $this->syncPortalImage($data, $request, 'gambar_file', 'gambar', 'berita', $post->gambar);
        } catch (\Throwable $e) {
            return $this->portalUploadFailure($request, $e);
        }
        $data['slug'] = $this->makeUniqueSlug(Post::class, $data['slug'] ?? $data['judul'], $post->id);
        $post->update($data);
        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deletePortalImage($post->gambar, 'berita');
        $post->delete();
        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil dihapus.');
    }
}