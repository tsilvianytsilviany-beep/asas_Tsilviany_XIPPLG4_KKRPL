<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->get('login')) {
            return redirect('/login');
        }

        $gurus = [
            [
                'nama' => 'Budi Santoso, S.Kom.',
                'mapel' => 'Pemrograman Web',
                'jabatan' => 'Ketua Jurusan'
            ],
            [
                'nama' => 'Sri Amalia, S.Pd.',
                'mapel' => 'Basis Data',
                'jabatan' => 'Guru Produktif'
            ],
            [
                'nama' => 'Andi Pratama, S.T.',
                'mapel' => 'Pemrograman',
                'jabatan' => 'Guru Produktif'
            ],
            [
                'nama' => 'Rina Kartika, S.Kom.',
                'mapel' => 'Desain UI/UX',
                'jabatan' => 'Guru Produktif'
            ],
        ];

        return view('guru', compact('gurus'));
    }
}
