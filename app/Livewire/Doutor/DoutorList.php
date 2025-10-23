<?php

namespace App\Livewire\Doutor;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class DoutorList extends Component
{
     use \Livewire\WithPagination;
    public $name, $specialty, $phone, $email, $search;
    #[Layout('layouts.app')]
    #[Title('Dadus Doutor')]
   
    public $paginationTheme = 'bootstrap';
    public function render()
    {
        return view('livewire.doutor.doutor-list',[
            'doutors' => \App\Models\Doutor::where('name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5)
        ]);
    }

    public function create()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        \App\Models\Doutor::create([
            'name' => $this->name,
            'specialty' => $this->specialty,
            'phone' => $this->phone,
            'email' => $this->email,
        ]);

        session()->flash('message', 'Doutor successfully created.');
        return redirect()->to('/doutor');
    }

         public function hamos($id){
        \App\Models\Doutor::find($id)->delete();
        session()->flash('message', 'Dadus Doutor deleted successfully.');
    }
}
