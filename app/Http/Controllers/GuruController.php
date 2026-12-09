<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Menampilkan semua data guru
    public function index()
    {
        $gurus = Guru::all();

        return view('guru', compact('gurus'));
    }

    // Menampilkan form tambah guru
    public function create()
    {
        $guru = new Guru();
        $action = 'create';

        return view('guru_form', compact('guru', 'action'));
    }

    // Menyimpan data guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mapel' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        Guru::create($request->only([
            'nama',
            'nip',
            'mapel',
            'email',
            'no_hp',
        ]));

        return redirect('/guru')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Menampilkan form edit guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $action = 'edit';

        return view('guru_form', compact('guru', 'action'));
    }

    // Memperbarui data guru
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mapel' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $guru = Guru::findOrFail($id);

        $guru->update($request->only([
            'nama',
            'nip',
            'mapel',
            'email',
            'no_hp',
        ]));

        return redirect('/guru')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect('/guru')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
