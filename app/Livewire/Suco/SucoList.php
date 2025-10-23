<?php

namespace App\Livewire\Suco;

use App\Models\Postu;
use App\Models\Suco;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class SucoList extends Component
{
    public $name, $postu_id, $description,$search;
    use \Livewire\WithPagination;
    public $paginationTheme = 'bootstrap';
 
    
    #[Layout('layouts.app')]
    #[Title('Sucos')]
    public function render()
    {
        return view('livewire.suco.suco-list',[
            'sucos' => Suco::where('name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5),
            'postus' => Postu::all(),
        ]);
    }


    public function create(){
        
        $this->validate([
            'name' => 'required|string|max:255',
            'postu_id' => 'required|integer|exists:postus,id',
            'description' => 'nullable|string',
        ]);

        Suco::create([
            'name' => $this->name,
            'postu_id' => $this->postu_id,
            'description' => $this->description,
        ]);

        session()->flash('message', 'Suku has been created successfully.');
        return redirect()->route('sucos');


        
    }

      public function hamos($id){
        Suco::find($id)->delete();
        session()->flash('message', 'Estudante deleted successfully.');
    }
}
