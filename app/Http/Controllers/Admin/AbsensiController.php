<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Semester;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with('siswa')->get();
        return view('admin.absensi.index', compact('absensi'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        return view('admin.absensi.create', compact('siswa'));
    }

    public function store(Request $r)
    {
        $semesterAktif = Semester::where('aktif', true)->firstOrFail();

        $r->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal'  => 'required|date',
            'status'   => 'required|in:H,A,I,S,T,P',
        ]);

        Absensi::create([
            'siswa_id'    => $r->siswa_id,
            'semester_id' => $semesterAktif->id,
            'tanggal'     => $r->tanggal,
            'status'      => $r->status,
            'diinput_oleh' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Absensi berhasil disimpan');
    }

    public function edit(Absensi $absensi)
    {
        $siswa = Siswa::all();
        return view('admin.absensi.edit', compact('absensi', 'siswa'));
    }

    public function update(Request $r, Absensi $absensi)
    {
        $r->validate([
            'status' => 'required|in:H,A,I,S,T,P',
            'keterangan' => 'nullable|string',
        ]);

        $absensi->update([
            'status' => $r->status,
            'keterangan' => $r->keterangan,
        ]);

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Absensi berhasil diperbarui');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return back()->with('success', 'Data dihapus');
    }
}
