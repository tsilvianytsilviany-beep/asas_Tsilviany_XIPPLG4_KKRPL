<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = $request->session()->get('login', false);

        return view('dashboard', compact('admin'));
    }
}
