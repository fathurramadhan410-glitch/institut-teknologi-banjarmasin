<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $m = $this->route('page');
        $id = is_object($m) ? $m->id : $m;
        return [
            'key' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('pages', 'key')->ignore($id)],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')->ignore($id)],
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'gambar_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}