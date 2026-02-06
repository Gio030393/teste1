<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark m-0">🏘️ Dadus Aldeia / Postu</h2>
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
                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 text-primary">
                                    <i class="bi bi-geo-alt-fill fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold m-0">Input Dadus</h5>
                                    <small class="text-muted">Rejista naran aldeia no observasaun foun.</small>
                                </div>
                            </div>

                            <hr class="opacity-25">

                            <form wire:submit.prevent="create" class="row g-3 mt-2">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Naran Aldeia / Postu</label>
                                    <input type="text" wire:model="name" 
                                           class="form-control border-0 bg-light rounded-3 py-2" 
                                           placeholder="Ketik naran iha ne'e...">
                                    @error('name') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Observasaun</label>
                                    <textarea wire:model="description" 
                                              class="form-control border-0 bg-light rounded-3" 
                                              placeholder="Fo komentariu ka deskrisaun..." 
                                              style="height: 120px;"></textarea>
                                    @error('description') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-check-circle me-1"></i> Submite
                                    </button>
                                    <button type="reset" class="btn btn-light w-50 rounded-3 py-2 text-muted">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    
                    @if (session('message'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 fade show" role="alert">
                            <i class="bi bi-check-lg me-2"></i> {{ session('message') }}
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            
                            <div class="row align-items-center mb-4">
                                <div class="col-md-6">
                                    <h5 class="fw-bold m-0">Tabela Dadus</h5>
                                </div>
                                <div class="col-md-6 mt-2 mt-md-0">
                                    <div class="position-relative">
                                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                                            <i class="bi bi-search text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control ps-5 border-0 bg-light rounded-pill small" 
                                               placeholder="Buka..." wire:model.live.debounce.500ms="search">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr class="text-secondary small text-uppercase">
                                            <th class="border-0 px-3 py-3">No</th>
                                            <th class="border-0 py-3">Naran Postu</th>
                                            <th class="border-0 py-3">Observasaun</th>
                                            <th class="border-0 py-3 text-center">Asaun</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-top-0">
                                        @foreach ($postus as $postu)
                                            <tr>
                                                <td class="px-3 text-muted">{{ $loop->iteration }}</td>
                                                <td class="fw-bold text-dark">{{ $postu->name }}</td>
                                                <td class="text-muted small">{{ Str::limit($postu->description, 50) }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a wire:navigate href="/postu/{{ $postu->id }}/renova"
                                                            class="btn btn-sm btn-outline-primary border-0 rounded-3">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <button wire:click="hamos({{ $postu->id }})"
                                                                wire:confirm="Ita hakarak hamos dadus ne'e?"
                                                                class="btn btn-sm btn-outline-danger border-0 rounded-3">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                {{ $postus->links() }}
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>