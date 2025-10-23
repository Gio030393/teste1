<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suco extends Model
{
    protected $fillable = ['name', 'postu_id', 'description'];

    public function postu()
    {
        return $this->belongsTo(Postu::class);
    }

    public function aldeias()
    {
        return $this->hasMany(Aldeia::class);
    }   
}
