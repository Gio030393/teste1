<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estudante;
use App\Models\Student;

class EstudanteController extends Controller
{
    public function index()
    {
        return "Daftar Estudante";
    }

    
}
