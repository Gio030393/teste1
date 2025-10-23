<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postu extends Model
{
    protected $fillable = ['name', 'description'];

    public function sucos()
    {
        return $this->hasMany(Suco::class);
    }
}
