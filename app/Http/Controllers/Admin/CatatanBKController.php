<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanBK;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;

class CatatanBKController extends Controller
{
    public function index()
    {
        $catatan = CatatanBK::with([
            'siswa',
            'semester.tahunAjaran'
        ])
            ->orderByDesc('tanggal')
            ->get();

        return view('admin.catatan_bk.index', compact('catatan'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        return view('admin.catatan_bk.create', compact('siswa'));
    }

    public function store(Request $r)
    {
        $semesterAktif = Semester::where('aktif', true)->firstOrFail();

        $r->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal'  => 'required|date',
            'jenis'    => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'poin'     => 'required|integer|min:0',
        ]);

        CatatanBK::create([
            'siswa_id'      => $r->siswa_id,
            'semester_id'   => $semesterAktif->id,
            'tanggal'       => $r->tanggal,
            'jenis'         => $r->jenis,
            'kategori'      => $r->kategori,
            'deskripsi'     => $r->deskripsi,
            'tindak_lanjut' => $r->tindak_lanjut,
            'poin'          => $r->poin,
            'dibuat_oleh'   => Auth::id(),
        ]);

        return redirect()
            ->route('admin.catatan-bk.index')
            ->with('success', 'Catatan BK berhasil disimpan');
    }

    public function edit(CatatanBK $catatan_bk)
    {
        $siswa = Siswa::orderBy('nama')->get();
        return view('admin.catatan_bk.edit', compact('catatan_bk', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'jenis'          => 'required',
            'kategori'       => 'required',
            'deskripsi'      => 'nullable|string',
            'tindak_lanjut'  => 'nullable|string',
            'poin'           => 'required|integer',
        ]);

        $catatan = CatatanBK::findOrFail($id);

        $catatan->update([
            'tanggal'       => $request->tanggal,
            'jenis'         => $request->jenis,
            'kategori'      => $request->kategori,
            'deskripsi'     => $request->deskripsi,
            'tindak_lanjut' => $request->tindak_lanjut,
            'poin'          => $request->poin,
        ]);

        return redirect()
            ->route('admin.catatan-bk.index')
            ->with('success', 'Catatan BK berhasil diperbarui');
    }

    public function destroy(CatatanBK $catatan_bk)
    {
        $catatan_bk->delete();
        return back()->with('success', 'Catatan BK dihapus');
    }
}
