<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $m = $this->route('study_program');
        $id = is_object($m) ? $m->id : $m;
        return [
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('study_programs', 'slug')->ignore($id)],
            'jenjang' => ['required', Rule::in(['D4', 'S1', 'S2', 'S3'])],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'gambar_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'prospek_karier' => ['nullable', 'string'],
            'is_pascasarjana' => ['nullable', 'boolean'],
        ];
    }
}