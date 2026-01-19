<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Guru;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'jurusan',
        'tingkat',
        'wali_guru_id',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'wali_guru_id' => 'integer',
        ];
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_guru_id');
    }
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}
