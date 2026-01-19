<?php

namespace App\Http\Controllers;

use App\Http\Requests\AbsensiStoreRequest;
use App\Http\Requests\AbsensiUpdateRequest;
use App\Models\Absensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): Response
    {
        $absensis = Absensi::all();

        return view('absensi.index', [
            'absensis' => $absensis,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('absensi.create');
    }

    public function store(AbsensiStoreRequest $request): Response
    {
        $absensi = Absensi::create($request->validated());

        $request->session()->flash('absensi.id', $absensi->id);

        return redirect()->route('absensis.index');
    }

    public function show(Request $request, Absensi $absensi): Response
    {
        return view('absensi.show', [
            'absensi' => $absensi,
        ]);
    }

    public function edit(Request $request, Absensi $absensi): Response
    {
        return view('absensi.edit', [
            'absensi' => $absensi,
        ]);
    }

    public function update(AbsensiUpdateRequest $request, Absensi $absensi): Response
    {
        $absensi->update($request->validated());

        $request->session()->flash('absensi.id', $absensi->id);

        return redirect()->route('absensis.index');
    }

    public function destroy(Request $request, Absensi $absensi): Response
    {
        $absensi->delete();

        return redirect()->route('absensis.index');
    }
}
