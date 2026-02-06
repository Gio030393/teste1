<?php

namespace App\Livewire\Artikel;

use App\Models\Artikel;
use App\Models\Mahasiswa;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ArtikelCreate extends Component
{ 
    use WithFileUploads;

    #[Title('Postu | Maternidade')]
    #[Layout('layouts.app')]
   
    public $title;
    public $content;
    public $file_pdf;
    public $nama_mahasiswa; // Ini berisi ID Mahasiswa
    public $status = 'draft'; // Beri nilai default agar form tidak kosong di awal
    
    public function render()
    {
        return view('livewire.artikel.artikel-create', [
            // Gunakan orderBy agar list mahasiswa lebih rapi
            'mahasiswas' => Mahasiswa::orderBy('nama_mahasiswa', 'asc')->get(),
        ]);
    }

    public function create()
    {
        // Validasi
        $validated = $this->validate([
            'title'          => 'required|string|min:5|max:255',
            'content'        => 'required|string',
            'file_pdf'       => 'required|file|mimes:pdf|max:20480', // 20MB
            'nama_mahasiswa' => 'required|exists:mahasiswas,id',
            'status'         => 'required|in:draft,published,archived',
        ]);

        // Upload PDF dengan nama unik
        $filePath = $this->file_pdf->store('pdfs', 'public');

        // Simpan ke Database
        Artikel::create([
            'title'        => $this->title,
            'content'      => $this->content,
            'file_pdf'     => $filePath,
            'mahasiswa_id' => $this->nama_mahasiswa,
            'status'       => $this->status,
        ]);

        session()->flash('message', 'Artigu foin sae kria ho susesu!');
        return redirect()->to('/artigu');
    }
}