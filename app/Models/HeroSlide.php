<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = ['judul','subjudul','gambar','tautan','urutan','is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'urutan' => 'integer'];
    }
}