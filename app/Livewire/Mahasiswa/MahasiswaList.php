<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class MahasiswaList extends Component
{
    use \Livewire\WithPagination;

    #[Title('Postu | Maternidade')]
    #[Layout('layouts.app')]
    public $paginationTheme = 'bootstrap';
    public $nim, $nama_mahasiswa, $email, $password, $program_studi, $angkatan, $status_akun, $search;
    public function render()
    {
        return view('livewire.mahasiswa.mahasiswa-list', [
            // You can pass data to the view here if needed
            'mahasiswas' => \App\Models\Mahasiswa::where(
                'nim','like', '%'.$this->search.'%')
                 ->orderBy('id', 'desc')
                 ->paginate(5)
            
        ]);


    }

    //public function createMahasiswa()
    public function create()
    {
        $this->validate([
            'nim' => 'required|string|unique:mahasiswas,nim|max:20',
            'nama_mahasiswa' => 'required|string|max:100',
            'email' => 'required|string|email|unique:mahasiswas,email|max:100',
            'password' => 'required|string|min:6',
            'program_studi' => 'nullable|string|max:100',
            'angkatan' => 'nullable|digits:4|integer',
            'status_akun' => 'required|in:aktif,nonaktif',
        ]);

        \App\Models\Mahasiswa::create([
            'nim' => $this->nim,
            'nama_mahasiswa' => $this->nama_mahasiswa,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'program_studi' => $this->program_studi,
            'angkatan' => $this->angkatan,
            'status_akun' => $this->status_akun,
        ]);

        session()->flash('message', 'Mahasiswa successfully created.');
        return redirect()->to('/mahasiswa');
    }
}
