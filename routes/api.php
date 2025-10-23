<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EstudanteController;



Route::middleware(['auth:sanctum'])->group(function(){

});

Route::get('/estudante', [EstudanteController::class, 'index']);


