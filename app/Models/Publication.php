<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'researcher_id',
        'slug',
        'kategori',
        'tahun',
        'judul',
        'abstrak',
        'tautan_eksternal',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }

    public function researcher(): BelongsTo
    {
        return $this->belongsTo(Researcher::class);
    }
}
