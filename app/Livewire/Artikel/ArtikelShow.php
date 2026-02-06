<?php

namespace App\Livewire\Artikel;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class ArtikelShow extends Component
{
    public $arti;
    #[Title('Postu | Maternidade')]
    #[Layout('layouts.app')]

    public function mount($id)
    {
        $this->arti = \App\Models\Artikel::findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.artikel.artikel-show', [
            'mahasiswas' => \App\Models\Mahasiswa::all(),        
            
        ]); 
    }


}
