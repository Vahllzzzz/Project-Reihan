<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Murid;
use App\Models\Kelas;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $murid = Murid::all();
        return view('murid.index', compact('murid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('murid.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_murid' => 'required|string|max:100',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string',
            'agama' => 'required|string',
            'alamat' => 'required|string|max:200',
            'email' => 'required|email|unique:murid,email',
            'id_kelas' => 'required|exists:kelas,id',
        ],
        [
            'nama_murid.required' => "Nama Murid tidak boleh kosong!",
            'jenis_kelamin.required' => "Jenis Kelamin tidak boleh kosong!",
            'tanggal_lahir.date' => "Tanggal Lahir harus berupa tanggal yang valid!",
            'tanggal_lahir.required' => "Tanggal Lahir tidak boleh kosong!",
            'tempat_lahir.required' => "Tempat Lahir tidak boleh kosong!",
            'agama.required' => "Agama tidak boleh kosong!",
            'alamat.required' => "Alamat tidak boleh kosong!",
            'email.required' => "Email tidak boleh kosong!",
            'email.unique' => "Email sudah digunakan!",
            'id_kelas.required' => "Kelas harus dipilih!",
            // Additional custom messages can be added here
        ]);

        Murid::create([
            'nama_murid' => $request->nama_murid,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'id_kelas' => $request->id_kelas,
        ]);

        session()->flash('success', 'Murid created successfully.');
        return redirect()->route('murid.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $murid = Murid::findOrFail($id);
        $kelas = $murid->kelas;
        return view('murid.show', compact('murid', 'kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $murid = Murid::findOrFail($id);
        $kelas = Kelas::all();
        return view('murid.edit', compact('kelas', 'murid'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_murid' => 'required|string|max:100',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string',
            'agama' => 'required|string',
            'alamat' => 'required|string|max:200',
            'email' => 'required|email|unique:murid,email,'.$id,
            'id_kelas' => 'required|exists:kelas,id',
        ],
        [
            'nama_murid.required' => "Nama Murid tidak boleh kosong!",
            'jenis_kelamin.required' => "Jenis Kelamin tidak boleh kosong!",
            'tanggal_lahir.date' => "Tanggal Lahir harus berupa tanggal yang valid!",
            'tanggal_lahir.required' => "Tanggal Lahir tidak boleh kosong!",
            'tempat_lahir.required' => "Tempat Lahir tidak boleh kosong!",
            'agama.required' => "Agama tidak boleh kosong!",
            'alamat.required' => "Alamat tidak boleh kosong!",
            'email.required' => "Email tidak boleh kosong!",
            'email.unique' => "Email sudah digunakan!",
            'id_kelas.required' => "Kelas harus dipilih!",
            // Additional custom messages can be added here
        ]);

        $murid = Murid::findOrFail($id);
        $murid->update([
            'nama_murid' => $request->nama_murid,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'id_kelas' => $request->id_kelas,
        ]);

        session()->flash('success', 'Murid updated successfully.');
        return redirect()->route('murid.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $murid = Murid::findOrFail($id);
        $murid->delete();

        session()->flash('success', 'Murid deleted successfully.');
        return redirect()->route('murid.index');
    }
}
