<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $table = 'semester';

    protected $fillable = [
        'tahun_ajaran_id',
        'nama',
        'aktif'
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function sikap()
    {
        return $this->hasMany(\App\Models\Sikap::class);
    }

    public function catatanBk()
    {
        return $this->hasMany(CatatanBK::class);
    }
}
