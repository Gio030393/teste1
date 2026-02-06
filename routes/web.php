<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Aldeia\AldeiaList;
use App\Livewire\Aldeia\AldeiaRenova;
use App\Livewire\Parents\ParentsList;
use App\Livewire\Postu\PostuRenova;
use App\Livewire\Registu\Registu;
use App\Livewire\Registu\RegistuList;
use App\Livewire\Relatorio\InanAman;
use App\Livewire\Relatorio\RelatorioGeral;
use App\Livewire\Suco\SucoRenova;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
//---------------------------------------------------------------------------------------------------------------------------    
Route::get('/aldeia', AldeiaList::class)->middleware(['auth', 'verified'])->name('aldeias');
Route::get('/aldeia/{id}/renova', AldeiaRenova::class)->middleware(['auth', 'verified'])->name('aldeia.renova');
//---------------------------------------------------------------------------------------------------------------------------
Route::get('/suco', App\Livewire\Suco\SucoList::class)->middleware(['auth', 'verified'])->name('sucos');
Route::get('/suco/{id}/renova', SucoRenova::class)->middleware(['auth', 'verified'])->name('suco.renova');

//---------------------------------------------------------------------------------------------------------------------------
Route::get('/parents', ParentsList::class)->middleware(['auth', 'verified'])->name('parents');
//---------------------------------------------------------------------------------------------------------------------------

//Route::get('/registu', Registu::class)->middleware(['auth', 'verified'])->name('registu');
Route::get('/registu', RegistuList::class)->middleware(['auth', 'verified'])->name('registus');
//---------------------------------------------------------------------------------------------------------------------------
Route::get('/postu', App\Livewire\Postu\PostuList::class)->middleware(['auth', 'verified'])->name('postus'); 
Route::get('/postu/{id}/renova', PostuRenova::class)->middleware(['auth', 'verified'])->name('postu.renova');

//---------------------------------------------------------------------------------------------------------------------------
Route::get('/doutor', App\Livewire\Doutor\DoutorList::class)->middleware(['auth', 'verified'])->name('doutors');
//Route::get('/doutor/{id}/renova', App\Livewire\Doutor\DoutorRenova::class)->middleware(['auth', 'verified'])->name('doutor.renova');
//---------------------------------------------------------------------------------------------------------------------------
Route::get('/relatoriogeral', RelatorioGeral::class)->middleware(['auth', 'verified'])->name('relatoriogeral');
Route::get('/inanaman', InanAman::class)->middleware(['auth','verified'])->name('inanaman');
//---------------------------------------------------------------------------------------------------------------------------
Route::get('/artigu', App\Livewire\Artikel\ArtikelList::class)->middleware(['auth', 'verified'])->name('artigus');
Route::get('/artigu/create', App\Livewire\Artikel\ArtikelCreate::class)->middleware(['auth', 'verified'])->name('artigu.renova');
Route::get('/artigu/{id}/show', App\Livewire\Artikel\ArtikelShow::class)->middleware(['auth', 'verified'])->name('artigu.show');
//-----------------------------------------------------------------------------------------------------------
Route::get('/mahasiswa', App\Livewire\Mahasiswa\MahasiswaList::class)->middleware(['auth', 'verified'])->name('mahasiswas');

//-----------------------------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
