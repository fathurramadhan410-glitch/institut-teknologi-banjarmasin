<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Researcher extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'nidn',
        'nama',
        'jabatan',
        'email',
        'bidang_keahlian',
        'foto',
        'faculty_id',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
