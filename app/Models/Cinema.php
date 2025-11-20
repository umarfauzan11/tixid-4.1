<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class cinema extends Model
{
    //mendaftar soft delete
    use SoftDeletes;
    protected $fillable = [
        'name',
        'location',
    ];

    // fungsi relasi karna one to many, namanya jamak
    public function schedules()
    {
        // pendefinisian jenis relasi (one to one / one to many)
        return $this->hasMany(Schedule::class); //kalo one to one pake hasOne
    }
}
