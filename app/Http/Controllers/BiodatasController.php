<?php

namespace App\Http\Controllers;

use App\Models\Biodatas;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\File;

class BiodatasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $biodatas = Biodatas::all();

        return view('biodata.index', compact('biodatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('biodata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'nama_lengkap' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required|string|max:255',
                'agama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'telepon' => 'required|string|max:15',
                'email' => 'required|email|max:255',
            ],
            [
                'nama_lengkap.required' => "Nama Lengkap tidak boleh kosong!",
                'jenis_kelamin.required' => "Jenis Kelamin tidak boleh kosong!",
                'tanggal_lahir.required' => "Tanggal Lahir tidak boleh kosong!",
                'tempat_lahir.required' => "Tempat Lahir tidak boleh kosong!",
                'agama.required' => "Agama tidak boleh kosong!",
                'alamat.required' => "Alamat tidak boleh kosong!",
                'telepon.required' => "Telepon tidak boleh kosong!",
                'email.required' => "Email tidak boleh kosong!"
            ]
        );

        $biodatas = new Biodatas;
        $biodatas->nama_lengkap = $request->nama_lengkap;
        $biodatas->jenis_kelamin = $request->jenis_kelamin;
        $biodatas->tanggal_lahir = $request->tanggal_lahir;
        $biodatas->tempat_lahir = $request->tempat_lahir;
        $biodatas->agama = $request->agama;
        $biodatas->alamat = $request->alamat;
        $biodatas->telepon = $request->telepon;
        $biodatas->email = $request->email;

        if($request->hasFile('cover')){
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalExtension();
            $img->move('images/biodata', $name);
            $biodatas->cover = $name;
        }

        $biodatas->save();

        session()->flash('success', 'Data berhasil ditambahkan.');
        return redirect()->route('biodata.index');
    }

    public function store2(StoreUserRequest $request)
    {
        // The incoming request is valid...

        // Retrieve the validated input data...
        $validated = $request->validated();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $biodatas = Biodatas::findOrFail($id);
        return view('biodata.show', compact('biodatas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $biodatas = Biodatas::findOrFail($id);
        return view('biodata.edit', compact('biodatas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate(
            [
                'nama_lengkap' => 'required|string|max:255',
                'jenis_kelamin' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required|string|max:255',
                'agama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'telepon' => 'required|string|max:15',
                'email' => 'required|email|max:255',
            ],
            [
                'nama_lengkap.required' => "Nama Lengkap tidak boleh kosong!",
                'jenis_kelamin.required' => "Jenis Kelamin tidak boleh kosong!",
                'tanggal_lahir.required' => "Tanggal Lahir tidak boleh kosong!",
                'tempat_lahir.required' => "Tempat Lahir tidak boleh kosong!",
                'agama.required' => "Agama tidak boleh kosong!",
                'alamat.required' => "Alamat tidak boleh kosong!",
                'telepon.required' => "Telepon tidak boleh kosong!",
                'email.required' => "Email tidak boleh kosong!"
            ]
        );

        $biodatas                   = Biodatas::findOrFail($id);
        $biodatas->nama_lengkap     = $request->nama_lengkap;
        $biodatas->jenis_kelamin    = $request->jenis_kelamin;
        $biodatas->tanggal_lahir    = $request->tanggal_lahir;
        $biodatas->tempat_lahir     = $request->tempat_lahir;
        $biodatas->agama            = $request->agama;
        $biodatas->alamat           = $request->alamat;
        $biodatas->telepon          = $request->telepon;
        $biodatas->email            = $request->email;

        if($request->hasFile('cover')){
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalExtension();
            $img->move('images/biodata', $name);
            $biodatas->cover = $name;
        }

        $biodatas->save();

        session()->flash('success', 'Data berhasil diupdate.');
        return redirect()->route('biodata.index');
    }

    public function update2(StoreUserRequest $request, string $id)
    {
        // The incoming request is valid...

        // Retrieve the validated input data...
        $validated = $request->validated();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $biodatas = Biodatas::findOrFail($id);

        if($biodatas->cover){
            $filePath = public_path().'/images/biodata/'.$biodatas->cover;
            if(file_exists($filePath)){
                File::delete($filePath);
            }
        }

        $biodatas->delete();
        return redirect()->route('biodata.index')->with('success', 'Data berhasil dihapus.');
    }
}
