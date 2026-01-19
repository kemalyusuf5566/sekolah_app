<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuratBKStoreRequest;
use App\Http\Requests\SuratBKUpdateRequest;
use App\Models\SuratBK;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratBKController extends Controller
{
    public function index(Request $request): Response
    {
        $suratBKs = SuratBK::all();

        return view('suratBK.index', [
            'suratBKs' => $suratBKs,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('suratBK.create');
    }

    public function store(SuratBKStoreRequest $request): Response
    {
        $suratBK = SuratBK::create($request->validated());

        $request->session()->flash('suratBK.id', $suratBK->id);

        return redirect()->route('suratBKs.index');
    }

    public function show(Request $request, SuratBK $suratBK): Response
    {
        return view('suratBK.show', [
            'suratBK' => $suratBK,
        ]);
    }

    public function edit(Request $request, SuratBK $suratBK): Response
    {
        return view('suratBK.edit', [
            'suratBK' => $suratBK,
        ]);
    }

    public function update(SuratBKUpdateRequest $request, SuratBK $suratBK): Response
    {
        $suratBK->update($request->validated());

        $request->session()->flash('suratBK.id', $suratBK->id);

        return redirect()->route('suratBKs.index');
    }

    public function destroy(Request $request, SuratBK $suratBK): Response
    {
        $suratBK->delete();

        return redirect()->route('suratBKs.index');
    }
}
