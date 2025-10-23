<?php

namespace App\Livewire\Postu;

use App\Models\Postu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
class PostuList extends Component
{
    #[Title('Postu | Maternidade')]
    #[Layout('layouts.app')]

    public $name, $description, $search;
    use \Livewire\WithPagination;
    public $paginationTheme = 'bootstrap';
    public function render()
    {
        return view('livewire.postu.postu-list',[
            'postus' => Postu::where('name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5)
        ]);
    }


    public function create()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Postu::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        session()->flash('message', 'Postu successfully created.');
        return redirect()->to('/postu');
    }

         public function hamos($id){
        Postu::find($id)->delete();
        session()->flash('message', 'Dadus Postu deleted successfully.');
    }


} 
