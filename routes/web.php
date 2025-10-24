<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\Biodatas;
use App\Models\Pengguna;
use App\Models\Wali;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Hobi;
use App\Models\Barang;
use App\Models\Pembeli;
use App\Models\Transaksi;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\BiodatasController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RelasiController;
use App\Http\Controllers\TeleponController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return 'ini adalah tes';
});


Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/daftarcrud', function () {
    return view('daftarcrud');
});
Route::get('/data', function () {
    return view('data');
});


// $post = new post;
    // $post->title = "Menjadi diri yang disiplin";
    // $post->content = "agar bisa menjadi orang yang disiplin";
    // $post->save();
    // return $post;Route::get('biodata' , function () {

//    Route::get('biodata' , function () {

//$biodata = new Biodatas;
//$biodata->nama_lengkap = "iham";
//$biodata->jenis_kelamin = "Laki-Laki";
//$biodata->tanggal_lahir = "2009-07-13";
//$biodata->tempat_lahir = "Bandung";
//$biodata->agama = "Islam";
//$biodata->alamat = "Bandung";
//$biodata->telepon = "012903180188//";
//$biodata->email = "iham@gmail.com";
//$biodata->save();
//return $biodata;
//$biodata = Biodatas::all();

//return view('biodata', compact('biodata'));
//});

// Route::get('post', [PostsController::class, 'tampil']);
// Route::get('biodata', [BiodatasController::class, 'tampil']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

route::resource('post', PostsController::class);
route::resource('biodata', BiodatasController::class);
route::resource('pengguna', PenggunaController::class);
route::resource('telepon', TeleponController::class);

// route kelas & murid
route::resource('murid', MuridController::class);
route::resource('kelas', KelasController::class);

// route barang
route::resource('barang', BarangController::class);
route::resource('pembeli', PembeliController::class);
route::resource('transaksi', TransaksiController::class);






// route::get('post.create', [PostsController::class, 'create']);
// route::post('post.store', [PostsController::class, 'store']);

Route::get('one-to-one', [RelasiController::class, 'oneToOne']);
Route::get('/wali-ke-mahasiswa', function () {
    $wali = Wali::with('mahasiswa')->first();
    return "{$wali->nama} adalah wali dari {$wali->mahasiswa->nama}";
});
Route::get('/mahasiswa-ke-wali', function () {
    $mahasiswa = Pengguna::with('wali')->first();
    return "{$mahasiswa->nama} memiliki wali bernama {$mahasiswa->wali->nama}";
});

Route::get('one-to-many', [RelasiController::class, 'oneToMany']);
Route::get('/dosen-ke-mahasiswa', function () {
    $dosen = \App\Models\Dosen::with('mahasiswas')->first();
    $result = "Dosen {$dosen->nama} memiliki mahasiswa: <br>";
    foreach ($dosen->mahasiswas as $mahasiswa) {
        $result .= "- {$mahasiswa->nama} <br>";
    }
    return $result;
});
Route::get('/dosen/{id}/mahasiswa', function ($id) {
    $dosen = \App\Models\Dosen::with('mahasiswas')->find($id);
    $result = "Dosen {$dosen->nama} memiliki mahasiswa: <br>";
    foreach ($dosen->mahasiswas as $mahasiswa) {
        $result .= "- {$mahasiswa->nama} <br>";
    }
    return $result;
});

Route::get('/mahasiswa-ke-dosen', function () {
    $mahasiswa = Mahasiswa::with('dosen')->first();
    return "Mahasiswa {$mahasiswa->nama} memiliki dosen pembimbing bernama {$mahasiswa->dosen->nama}";
});

Route::get('many-to-many', [RelasiController::class, 'manyToMany']);

Route::get('/hobi/bola', function () {
    $hobi = Hobi::where('nama_hobi', 'Bermain Bola')->first();
    foreach ($hobi->mahasiswas as $mhs) {
        echo $mhs->nama . '<br>';
    }
});

Route::get('eloquent', [RelasiController::class, 'eloquent']);