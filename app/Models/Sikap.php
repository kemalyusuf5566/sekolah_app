<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sikap extends Model
{
    use HasFactory;

    protected $table = 'sikap';

    protected $fillable = [
        'siswa_id',
        'semester_id',
        'kategori',
        'deskripsi',
        'diinput_oleh',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
