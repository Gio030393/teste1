<?php

namespace App\Livewire\Relatorio;

use App\Models\Registu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class RelatorioGeral extends Component
{
    public $paginationTheme = 'bootstrap';
    public $tangal1;
    public $tangal2;
    #[Layout('layouts.app')]
    #[Title('Relatorio Geral')]
    public function render()
    {
        return view('livewire.relatorio.relatorio-geral',[
            'registus' => \App\Models\Registu::whereBetween('register_date', [$this->tangal1, $this->tangal2])->get(),
            'relatorios' => Registu::where('child_name')->paginate(5),
            'aldeias' => \App\Models\Aldeia::all(),
            'sucos' => \App\Models\Suco::all(),
            'postus' => \App\Models\Postu::all(),
        ]);
    }

    public function buka()
    {
        $this->dispatch('buka-relatorio',[
            'tangal1' => $this->tangal1,
            'tangal2' => $this->tangal2,
        ]);


        

    }
}
