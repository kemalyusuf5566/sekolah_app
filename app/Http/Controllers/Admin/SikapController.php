<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Sikap;
use App\Models\Siswa;
use App\Models\Semester;
use Illuminate\Http\Request;

class SikapController extends Controller
{
    public function index()
    {
        $semesterAktif = Semester::where('aktif', true)->first();

        $sikap = Sikap::with(['siswa', 'semester.tahunAjaran'])
            ->when($semesterAktif, function ($q) use ($semesterAktif) {
                $q->where('semester_id', $semesterAktif->id);
            })
            ->latest()
            ->paginate(10);

        return view('admin.sikap.index', compact('sikap', 'semesterAktif'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        $semesterAktif = Semester::where('aktif', 1)->firstOrFail();

        return view('admin.sikap.create', compact('siswa', 'semesterAktif'));
    }


    public function store(Request $r)
    {
        $semesterAktif = Semester::where('aktif', true)->firstOrFail();

        $r->validate([
            'siswa_id'  => 'required|exists:siswas,id',
            'kategori'  => 'required|in:buruk,kurang,cukup,baik,sangat_baik',
            'deskripsi' => 'nullable|string',
        ]);

        Sikap::create([
            'siswa_id'    => $r->siswa_id,
            'semester_id' => $semesterAktif->id,
            'kategori'    => $r->kategori,
            'deskripsi'   => $r->deskripsi,
            'diinput_oleh' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.sikap.index')
            ->with('success', 'Sikap berhasil disimpan');
    }

    public function edit(Sikap $sikap)
    {
        $siswa = Siswa::all();
        return view('admin.sikap.edit', compact('sikap', 'siswa'));
    }

    public function update(Request $request, Sikap $sikap)
    {
        $sikap->update($request->all());

        return redirect()
            ->route('admin.sikap.index')
            ->with('success', 'Data sikap berhasil diupdate');
    }

    public function destroy(Sikap $sikap)
    {
        $sikap->delete();

        return back()
            ->with('success', 'Data sikap berhasil dihapus');
    }
}
