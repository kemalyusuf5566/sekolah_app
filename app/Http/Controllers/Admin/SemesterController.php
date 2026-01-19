<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index()
    {
        $semester = Semester::with('tahunAjaran')->get();
        return view('admin.semester.index', compact('semester'));
    }

    public function create()
    {
        $tahunAjaran = TahunAjaran::all();
        return view('admin.semester.create', compact('tahunAjaran'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'nama' => 'required',
            'aktif' => 'nullable',
        ]);

        Semester::create([
            'tahun_ajaran_id' => $r->tahun_ajaran_id,
            'nama' => $r->nama,
            'aktif' => $r->filled('aktif'),
        ]);

        return redirect()->route('admin.semester.index');
    }

    public function edit(Semester $semester)
    {
        $tahunAjaran = TahunAjaran::all();
        return view('admin.semester.edit', compact('semester', 'tahunAjaran'));
    }

    public function update(Request $r, Semester $semester)
    {
        $r->validate([
            'aktif' => 'required|in:0,1',
        ]);

        // jika diaktifkan, nonaktifkan semua semester
        if ($r->aktif == 1) {
            Semester::query()->update(['aktif' => false]);
        }

        $semester->update([
            'aktif' => $r->aktif,
        ]);

        return redirect()
            ->route('admin.semester.index')
            ->with('success', 'Status semester berhasil diperbarui');
    }
}