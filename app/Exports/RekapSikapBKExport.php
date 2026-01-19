<?php

namespace App\Exports;

use App\Models\Siswa;
use App\Models\Semester;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapSikapBKExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $semesterAktif = Semester::where('aktif', 1)->firstOrFail();

        return Siswa::with([
            'kelas',
            'sikap' => fn($q) => $q->where('semester_id', $semesterAktif->id),
            'catatanBk' => fn($q) => $q->where('semester_id', $semesterAktif->id),
        ])->get()->map(function ($siswa) {
            return [
                'nama'          => $siswa->nama,
                'kelas'         => $siswa->kelas->nama_kelas,
                'sikap'         => optional($siswa->sikap->last())->kategori ?? '-',
                'poin_bk' => $siswa->catatanBk->isEmpty()
                    ? 0
                    : $siswa->catatanBk->sum('poin'),
                'catatan_bk'    => $siswa->catatanBk->count(),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Kelas',
            'Sikap Terakhir',
            'Total Poin BK',
            'Jumlah Catatan BK',
        ];
    }
}
