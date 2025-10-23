<?php

namespace App\Livewire\Postu;

use App\Models\Postu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class PostuRenova extends Component
{
    public $name, $description, $postu;
    
    #[Title('Renova Dadus Postu')]
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.postu.postu-renova');
    }


        public function mount($id){
        $this->postu = Postu::find($id);
        $this->name = $this->postu->name;
        $this->description = $this->postu->description;

    }

    public function update(){
        $validate = $this->validate([
          'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->postu->name = $validate['name'];
        $this->postu->description= $validate['description'];
        $this->postu->update ();
        session()->flash('message', 'Postu updated successfully.');
        return redirect()->to('/postu');
        
    }
}
