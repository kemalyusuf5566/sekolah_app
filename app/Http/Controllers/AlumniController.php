<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlumnusStoreRequest;
use App\Http\Requests\AlumnusUpdateRequest;
use App\Models\Alumni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): Response
    {
        $alumni = Alumnus::all();

        return view('alumnus.index', [
            'alumni' => $alumni,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('alumnus.create');
    }

    public function store(AlumnusStoreRequest $request): Response
    {
        $alumnus = Alumnus::create($request->validated());

        $request->session()->flash('alumnus.id', $alumnus->id);

        return redirect()->route('alumni.index');
    }

    public function show(Request $request, Alumnus $alumnus): Response
    {
        return view('alumnus.show', [
            'alumnus' => $alumnus,
        ]);
    }

    public function edit(Request $request, Alumnus $alumnus): Response
    {
        return view('alumnus.edit', [
            'alumnus' => $alumnus,
        ]);
    }

    public function update(AlumnusUpdateRequest $request, Alumnus $alumnus): Response
    {
        $alumnus->update($request->validated());

        $request->session()->flash('alumnus.id', $alumnus->id);

        return redirect()->route('alumni.index');
    }

    public function destroy(Request $request, Alumnus $alumnus): Response
    {
        $alumnus->delete();

        return redirect()->route('alumni.index');
    }
}
