<?php

namespace App\Http\Controllers;

use App\Http\Requests\PKLStoreRequest;
use App\Http\Requests\PKLUpdateRequest;
use App\Models\PKL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PKLController extends Controller
{
    public function index(Request $request): Response
    {
        $pKLS = PKL::all();

        return view('pKL.index', [
            'pKLS' => $pKLS,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('pKL.create');
    }

    public function store(PKLStoreRequest $request): Response
    {
        $pKL = PKL::create($request->validated());

        $request->session()->flash('pKL.id', $pKL->id);

        return redirect()->route('pKLS.index');
    }

    public function show(Request $request, PKL $pKL): Response
    {
        return view('pKL.show', [
            'pKL' => $pKL,
        ]);
    }

    public function edit(Request $request, PKL $pKL): Response
    {
        return view('pKL.edit', [
            'pKL' => $pKL,
        ]);
    }

    public function update(PKLUpdateRequest $request, PKL $pKL): Response
    {
        $pKL->update($request->validated());

        $request->session()->flash('pKL.id', $pKL->id);

        return redirect()->route('pKLS.index');
    }

    public function destroy(Request $request, PKL $pKL): Response
    {
        $pKL->delete();

        return redirect()->route('pKLS.index');
    }
}
