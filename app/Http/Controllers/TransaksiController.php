<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = Transaksi::all();
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $pembeli = Pembeli::all();
        $barang = Barang::all();
        return view('transaksi.create', compact('pembeli', 'barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jumlah' => 'required|integer',
            'total_harga' => 'required|integer',
            'id_pembeli' => 'required|integer',
            'id_barang' => 'required|integer',
        ],
        [
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'total_harga.required' => 'Total harga wajib diisi.',
            'id_pembeli.required' => 'ID pembeli wajib diisi.',
            'id_barang.required' => 'ID barang wajib diisi.',
        ]);

        Transaksi::create($request->all());

        session()->flash('success', 'Transaksi added successfully.');
        return redirect()->route('transaksi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pembeli = Pembeli::all();
        $barang = Barang::all();
        return view('transaksi.edit', compact('transaksi', 'pembeli', 'barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jumlah' => 'required|integer',
            'total_harga' => 'required|integer',
            'id_pembeli' => 'required|integer',
            'id_barang' => 'required|integer',
        ],
        [
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'total_harga.required' => 'Total harga wajib diisi.',
            'id_pembeli.required' => 'ID pembeli wajib diisi.',
            'id_barang.required' => 'ID barang wajib diisi.',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($request->all());

        session()->flash('success', 'Transaksi updated successfully.');
        return redirect()->route('transaksi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembeli = Transaksi::findOrFail($id);
        $pembeli->delete();

        session()->flash('success', 'Transaksi deleted successfully.');
        return redirect()->route('transaksi.index');
    }
}
