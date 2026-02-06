<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark m-0">🏙️ Dadus Suku</h2>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Dadus Suku</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row g-4">
                
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm sticky-top" style="border-radius: 20px; top: 20px;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-indigo bg-opacity-10 p-2 rounded-3 me-3" style="background-color: rgba(102, 16, 242, 0.1);">
                                    <i class="bi bi-building-add text-indigo fs-4" style="color: #6610f2;"></i>
                                </div>
                                <h5 class="fw-bold m-0">Input Dadus Suku</h5>
                            </div>
                            
                            <p class="text-muted small mb-4">Prense naran suku no hili postu ne'ebé pertense.</p>

                            <form wire:submit.prevent="create" class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">NARAN SUKU</label>
                                    <input type="text" wire:model="name" class="form-control border-0 bg-light rounded-3 py-2" placeholder="Ex: Suku Holarua">
                                    @error('name') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">POSTU ADMINISTRATIVU</label>
                                    <select wire:model="postu_id" class="form-select border-0 bg-light rounded-3 py-2">
                                        <option selected>-- Seleksiona Postu --</option>
                                        @foreach ($postus as $postu)
                                            <option value="{{ $postu->id }}">{{ $postu->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('postu_id') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">OBSERVASAUN</label>
                                    <textarea wire:model="description" class="form-control border-0 bg-light rounded-3" 
                                              placeholder="Nota adisional..." style="height: 100px;"></textarea>
                                    @error('description') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12 d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-save-fill me-1"></i> Rai Dadus
                                    </button>
                                    <button type="reset" class="btn btn-light w-50 rounded-3 py-2 text-muted small">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    @if (session('message'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('message') }}
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0">Tabela Dadus Suku</h5>
                                <div class="position-relative w-50">
                                    <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control ps-5 border-0 bg-light rounded-pill small" 
                                           placeholder="Buka suku..." wire:model.live.debounce.500ms="search">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase;">
                                            <th class="border-0 px-3 py-3">No</th>
                                            <th class="border-0 py-3">Suku</th>
                                            <th class="border-0 py-3">Postu</th>
                                            <th class="border-0 py-3 text-center">Asaun</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 0.9rem;">
                                        @foreach ($sucos as $suco)
                                            <tr>
                                                <td class="px-3 text-muted">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $suco->name }}</div>
                                                    <div class="text-muted x-small italic text-truncate" style="max-width: 150px;">{{ $suco->description }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 rounded-pill fw-normal">
                                                        <i class="bi bi-geo-alt me-1"></i>{{ $suco->postu->name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a wire:navigate href="/suco/{{ $suco->id }}/renova"
                                                            class="btn btn-sm btn-white border shadow-sm rounded-3 text-warning">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <button wire:click="hamos({{ $suco->id }})" 
                                                                wire:confirm="Ita hakarak hamos dadus ne'e?" 
                                                                class="btn btn-sm btn-white border shadow-sm rounded-3 text-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $sucos->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>
