<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjaran = TahunAjaran::orderBy('id', 'desc')->get();
        return view('admin.tahun_ajaran.index', compact('tahunAjaran'));
    }

    public function create()
    {
        return view('admin.tahun_ajaran.create');
    }
    
    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('admin.tahun_ajaran.edit', compact('tahunAjaran'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'nama' => 'required|string|max:50',
        ]);

        // nonaktifkan semua dulu
        TahunAjaran::where('aktif', true)->update(['aktif' => false]);

        TahunAjaran::create([
            'nama'  => $r->nama,
            'aktif' => true,
        ]);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dibuat & diaktifkan');
    }

    public function update(TahunAjaran $tahunAjaran)
    {
        // nonaktifkan semua tahun ajaran
        TahunAjaran::query()->update(['aktif' => false]);

        // aktifkan yang dipilih
        $tahunAjaran->update(['aktif' => true]);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diaktifkan');
    }
}
