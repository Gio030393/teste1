<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registu extends Model
{
    protected $fillable =[
    'parent_id',
    'doutor_id',
    'register_number',
    'register_date',
    'child_name',
    'child_birth_date',
    'child_gender',
    'child_weight',
    'child_place_of_birth',
    'notes'
  ];

  // Define relationship to Parent model
  public function parents()
  {
    return $this->belongsTo(Parents::class, 'parent_id'); 

 
}
  // Define relationship to Doutor model
public function doutor()
  {
    return $this->belongsTo(Doutor::class); 
}

}