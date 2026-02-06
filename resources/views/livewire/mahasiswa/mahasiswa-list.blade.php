<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark m-0">📘 Dadus Estudante</h2>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Dadus Estudante</li>
                        </ol>
                    </nav>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-clock me-1"></i> {{ date('d M Y') }}
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="border-radius: 20px; top: 20px;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                    <i class="bi bi-person-plus-fill text-primary"></i>
                                </div>
                                <h5 class="fw-bold m-0">Rejista Estudante</h5>
                            </div>
                            
                            <p class="text-muted small mb-4">Prense informasaun estudante nian iha okos.</p>

                            <form wire:submit.prevent="create" class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">N.R.E</label>
                                    <input type="text" wire:model="nim" class="form-control border-0 bg-light rounded-3" placeholder="Ex: 2021001">
                                    @error('nim') <span class="text-danger x-small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">NARAN KOMPLETU</label>
                                    <input type="text" wire:model="nama_mahasiswa" class="form-control border-0 bg-light rounded-3" placeholder="Naran">
                                    @error('nama_mahasiswa') <span class="text-danger x-small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">EMAIL</label>
                                    <input type="email" wire:model="email" class="form-control border-0 bg-light rounded-3" placeholder="email@example.com">
                                    @error('email') <span class="text-danger x-small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">PASSWORD</label>
                                    <input type="password" wire:model="password" class="form-control border-0 bg-light rounded-3" placeholder="******">
                                    @error('password') <span class="text-danger x-small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">PROG. ESTUDU</label>
                                    <input type="text" wire:model="program_studi" class="form-control border-0 bg-light rounded-3" placeholder="Ex: Midwifery">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">HAHU STUDU</label>
                                    <input type="text" wire:model="angkatan" class="form-control border-0 bg-light rounded-3" placeholder="2024">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary d-block">STATUS AKUN</label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" wire:model="status_akun" value="aktif" id="aktif" autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm py-2" for="aktif">Aktivu</label>

                                        <input type="radio" class="btn-check" wire:model="status_akun" value="nonaktif" id="nonaktif" autocomplete="off">
                                        <label class="btn btn-outline-danger btn-sm py-2" for="nonaktif">La Aktivu</label>
                                    </div>
                                    @error('status_akun') <span class="text-danger x-small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-12 d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary rounded-3 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-save me-1"></i> Rai Dadus
                                    </button>
                                    <button type="reset" class="btn btn-light rounded-3 py-2 text-muted small">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    @if (session('message'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('message') }}
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0">Lista Estudante</h5>
                                <div class="position-relative">
                                    <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control ps-5 border-0 bg-light rounded-pill small" 
                                           placeholder="Buka NRE ka Naran..." wire:model.live.debounce.500ms="search">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table">
                                    <thead class="bg-light">
                                        <tr style="font-size: 0.75rem; color: #6c757d;">
                                            <th class="border-0 px-3">NO</th>
                                            <th class="border-0">ESTUDANTE</th>
                                            <th class="border-0">PROG. ESTUDU</th>
                                            <th class="border-0">STATUS</th>
                                            <th class="border-0 text-center">ASAUN</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 0.9rem;">
                                        @foreach ($mahasiswas as $mhsiswa)
                                            <tr>
                                                <td class="px-3 text-muted">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $mhsiswa->nama_mahasiswa }}</div>
                                                    <div class="text-muted" style="font-size: 0.8rem;">{{ $mhsiswa->nim }} | {{ $mhsiswa->email }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark fw-normal border">{{ $mhsiswa->program_studi }}</span>
                                                    <div class="small text-muted mt-1">Hahu: {{ $mhsiswa->angkatan }}</div>
                                                </td>
                                                <td>
                                                    @if($mhsiswa->status_akun == 'aktif')
                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Aktivu</span>
                                                    @else
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">La Aktivu</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a wire:navigate href="/mahasiswa/{{ $mhsiswa->id }}/renova"
                                                            class="btn btn-sm btn-light rounded-3 text-primary shadow-sm">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <button wire:click="hamos({{ $mhsiswa->id }})" 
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
                                {{ $mahasiswas->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>
