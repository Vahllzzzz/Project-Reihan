<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
    
class post extends Model
{   
    use HasFactory;
    
    //kolom/field yang boleh di isi
    protected $fillable = ['id','title','content','cover'];
    public $timestamp   =true;

    public function deleteImage(){
        $image_path = public_path().'/images/post/'.$this->cover;
        if(file_exists($image_path)){
            @unlink($image_path);
        }
    }
}