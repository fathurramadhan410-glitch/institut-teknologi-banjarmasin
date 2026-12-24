<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = ['faculty_id','nama','slug','jenjang','akreditasi','deskripsi','gambar','prospek_karier','is_pascasarjana'];

    protected function casts(): array
    {
        return ['is_pascasarjana' => 'boolean'];
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }
}