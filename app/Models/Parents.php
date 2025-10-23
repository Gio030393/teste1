<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parents extends Model
{
    protected $fillable = [
        'aldeia_id',
        'mother_name',
        'mother_bird_date',
        'mother_place_of_birth',
        'photo1',
        'father_name',
        'father_bird_date',
        'father_place_of_birth',
        'photo2',
        'notes'
    ];

    public function aldeia()
    {
        return $this->belongsTo(Aldeia::class);
    }
    public function registus()
    {
        return $this->hasMany(Registu::class);
    }


}
