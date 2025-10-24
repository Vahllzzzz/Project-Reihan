<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    protected $table = 'pembeli';

    protected $fillable = [
        'nama_pembeli',
        'jenis_kelamin',
        'telepon',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pembeli');
    }
}
