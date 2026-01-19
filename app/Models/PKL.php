<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PKL extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'siswa_id',
        'perusahaan_id',
        'tgl_mulai',
        'tgl_selesai',
        'pembimbing_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'siswa_id' => 'integer',
            'perusahaan_id' => 'integer',
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'pembimbing_id' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
