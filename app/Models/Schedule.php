<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cinema_id',
        'movie_id',
        'hours',
        'price'
    ];

    protected function casts(): array{
        return [
            //Agar format data yang disimpan array bukan json
            'hours' => 'array'
        ];
    }

    public function cinema(){
        //karena schedule ada FK cinema_id definisikan dengan : belongTo
        return $this->belongsTo(Cinema::class);
    }

    public function movie(){
        return $this->belongsTo(Movie::class);
    }

    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
}
