<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearcherRequest extends FormRequest
{
    public function authorize(): bool
    {
        $u = $this->user();
        return $u && in_array($u->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $r = $this->route('researcher');
        $id = is_object($r) ? $r->id : $r;
        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('researchers', 'slug')->ignore($id)],
            'nidn' => ['required', 'string', 'max:30', Rule::unique('researchers', 'nidn')->ignore($id)],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'bidang_keahlian' => ['nullable', 'string', 'max:255'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'foto' => ['nullable', 'string', 'max:255'],
            'foto_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}