<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan Halaman 1: Form Input Nama dan NIM
    public function index()
    {
        return view('form');
    }

    // Menyimpan input Nama dan NIM ke dalam Session
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        $request->session()->put('nama', $request->input('nama'));
        $request->session()->put('nim', $request->input('nim'));

        return redirect('/hasil');
    }

    // Menampilkan Halaman 2: Mengambil Nama dan NIM dari Session
    public function show(Request $request)
    {
        $nama = $request->session()->get('nama');
        $nim  = $request->session()->get('nim');

        return view('hasil', compact('nama', 'nim'));
    }
}
