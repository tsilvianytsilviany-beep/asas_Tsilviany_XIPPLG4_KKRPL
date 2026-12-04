<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->get('login')) {
            return redirect('/login');
        }

        $jumlahGuru = 0;

        return view('dashboard', compact('jumlahGuru'));
    }
}
