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
}
