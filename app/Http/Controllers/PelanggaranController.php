<?php

namespace App\Http\Controllers;

use App\Http\Requests\PelanggaranStoreRequest;
use App\Http\Requests\PelanggaranUpdateRequest;
use App\Models\Pelanggaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelanggaranController extends Controller
{
    public function index(Request $request): Response
    {
        $pelanggarans = Pelanggaran::all();

        return view('pelanggaran.index', [
            'pelanggarans' => $pelanggarans,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('pelanggaran.create');
    }

    public function store(PelanggaranStoreRequest $request): Response
    {
        $pelanggaran = Pelanggaran::create($request->validated());

        $request->session()->flash('pelanggaran.id', $pelanggaran->id);

        return redirect()->route('pelanggarans.index');
    }

    public function show(Request $request, Pelanggaran $pelanggaran): Response
    {
        return view('pelanggaran.show', [
            'pelanggaran' => $pelanggaran,
        ]);
    }

    public function edit(Request $request, Pelanggaran $pelanggaran): Response
    {
        return view('pelanggaran.edit', [
            'pelanggaran' => $pelanggaran,
        ]);
    }

    public function update(PelanggaranUpdateRequest $request, Pelanggaran $pelanggaran): Response
    {
        $pelanggaran->update($request->validated());

        $request->session()->flash('pelanggaran.id', $pelanggaran->id);

        return redirect()->route('pelanggarans.index');
    }

    public function destroy(Request $request, Pelanggaran $pelanggaran): Response
    {
        $pelanggaran->delete();

        return redirect()->route('pelanggarans.index');
    }
}
