<?php

namespace App\Livewire\Aldeia;

use App\Models\Aldeia;
use App\Models\Suco;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class AldeiaRenova extends Component
{
    public $name, $suco_id, $description, $search,$aldeia;
    #[Layout('layouts.app')]
    #[Title('Renova Dadus Aldeia')]
    public function render()
    {
        return view('livewire.aldeia.aldeia-renova',[
            'sucos' => Suco::all(),
        ]);
    }

    
        public function mount($id){
        $this->aldeia = Aldeia::find($id);
        $this->name = $this->aldeia->name;
        $this->suco_id = $this->aldeia->suco_id;
        $this->description = $this->aldeia->description;

    }


        public function update(){
        $validate = $this->validate([
          'name' => 'required|string|max:255',
          'suco_id' => 'required',
        'description' => 'nullable|string',
        ]);

        $this->aldeia->name = $validate['name'];
        $this->aldeia->suco_id = $validate['suco_id'];
        $this->aldeia->description= $validate['description'];
        $this->aldeia->update ();
        session()->flash('message', 'aldeia updated successfully.');
        return redirect()->to('/aldeia');
        
    }
}
