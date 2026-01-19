<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUser' => User::count(),
            'admin'     => User::where('role', 'admin')->count(),
            'guru'      => User::where('role', 'guru')->count(),
            'bk'        => User::where('role', 'bk')->count(),
            'walikelas' => User::where('role', 'walikelas')->count(),
            'hubin'     => User::where('role', 'hubin')->count(),
            'bkk'       => User::where('role', 'bkk')->count(),
        ]);
    }
}
