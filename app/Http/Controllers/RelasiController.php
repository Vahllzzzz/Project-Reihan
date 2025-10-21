<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class RelasiController extends Controller
{
    public function oneToOne()
    {
        $mahasiswa = Mahasiswa::with('wali')->get();
        return view('relasi.one-to-one', compact('mahasiswa'));
    }

    public function oneToMany()
    {
        $dosen = \App\Models\Dosen::with('mahasiswas')->get();
        return view('relasi.one-to-many', compact('dosen'));
    }

    public function manyToMany()
    {
        $mahasiswas = Mahasiswa::with('hobis')->get();
        return view('relasi.many-to-many', compact('mahasiswas'));
    }

    public function eloquent()
    {
        // ambil semua data mahasiswa beserta wali, dosen, dan hobinya
        $mahasiswas = Mahasiswa::with('wali', 'dosen', 'hobis')->get();

        // tampilkan data ke view
        return view('relasi.eloquent', compact('mahasiswas'));
    }

}
