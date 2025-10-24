<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'merek',
        'harga',
        'stok',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_barang');
    }
}
