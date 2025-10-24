<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Murid;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
    ];

    public function murid()
    {
        return $this->hasMany(Murid::class, 'id_kelas');
    }
}
