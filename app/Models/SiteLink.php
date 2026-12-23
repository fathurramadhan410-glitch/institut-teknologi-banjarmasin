<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteLink extends Model
{
    use HasFactory;

    protected $fillable = ['label','url','kelompok','urutan'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }
}