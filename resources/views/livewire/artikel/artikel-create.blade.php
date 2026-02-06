<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex align-items-center">
                <a href="/artigu" class="btn btn-white shadow-sm rounded-circle me-3 bg-white">
                    <i class="bi bi-arrow-left text-primary"></i>
                </a>
                <div>
                    <h2 class="fw-bold text-dark m-0">Halo Dadus Artigu</h2>
                    <p class="text-muted small mb-0">Prense formulariu iha okos hodi rejista artigu foun.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    
                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4 p-md-5">
                            
                            <div class="d-flex align-items-center mb-4 text-primary">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                    <i class="bi bi-file-earmark-plus fs-3"></i>
                                </div>
                                <h5 class="fw-bold m-0 text-dark">Informasaun Artigu</h5>
                            </div>

                            <form wire:submit.prevent="create" enctype="multipart/form-data">
                                <div class="row g-4">
                                    
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold text-secondary small">TITULU ARTIGU</label>
                                        <input type="text" wire:model="title" 
                                               class="form-control form-control-lg border-0 bg-light rounded-3" 
                                               placeholder="Ez: Importansia Saude Materna..." style="font-size: 1rem;">
                                        @error('title') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-bold text-secondary small">KONTEUDU ARTIGU</label>
                                        <textarea wire:model="content" 
                                                  class="form-control border-0 bg-light rounded-3" 
                                                  placeholder="Hakerek testu kompletu iha ne'e..." 
                                                  style="height: 200px; font-size: 1rem;"></textarea>
                                        @error('content') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small">FILE PDF (OPIONAL)</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-0 bg-light text-muted"><i class="bi bi-filetype-pdf"></i></span>
                                            <input type="file" class="form-control border-0 bg-light rounded-end-3" 
                                                   wire:model="file_pdf" accept="application/pdf">
                                        </div>
                                        <div wire:loading wire:target="file_pdf" class="text-primary small mt-1">
                                            <div class="spinner-border spinner-border-sm me-1" role="status"></div> Uploading...
                                        </div>
                                        @error('file_pdf') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary small">AUTOR / MAHASISWA</label>
                                        <select wire:model="nama_mahasiswa" class="form-select border-0 bg-light rounded-3 shadow-none">
                                            <option value="">-- Hili Autor --</option>
                                            @foreach ($mahasiswas as $mhsiswa)
                                                <option value="{{ $mhsiswa->id }}">{{ $mhsiswa->nama_mahasiswa }}</option>
                                            @endforeach
                                        </select>
                                        @error('nama_mahasiswa') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-bold text-secondary small d-block mb-3">STATUS ARTIGU</label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check custom-radio">
                                                <input class="form-check-input" type="radio" wire:model="status" value="draft" id="draft">
                                                <label class="form-check-label px-2" for="draft">📝 Draft</label>
                                            </div>
                                            <div class="form-check custom-radio">
                                                <input class="form-check-input" type="radio" wire:model="status" value="published" id="published">
                                                <label class="form-check-label px-2" for="published">🚀 Published</label>
                                            </div>
                                            <div class="form-check custom-radio">
                                                <input class="form-check-input" type="radio" wire:model="status" value="archived" id="archived">
                                                <label class="form-check-label px-2" for="archived">📦 Archived</label>
                                            </div>
                                        </div>
                                        @error('status') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <hr class="my-4 opacity-25">

                                    <div class="col-md-12 d-flex gap-3 justify-content-end">
                                        <button type="reset" class="btn btn-light px-4 py-2 rounded-3 text-muted">
                                            Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 shadow-sm d-flex align-items-center">
                                            <i class="bi bi-cloud-arrow-up me-2"></i> Rai Dadus
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
</div>
