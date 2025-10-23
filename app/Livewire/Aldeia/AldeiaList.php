<?php

namespace App\Livewire\Aldeia;

use App\Models\Aldeia;
use App\Models\Suco;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class AldeiaList extends Component
{
    public $name, $suco_id, $description, $search;
    use \Livewire\WithPagination;
    public $paginationTheme = 'bootstrap';
    #[Layout('layouts.app')]
    #[Title('Aldeias')]
    public function render()
    {
        return view('livewire.aldeia.aldeia-list',[
            'aldeias' => Aldeia::where('name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5),
            'sucos' => Suco::all()
        ]
    );
    }

    public function create(){
        
        $this->validate([
            'name' => 'required',
            'suco_id' => 'required',
            'description' => 'nullable',    
        ]);

        Aldeia::create([
            'name' => $this->name,
            'suco_id' => $this->suco_id,
            'description' => $this->description,
        ]);

        session()->flash('message', 'Aldeia has been created successfully.');
         return redirect()->route('aldeias');
        

        
    }

      public function hamos($id){
        Aldeia::find($id)->delete();
        session()->flash('message', 'Estudante deleted successfully.');
    }



}
