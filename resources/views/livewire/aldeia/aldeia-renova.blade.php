<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex align-items-center">
                <a href="/aldeia" class="btn btn-white shadow-sm rounded-circle me-3 bg-white">
                    <i class="bi bi-arrow-left text-primary"></i>
                </a>
                <div>
                    <h2 class="fw-bold text-dark m-0">🔄 Renova Dadus Aldeia</h2>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item"><a href="/aldeia" class="text-decoration-none text-muted">Dadus Aldeia</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Renova</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    
                    <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                        <div style="height: 6px; background: linear-gradient(to right, #ffc107, #f0ad4e);"></div>
                        
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                    <i class="bi bi-pencil-square text-warning fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold m-0 text-dark">Formulariu Atualizasaun</h5>
                                    <p class="text-muted small">Altera naran aldeia, suco, no observasaun ne'ebé iha ona.</p>
                                </div>
                            </div>

                            <hr class="opacity-25 mb-4">

                            <form wire:submit.prevent="update" class="row g-4">
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">NARAN ALDEIA</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-3">
                                            <i class="bi bi-geo-alt"></i>
                                        </span>
                                        <input type="text" wire:model="name" 
                                               class="form-control border-0 bg-light rounded-end-3 py-2" 
                                               placeholder="Ketik naran aldeia...">
                                    </div>
                                    @error('name') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">PERTENSE BA SUCO</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-3">
                                            <i class="bi bi-houses"></i>
                                        </span>
                                        <select wire:model="suco_id" class="form-select border-0 bg-light rounded-end-3 py-2">
                                            <option value="">-- Seleksiona Suco --</option>
                                            @foreach ($sucos as $suco)
                                                <option value="{{ $suco->id }}">{{ $suco->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('suco_id') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">OBSERVASAUN / NOTA</label>
                                    <textarea wire:model="description" 
                                              class="form-control border-0 bg-light rounded-3 p-3" 
                                              placeholder="Hakerek komentariu..." 
                                              style="height: 150px;"></textarea>
                                    @error('description') <span class="text-danger small mt-1 d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 d-flex gap-3 mt-4 justify-content-end">
                                    <a href="/aldeia" class="btn btn-light px-4 py-2 rounded-3 text-muted">
                                        Kansela
                                    </a>
                                    <button type="submit" class="btn btn-warning px-5 py-2 rounded-3 shadow-sm fw-bold">
                                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Atualiza Dadus
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i> Verifika fali dadus sira molok submete atualizasaun.
                        </p>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>
