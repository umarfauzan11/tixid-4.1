<?php

namespace App\Models;

use App\Http\Controllers\CinemaController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use function PHPUnit\Framework\returnArgument;

class Schedule extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'movie_id',
        'cinema_id',
        'schedule_time',
        'hours',
        'price',
        'actived',
    ];

    //memanggil relasi cinema, schedule memupunyai FK cinema
    // karena one (cinema) to many (schedule) : nama tunggal
    public function cinema(){ //karena cinema yang megang one nya penamaannya tunggal
        // untuk table yg memegang FK gunakan ini
        return $this->belongsTo(Cinema::class);
    }

    public function movie(){
        return $this->belongsTo(Movie::class);
    }

    // casts: memastikan tipe data. agar json jadi array
    protected function casts(): array
    {
        return [
            'hours' => 'array',
        ];
    }
}
