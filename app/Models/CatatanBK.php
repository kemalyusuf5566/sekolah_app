<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanBK extends Model
{
    use HasFactory;

    protected $table = 'catatan_bk';

    protected $fillable = [
        'siswa_id',
        'semester_id',
        'tanggal',
        'jenis',
        'kategori',
        'deskripsi',
        'tindak_lanjut',
        'poin',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ================= RELASI =================

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
    
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
