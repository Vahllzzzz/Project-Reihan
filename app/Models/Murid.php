<?php

namespace App\Models;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murid';

    protected $fillable = [
        'nama_murid',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'agama',
        'alamat',
        'email',
        'id_kelas',
    ];


    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
}
