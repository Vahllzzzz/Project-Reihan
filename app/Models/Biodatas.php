<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodatas extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'agama',
        'alamat',
        'telepon',
        'email',
        'cover'
    ];
    public $timestamp   =true;
    
    public function deleteImage(){
        $image_path = public_path().'/images/biodata/'.$this->cover;
        if(file_exists($image_path)){
            @unlink($image_path);
        }
    }
}