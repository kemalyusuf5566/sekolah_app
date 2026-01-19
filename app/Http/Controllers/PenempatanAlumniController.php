<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenempatanAlumnusStoreRequest;
use App\Http\Requests\PenempatanAlumnusUpdateRequest;
use App\Models\PenempatanAlumni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenempatanAlumniController extends Controller
{
    public function index(Request $request): Response
    {
        $penempatanAlumni = PenempatanAlumnus::all();

        return view('penempatanAlumnus.index', [
            'penempatanAlumni' => $penempatanAlumni,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('penempatanAlumnus.create');
    }

    public function store(PenempatanAlumnusStoreRequest $request): Response
    {
        $penempatanAlumnus = PenempatanAlumnus::create($request->validated());

        $request->session()->flash('penempatanAlumnus.id', $penempatanAlumnus->id);

        return redirect()->route('penempatanAlumni.index');
    }

    public function show(Request $request, PenempatanAlumnus $penempatanAlumnus): Response
    {
        return view('penempatanAlumnus.show', [
            'penempatanAlumnus' => $penempatanAlumnus,
        ]);
    }

    public function edit(Request $request, PenempatanAlumnus $penempatanAlumnus): Response
    {
        return view('penempatanAlumnus.edit', [
            'penempatanAlumnus' => $penempatanAlumnus,
        ]);
    }

    public function update(PenempatanAlumnusUpdateRequest $request, PenempatanAlumnus $penempatanAlumnus): Response
    {
        $penempatanAlumnus->update($request->validated());

        $request->session()->flash('penempatanAlumnus.id', $penempatanAlumnus->id);

        return redirect()->route('penempatanAlumni.index');
    }

    public function destroy(Request $request, PenempatanAlumnus $penempatanAlumnus): Response
    {
        $penempatanAlumnus->delete();

        return redirect()->route('penempatanAlumni.index');
    }
}
