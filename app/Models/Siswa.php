<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'gender',
        'telp',
        'alamat',
        'kelas_id',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function sikap()
    {
        return $this->hasMany(Sikap::class);
    }
    
    public function catatanBK()
    {
        return $this->hasMany(\App\Models\CatatanBK::class);
    }
}
