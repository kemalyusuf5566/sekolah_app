<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';

    protected $fillable = [
        'nama', 
        'aktif'
        ];

    public function semester()
    {
        return $this->hasMany(Semester::class);
    }
}
