<?php

namespace App\Livewire\Registu;

use App\Models\Doutor;
use App\Models\Parents;
use App\Models\Registu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class RegistuList extends Component
{
    public $parent_id,
    $doutor_id,
    $register_number, 
    $register_date, 
    $child_name, 
    $child_birth_date,
    $child_gender, 
    $child_weight, 
    $child_place_of_birth, 
    $notes;
    public $search;
    public $doutor;
    use \Livewire\WithPagination;
    public $paginationTheme = 'bootstrap';
    #[Layout('layouts.app')]
    #[Title('Registu Maternidade')]
    public function render()
    {
        return view('livewire.registu.registu-list',[
            'registus' => Registu::where('child_name', 'like', '%'.$this->search.'%')
                        ->orderBy('id', 'desc')
                        ->paginate(5),
            'parents' => Parents::all(),
            'doutors' =>Doutor::all(),
        ]);
    }
    public function create()
    {
        $this->validate([
            'parent_id' => 'exists:parents,id',
            'doutor_id' => 'exists:doutors,id',
            'register_number' => 'required|string|max:255',
            'register_date' => 'required|date',
            'child_name' => 'required|string|max:255',
            'child_birth_date' => 'required|date',
            'child_gender' => 'required|in:Male,Female',
            'child_weight' => 'required|numeric',
            'child_place_of_birth' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);
        Registu::create([
            'parent_id' => $this->parent_id,
            'doutor_id' => $this->doutor_id,
            'register_number' => $this->register_number,
            'register_date' => $this->register_date,
            'child_name' => $this->child_name,
            'child_birth_date' => $this->child_birth_date,
            'child_gender' => $this->child_gender,
            'child_weight' => $this->child_weight,
            'child_place_of_birth' => $this->child_place_of_birth,
            'notes' => $this->notes,
        ]);
        session()->flash('message', 'Dadus Registu created successfully.');
        $this->resetInputFields();
        
    }
    private function resetInputFields(){
        $this->parent_id = '';
        $this->doutor_id = '';
        $this->register_number = '';
        $this->register_date = '';
        $this->child_name = '';
        $this->child_birth_date = '';
        $this->child_gender = '';
        $this->child_weight = '';
        $this->child_place_of_birth = '';
        $this->notes = '';
    }   

    

    public function hamos($id){
        Registu::find($id)->delete();
        session()->flash('message', 'Dadus Registu deleted successfully.');
    }
}
