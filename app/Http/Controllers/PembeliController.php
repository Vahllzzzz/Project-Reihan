<?php

namespace App\Http\Controllers;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembeli = Pembeli::all();
        return view('pembeli.index', compact('pembeli'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pembeli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'telepon' => 'required|string',
        ],
        [
            'nama_pembeli.required' => 'Nama pembeli wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'telepon.required' => 'Telepon wajib diisi.',
        ]);

        Pembeli::create($request->all());
        session()->flash('success', 'Pembeli added successfully.');
        return redirect()->route('pembeli.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pembeli = Pembeli::find($id);
        return view('pembeli.show', compact('pembeli'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembeli = Pembeli::find($id);
        return view('pembeli.edit', compact('pembeli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'telepon' => 'required|string',
        ],
        [
            'nama_pembeli.required' => 'Nama pembeli wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'telepon.required' => 'Telepon wajib diisi.',
        ]);

        $pembeli = Pembeli::find($id);
        $pembeli->update($request->all());

        session()->flash('success', 'Pembeli updated successfully.');
        return redirect()->route('pembeli.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembeli = Pembeli::find($id);
        $pembeli->delete();

        session()->flash('success', 'Pembeli deleted successfully.');
        return redirect()->route('pembeli.index');
    }
}
