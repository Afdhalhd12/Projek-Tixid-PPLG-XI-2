<?php

namespace App\Models;  //alamat namespace

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Cinema extends Model
{
    use SoftDeletes;
    //mendaftarkan kolom kolom selain yang bawaannya, selain id dan timestamps softdeletes agar dapat diisi datanya ke kolom
    protected $fillable = ['name', 'location'];

    //mendefinisikan relasi one to many dengan model Schedule, (cinema ke schedule)
    // many di schedule jadi nama fungsi jamak
    public function schedules(){
        //panggil jenis relasi, hasMany karena one to many
        //kalau one to one pakai hasOne
        return $this->hasMany(Schedule::class);
    }
}
