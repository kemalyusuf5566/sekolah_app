<?php

namespace App\Exports;

use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapAbsensiExport implements FromCollection, WithHeadings
{
    protected $semesterId;

    public function __construct($semesterId)
    {
        $this->semesterId = $semesterId;
    }

    public function collection()
    {
        return Siswa::select(
            'siswas.nama',
            'kelas.nama_kelas',
            DB::raw("SUM(absensi.status = 'H') as hadir"),
            DB::raw("SUM(absensi.status = 'A') as alfa"),
            DB::raw("SUM(absensi.status = 'I') as izin"),
            DB::raw("SUM(absensi.status = 'S') as sakit"),
            DB::raw("SUM(absensi.status = 'T') as terlambat"),
            DB::raw("SUM(absensi.status = 'P') as pulang_cepat")
        )
            ->join('kelas', 'kelas.id', '=', 'siswas.kelas_id')
            ->leftJoin('absensi', function ($join) {
                $join->on('absensi.siswa_id', '=', 'siswas.id')
                    ->where('absensi.semester_id', $this->semesterId);
            })
            ->groupBy('siswas.id', 'siswas.nama', 'kelas.nama_kelas')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('siswas.nama')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Kelas',
            'Hadir',
            'Alfa',
            'Izin',
            'Sakit',
            'Terlambat',
            'Pulang Cepat',
        ];
    }
}
