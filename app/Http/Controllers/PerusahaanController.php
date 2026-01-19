<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerusahaanStoreRequest;
use App\Http\Requests\PerusahaanUpdateRequest;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function index(Request $request): Response
    {
        $perusahaans = Perusahaan::all();

        return view('perusahaan.index', [
            'perusahaans' => $perusahaans,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('perusahaan.create');
    }

    public function store(PerusahaanStoreRequest $request): Response
    {
        $perusahaan = Perusahaan::create($request->validated());

        $request->session()->flash('perusahaan.id', $perusahaan->id);

        return redirect()->route('perusahaans.index');
    }

    public function show(Request $request, Perusahaan $perusahaan): Response
    {
        return view('perusahaan.show', [
            'perusahaan' => $perusahaan,
        ]);
    }

    public function edit(Request $request, Perusahaan $perusahaan): Response
    {
        return view('perusahaan.edit', [
            'perusahaan' => $perusahaan,
        ]);
    }

    public function update(PerusahaanUpdateRequest $request, Perusahaan $perusahaan): Response
    {
        $perusahaan->update($request->validated());

        $request->session()->flash('perusahaan.id', $perusahaan->id);

        return redirect()->route('perusahaans.index');
    }

    public function destroy(Request $request, Perusahaan $perusahaan): Response
    {
        $perusahaan->delete();

        return redirect()->route('perusahaans.index');
    }
}
