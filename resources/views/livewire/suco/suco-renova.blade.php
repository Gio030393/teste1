<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex align-items-center">
                <a href="/suco" class="btn btn-white shadow-sm rounded-circle me-3 bg-white text-primary">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold text-dark m-0">🔄 Renova Dadus Suku</h2>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item"><a href="/suco" class="text-decoration-none text-muted">Dadus Suku</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Renova</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div style="height: 6px; background: linear-gradient(to right, #6610f2, #0d6efd); border-top-left-radius: 20px; border-top-right-radius: 20px;"></div>
                        
                        <div class="card-body p-4 p-md-5">
                            
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                    <i class="bi bi-pencil-square text-primary fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold m-0 text-dark">Formulariu Atualizasaun</h5>
                                    <p class="text-muted small mb-0">Altera naran suku, postu, no observasaun tuir nesesidade.</p>
                                </div>
                            </div>

                            <hr class="opacity-25 mb-4">

                            <form class="row g-4" wire:submit.prevent="update">
                                
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">NARAN SUKU</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-3"><i class="bi bi-building"></i></span>
                                        <input type="text" wire:model="name" class="form-control border-0 bg-light rounded-end-3 py-2 px-3" placeholder="Ketik naran suku...">
                                    </div>
                                    @error('name') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">POSTU ADMINISTRATIVU</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-3"><i class="bi bi-geo-alt"></i></span>
                                        <select wire:model="postu_id" class="form-select border-0 bg-light rounded-end-3 py-2 px-3">
                                            <option selected>-- Seleksiona Postu --</option>
                                            @foreach ($postus as $postu)
                                                <option value="{{ $postu->id }}">{{ $postu->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('postu_id') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">OBSERVASAUN</label>
                                    <textarea wire:model="description" class="form-control border-0 bg-light rounded-3 p-3" 
                                              placeholder="Hakerek nota foun iha ne'e..." style="height: 120px;"></textarea>
                                    @error('description') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 d-flex gap-2 mt-4 justify-content-end">
                                    <a href="/suco" class="btn btn-light px-4 py-2 rounded-3 text-muted border-0">
                                        Kansela
                                    </a>
                                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 shadow-sm fw-bold border-0">
                                        <i class="bi bi-cloud-check me-2"></i> Atualiza Dadus
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <small class="text-muted"><i class="bi bi-lock me-1"></i> Dadus seguru iha sistema laran.</small>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>
