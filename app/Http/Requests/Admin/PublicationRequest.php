<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user !== null && in_array($user->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $publication = $this->route('publication');
        $publicationId = is_object($publication) ? $publication->id : $publication;

        return [
            'researcher_id' => ['required', 'integer', 'exists:researchers,id'],
            'kategori' => ['required', Rule::in(['riset', 'publikasi'])],
            'tahun' => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . ((int) date('Y') + 1)],
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('publications', 'slug')->ignore($publicationId)],
            'abstrak' => ['required', 'string', 'min:20'],
            'tautan_eksternal' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'researcher_id' => 'dosen/peneliti',
            'kategori' => 'kategori',
            'tahun' => 'tahun',
            'judul' => 'judul',
            'slug' => 'slug',
            'abstrak' => 'abstrak',
            'tautan_eksternal' => 'tautan eksternal',
        ];
    }
}
