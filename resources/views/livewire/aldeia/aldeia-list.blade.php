<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark m-0">📍 Dadus Aldeia</h2>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Dadus Aldeia</li>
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
                                <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                    <i class="bi bi-plus-circle-fill text-primary fs-4"></i>
                                </div>
                                <h5 class="fw-bold m-0">Rejista Aldeia</h5>
                            </div>
                            
                            <p class="text-muted small mb-4">Input informasaun aldeia foun no relasaun ho suco.</p>

                            <form wire:submit.prevent="create" class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">NARAN ALDEIA</label>
                                    <input type="text" wire:model="name" class="form-control border-0 bg-light rounded-3 py-2" placeholder="Ex: Aldeia 01">
                                    @error('name') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">SUCO</label>
                                    <select wire:model="suco_id" class="form-select border-0 bg-light rounded-3 py-2">
                                        <option selected>-- Hili Naran Suco --</option>
                                        @foreach ($sucos as $suco)
                                            <option value="{{ $suco->id }}">{{ $suco->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('suco_id') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">OBSERVASAUN</label>
                                    <textarea wire:model="description" class="form-control border-0 bg-light rounded-3" 
                                              placeholder="Fo komentariu..." style="height: 100px;"></textarea>
                                    @error('description') <span class="text-danger x-small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12 d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-save me-1"></i> Submite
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
                            <i class="bi bi-check-circle me-2"></i> {{ session('message') }}
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0">Lista Dadus Aldeia</h5>
                                <div class="position-relative">
                                    <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control ps-5 border-0 bg-light rounded-pill small" 
                                           placeholder="Buka aldeia..." wire:model.live.debounce.500ms="search">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table">
                                    <thead class="bg-light">
                                        <tr style="font-size: 0.75rem; color: #6c757d;">
                                            <th class="border-0 px-3">NO</th>
                                            <th class="border-0">ALDEIA</th>
                                            <th class="border-0">SUCO</th>
                                            <th class="border-0">ASAUN</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 0.9rem;">
                                        @foreach ($aldeias as $aldeia)
                                            <tr>
                                                <td class="px-3 text-muted">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $aldeia->name }}</div>
                                                    <div class="text-muted x-small">{{ Str::limit($aldeia->description, 30) }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info bg-opacity-10 text-info px-3 rounded-pill fw-normal">
                                                        <i class="bi bi-geo me-1"></i>{{ $aldeia->suco->name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a wire:navigate href="/aldeia/{{ $aldeia->id }}/renova"
                                                            class="btn btn-sm btn-light rounded-3 text-warning shadow-sm">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <button wire:click="hamos({{ $aldeia->id }})" 
                                                                wire:confirm="Ita hakarak hamos dadus ne'e?" 
                                                                class="btn btn-sm btn-light rounded-3 text-danger shadow-sm">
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
                                {{ $aldeias->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>
