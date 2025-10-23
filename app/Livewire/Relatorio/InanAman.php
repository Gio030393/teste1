<?php

namespace App\Livewire\Relatorio;

use App\Models\Aldeia;
use App\Models\Parents;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class InanAman extends Component
{
     #[Layout('layouts.app')] 
    #[Title('inan aman')]
    public function render()
    {
        return view('livewire.relatorio.inan-aman',[
            'parents' => Parents::all(),
            'aldeias' => Aldeia::all(),

        ]);
    }
}
