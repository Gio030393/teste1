<?php

namespace App\Livewire\Parents;

use App\Models\Aldeia;
use App\Models\Parents;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
 use \Livewire\WithFileUploads;
use Livewire\Component;

class ParentsList extends Component
{
    use WithFileUploads;
      use \Livewire\WithPagination;
   
    public $aldeia_id, $mother_name, $mother_bird_date,$mother_place_of_birth,$photo1,$photo2;
    public $father_name, $father_bird_date, $father_place_of_birth, $notes, $search;
    #[Layout('layouts.app')]
    #[Title('Parents List')]
    public $paginationTheme = 'bootstrap';
    public function render()
    {
        return view('livewire.parents.parents-list',[
            'aldeias' => Aldeia::all(),
            'parents' => Parents::where('mother_name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5)
        ]);
    }

    public function create(){
        $this->validate([
            'aldeia_id' => 'required',
            'mother_name' => 'required',
            'mother_bird_date' => 'required',
            'mother_place_of_birth' => 'required',
            'photo1' => 'required|image|max:1024', // 1MB Max
            'father_name' => 'required',
            'father_bird_date' => 'required',
            'father_place_of_birth' => 'required',
            'photo2' => 'required|image|max:1024', // 1MB Max
            'notes' => 'required',

        ]);

    if ($this->photo1) {
        $coverPath = $this->photo1->store('cover', 'public');
    } else {
        $coverPath = null;
    }

    if ($this->photo2) {
        $photoPath = $this->photo2->store('cover', 'public');
    } else {
        $photoPath = null;
    }

    $data = [
        'aldeia_id' => $this->aldeia_id,
        'mother_name' => $this->mother_name,
        'mother_bird_date' => $this->mother_bird_date,
        'mother_place_of_birth' => $this->mother_place_of_birth,
        'photo1' => $coverPath,
        'father_name' => $this->father_name,
        'father_bird_date' => $this->father_bird_date,
        'father_place_of_birth' => $this->father_place_of_birth,
        'photo2' => $photoPath,
        'notes' => $this->notes,
    ];

    Parents::create($data);
    session()->flash('status', 'Profesor cria ho sucesso!');
    return redirect()->route('parents');


    }

   public function delete($id){
        Parents::find($id)->delete();
        session()->flash('message', 'Parent deleted successfully.');
    }
  }
