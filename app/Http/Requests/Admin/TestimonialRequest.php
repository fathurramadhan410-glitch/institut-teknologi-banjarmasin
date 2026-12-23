<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $u = $this->user();
        return $u && $u->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'foto' => ['nullable', 'string', 'max:255'],
        ];
    }
}