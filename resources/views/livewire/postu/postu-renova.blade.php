<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4 text-center">
            <h2 class="fw-bold text-dark m-0">🔄 Renova Dadus Postu</h2>
            <nav class="d-flex justify-content-center">
                <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                    <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="/postu" class="text-decoration-none text-muted">Dadus Postu</a></li>
                    <li class="breadcrumb-item active text-primary fw-semibold">Renova</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        
                        <div style="height: 5px; background: #ffc107; border-radius: 20px 20px 0 0;"></div>

                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                    <i class="bi bi-pencil-square text-warning fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold m-0">Formulariu Atualizasaun</h5>
                                    <p class="text-muted small mb-0">Altera informasaun naran postu no observasaun tuir nesesidade.</p>
                                </div>
                            </div>

                            <hr class="opacity-25 mb-4">

                            <form wire:submit.prevent="update" class="row g-4">
                                
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">NARAN ALDEIA / POSTU</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-3"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" wire:model="name" 
                                               class="form-control border-0 bg-light rounded-end-3 py-2 px-3" 
                                               placeholder="Ex: Same Vila">
                                    </div>
                                    @error('name') <span class="text-danger small mt-1 d-block"><i class="bi bi-info-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">OBSERVASAUN</label>
                                    <textarea wire:model="description" 
                                              class="form-control border-0 bg-light rounded-3 p-3" 
                                              placeholder="Hakerek deskrisaun foun..." 
                                              style="height: 150px;"></textarea>
                                    @error('description') <span class="text-danger small mt-1 d-block"><i class="bi bi-info-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 d-flex gap-3 mt-4 justify-content-end">
                                    <a href="/postu" class="btn btn-light px-4 rounded-3 text-muted">
                                        Kansela
                                    </a>
                                    <button type="submit" class="btn btn-primary px-5 rounded-3 shadow-sm fw-bold">
                                        <i class="bi bi-cloud-check me-2"></i> Atualiza Dadus
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-muted small">
                            <i class="bi bi-shield-lock me-1"></i> Dadus ne'ebé atualiza sei rai kedas iha sistema.
                        </p>
                    </div>

                </div>
            </div>
        </section>
    </main>
</div>

