<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Semester;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapAbsensiExport;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $semesterAktif = Semester::where('aktif', true)->firstOrFail();

        $data = Siswa::select(
            'siswas.id',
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
            ->leftJoin('absensi', function ($join) use ($semesterAktif) {
                $join->on('absensi.siswa_id', '=', 'siswas.id')
                    ->where('absensi.semester_id', $semesterAktif->id);
            })
            ->groupBy('siswas.id', 'siswas.nama', 'kelas.nama_kelas')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('siswas.nama')
            ->get();

        return view('admin.rekap.absensi', compact('data', 'semesterAktif'));
    }

    public function exportExcel()
    {
        $semesterAktif = Semester::where('aktif', true)->firstOrFail();

        return Excel::download(
            new RekapAbsensiExport($semesterAktif->id),
            'rekap-absensi-' . $semesterAktif->nama . '.xlsx'
        );
    }

    public function pdf()
    {
        $semesterAktif = Semester::with('tahunAjaran')
            ->where('aktif', true)
            ->firstOrFail();

        $data = Siswa::select(
            'siswas.id',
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
            ->leftJoin('absensi', function ($join) use ($semesterAktif) {
                $join->on('absensi.siswa_id', '=', 'siswas.id')
                    ->where('absensi.semester_id', $semesterAktif->id);
            })
            ->groupBy('siswas.id', 'siswas.nama', 'kelas.nama_kelas')
            ->orderBy('siswas.nama')
            ->get();

        $pdf = Pdf::loadView('admin.rekap.absensi_pdf', [
            'data' => $data,
            'semesterAktif' => $semesterAktif,
        ])->setPaper('A4', 'landscape');

        return $pdf->download(
            'rekap-absensi-' . $semesterAktif->nama . '.pdf'
        );
    }
}