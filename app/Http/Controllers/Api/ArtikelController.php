<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Http\Resources\ArtikelResource;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Menggunakan paginate (misal 10 per halaman) agar API tetap ringan
        $artikels = Artikel::with('mahasiswa')
            ->latest()
            ->paginate(10);
        
        return ArtikelResource::collection($artikels);
    }

    /**
     * Display the specified resource.
     */
    // Menggunakan Route Model Binding: Laravel otomatis mencari Artikel berdasarkan ID
    public function show(Artikel $artikel)
    {
        // Load relasi jika belum ter-load
        $artikel->load('mahasiswa');

        return new ArtikelResource($artikel);
    }
}