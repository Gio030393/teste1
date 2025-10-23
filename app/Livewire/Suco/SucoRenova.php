<?php

namespace App\Livewire\Suco;

use App\Models\Postu;
use App\Models\Suco;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class SucoRenova extends Component
{
     public $name, $postu_id, $description,$suco;
    #[Layout('layouts.app')]
    #[Title('Renova Dadus Sucos')]
    public function render()
    {
        return view('livewire.suco.suco-renova',[

            'postus' => Postu::all(),
        ]);
    }

        public function mount($id){
        $this->suco = Suco::find($id);
        $this->name = $this->suco->name;
        $this->postu_id = $this->suco->postu_id;
        $this->description = $this->suco->description;

    }

        public function update(){
        $validate = $this->validate([
          'name' => 'required|string|max:255',
          'postu_id' => 'required',
        'description' => 'nullable|string',
        ]);

        $this->suco->name = $validate['name'];
        $this->suco->postu_id = $validate['postu_id'];
        $this->suco->description= $validate['description'];
        $this->suco->update ();
        session()->flash('message', 'suco updated successfully.');
        return redirect()->to('/suco');
        
    }
}
