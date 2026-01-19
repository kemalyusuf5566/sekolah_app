<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Siswa;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapSikapBKExport;
use Barryvdh\DomPDF\Facade\Pdf;


class RekapSikapBKController extends Controller
{
    public function index()
    {
        $semesterAktif = Semester::where('aktif', 1)->firstOrFail();

        $data = Siswa::with([
            'sikap' => function ($q) use ($semesterAktif) {
                $q->where('semester_id', $semesterAktif->id);
            },
            'catatanBk' => function ($q) use ($semesterAktif) {
                $q->where('semester_id', $semesterAktif->id);
            },
        ])
            ->orderBy('nama')
            ->get();

        return view('admin.rekap.sikap_bk', compact('data', 'semesterAktif'));
    }

    public function exportExcel()
    {
        return Excel::download(
            new RekapSikapBKExport,
            'rekap-sikap-bk.xlsx'
        );
    }

    public function pdf()
    {
        $semesterAktif = Semester::where('aktif', 1)->firstOrFail();

        $data = Siswa::with([
            'kelas',
            'sikap' => function ($q) use ($semesterAktif) {
                $q->where('semester_id', $semesterAktif->id);
            },
            'catatanBk' => function ($q) use ($semesterAktif) {
                $q->where('semester_id', $semesterAktif->id);
            },
        ])
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView(
            'admin.rekap.sikap_bk_pdf',
            compact('data', 'semesterAktif')
        )->setPaper('A4', 'portrait');

        return $pdf->download('rekap-sikap-bk.pdf');
    }

    public function exportPdf()
    {
        $semesterAktif = Semester::where('aktif', 1)->firstOrFail();

        $data = Siswa::with([
            'kelas',
            'sikap' => fn($q) => $q->where('semester_id', $semesterAktif->id),
            'catatanBk' => fn($q) => $q->where('semester_id', $semesterAktif->id),
        ])->orderBy('nama')->get();

        $pdf = Pdf::loadView(
            'admin.rekap.sikap_bk_pdf',
            compact('data', 'semesterAktif')
        )->setPaper('A4', 'landscape');

        return $pdf->download('rekap-sikap-bk.pdf');
    }

}
