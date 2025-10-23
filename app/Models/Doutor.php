<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doutor extends Model
{
    //mass assignable attributes
    protected $fillable = [
        'name',
        'specialty',
        'phone',
        'email'
    ];

    // Define relationship to Registu model
    public function registus()
    {
        return $this->hasMany(Registu::class);  
}

}
