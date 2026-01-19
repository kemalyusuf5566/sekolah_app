<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::paginate(10);
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        $users = User::where('role', 'guru')->get();
        return view('admin.guru.create', compact('users'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'user_id' => 'required|unique:gurus',
            'nip' => 'required|unique:gurus',
            'nama' => 'required'
        ]);

        Guru::create($r->all());

        return redirect()->route('admin.guru.index');
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $r, Guru $guru)
    {
        $guru->update($r->all());
        return redirect()->route('admin.guru.index');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return back();
    }
}
