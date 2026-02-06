<?php

use Illuminate\Support\Facades\Route;


Route::get('/artigu', [App\Http\Controllers\Api\ArtikelController::class, 'index']);
Route::get('/artigu/{id}', [App\Http\Controllers\Api\ArtikelController::class, 'show']);


//Route::get('/aldeia/{id}/renova', AldeiaRenova::class)->middleware(['auth', 'verified'])->name('aldeia.renova');

