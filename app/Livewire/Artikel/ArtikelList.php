<?php

namespace App\Livewire\Artikel;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Artikel;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ArtikelList extends Component
{
    use WithPagination;
    public $search;
    public $paginationTheme = 'bootstrap';

    #[Title('Postu | Maternidade')]
    #[Layout('layouts.app')]

    public function render()
    {
        return view('livewire.artikel.artikel-list', [
            'artike' => Artikel::where('title', 'like', '%' . $this->search . '%')
                ->orderBy('id', 'desc')
                ->paginate(5),

            'mahasiswas' => \App\Models\Mahasiswa::all(),
        ]);
    }

    // Delete Artikel
    public function delete($id)
    {
        $artikel = Artikel::findOrFail($id);

        // Hapus file PDF dari storage jika ada
        if ($artikel->file_pdf && Storage::disk('public')->exists($artikel->file_pdf)) {
            Storage::disk('public')->delete($artikel->file_pdf);
        }

        // Hapus data artikel dari database
        $artikel->delete();

        // Kirim pesan ke session / user
        session()->flash('message', 'Artikel berhasil dihapus!');
    }
}
