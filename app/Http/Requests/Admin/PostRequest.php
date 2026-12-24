<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $u = $this->user();
        return $u && in_array($u->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $post = $this->route('post');
        $id = is_object($post) ? $post->id : $post;
        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($id)],
            'tipe' => ['required', Rule::in(['berita', 'pengumuman'])],
            'ringkasan' => ['nullable', 'string'],
            'isi' => ['required', 'string'],
            'gambar_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}