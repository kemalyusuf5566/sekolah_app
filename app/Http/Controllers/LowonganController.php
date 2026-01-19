<?php

namespace App\Http\Controllers;

use App\Http\Requests\LowonganStoreRequest;
use App\Http\Requests\LowonganUpdateRequest;
use App\Models\Lowongan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function index(Request $request): Response
    {
        $lowongans = Lowongan::all();

        return view('lowongan.index', [
            'lowongans' => $lowongans,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('lowongan.create');
    }

    public function store(LowonganStoreRequest $request): Response
    {
        $lowongan = Lowongan::create($request->validated());

        $request->session()->flash('lowongan.id', $lowongan->id);

        return redirect()->route('lowongans.index');
    }

    public function show(Request $request, Lowongan $lowongan): Response
    {
        return view('lowongan.show', [
            'lowongan' => $lowongan,
        ]);
    }

    public function edit(Request $request, Lowongan $lowongan): Response
    {
        return view('lowongan.edit', [
            'lowongan' => $lowongan,
        ]);
    }

    public function update(LowonganUpdateRequest $request, Lowongan $lowongan): Response
    {
        $lowongan->update($request->validated());

        $request->session()->flash('lowongan.id', $lowongan->id);

        return redirect()->route('lowongans.index');
    }

    public function destroy(Request $request, Lowongan $lowongan): Response
    {
        $lowongan->delete();

        return redirect()->route('lowongans.index');
    }
}
