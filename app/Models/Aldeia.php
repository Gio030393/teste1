<?php

namespace App\Models;

use App\Models\Parents as ModelsParents;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\parents;

class Aldeia extends Model
{
    protected $fillable = ['name', 'suco_id', 'description'];

    public function suco()
    {
        return $this->belongsTo(Suco::class);
    }
    public function parents()
    {
        return $this->hasMany(ModelsParents::class);
    }
     

    public function registers()
    {
        return $this->hasMany(Registu::class);
    }


}
