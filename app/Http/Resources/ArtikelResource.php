<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ArtikelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'judul'            => $this->title,
            'isi_konten'       => $this->content,
            'status'           => $this->status,
            // Menghasilkan URL lengkap untuk file PDF
            'file_pdf_url' => $this->file_pdf ? asset('storage/' . $this->file_pdf) : null,
            
            // Mengambil data mahasiswa (relasi)
            'penulis'          => [
                'id'    => $this->mahasiswa->id ?? null,
                'nama'  => $this->mahasiswa->nama_mahasiswa ?? 'Anonim',
                'nim'   => $this->mahasiswa->nim ?? '-',
            ],

            // Format tanggal yang lebih manusiawi
            'tanggal_dibuat'   => $this->created_at->format('d M Y'),
            'timestamp'        => $this->created_at->diffForHumans(),
        ];
    }
}