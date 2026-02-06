<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <nav>
                        <ol class="breadcrumb mb-1 text-muted">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item active">Dadus Artikel</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold text-dark m-0">📘 Dadus Artikel</h2>
                    <p class="text-muted small">Jere no organiza konteudu artigu sira iha ne'e.</p>
                </div>
                <a href="/artigu/create" class="btn btn-primary px-4 py-2 shadow-sm d-flex align-items-center"
                    style="border-radius: 12px;">
                    <i class="bi bi-plus-lg me-2"></i> Adisiona Artigu
                </a>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    @if (session('message'))
                        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-4"
                            role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0">Lista Artigu</h5>
                                <div class="position-relative w-25">
                                    <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control ps-5 border-0 bg-light rounded-3"
                                        placeholder="Buka titulu..." wire:model.debounce.500ms="search">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0 text-muted small fw-bold px-3 py-3">NO</th>
                                            <th class="border-0 text-muted small fw-bold py-3">TITULU ARTIGU</th>
                                            <th class="border-0 text-muted small fw-bold py-3">FILE PDF</th>
                                            <th class="border-0 text-muted small fw-bold py-3">AUTOR</th>
                                            <th class="border-0 text-muted small fw-bold py-3">STATUS</th>
                                            <th class="border-0 text-muted small fw-bold py-3 text-end">ASAUN</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-top-0">
                                        @forelse ($artike as $arti)
                                            <tr>
                                                <td class="px-3">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ Str::limit($arti->title, 40) }}
                                                    </div>
                                                    <div class="text-muted x-small" style="font-size: 0.8rem;">
                                                        {{ Str::limit($arti->content, 60) }}</div>
                                                </td>
                                                <td>
                                                    @if ($arti->file_pdf)
                                                        <a href="{{ asset('storage/' . $arti->file_pdf) }}"
                                                            target="_blank" class="btn btn-light btn-sm rounded-3">
                                                            <i class="bi bi-file-earmark-pdf text-danger"></i> PDF
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted fw-normal">No File</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-soft-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                            style="width: 30px; height: 30px; background: #e7f1ff; color: #0d6efd; font-size: 0.7rem;">
                                                            {{ strtoupper(substr($arti->mahasiswa->nama_mahasiswa, 0, 1)) }}
                                                        </div>
                                                        <span
                                                            class="small">{{ $arti->mahasiswa->nama_mahasiswa }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge rounded-pill {{ $arti->status == 'Active' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $arti->status == 'Active' ? 'text-success' : 'text-info' }} px-3">
                                                        {{ $arti->status ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <div class="dropdown">
                                                        <button class="btn btn-light btn-sm rounded-3" type="button"
                                                            data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                                            <li><a class="dropdown-item"
                                                                    href="/artigu/{{ $arti->id }}/show"><i
                                                                        class="bi bi-eye me-2 text-info"></i>
                                                                    Detallu</a></li>
                                                            <li><a class="dropdown-item" href="#"><i
                                                                        class="bi bi-pencil me-2 text-primary"></i>
                                                                    Edit</a></li>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li><button wire:click="delete({{ $arti->id }})"
                                                                    class="dropdown-item text-danger"><i
                                                                        class="bi bi-trash me-2"></i> Hapus</button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5 text-muted">
                                                    <i class="bi bi-folder2-open d-block mb-2"
                                                        style="font-size: 2rem;"></i>
                                                    No Artikels Found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <p class="text-muted small mb-0">Hatudu {{ $artike->firstItem() }} to'o
                                    {{ $artike->lastItem() }} husi {{ $artike->total() }} dadus</p>
                                <div>
                                    {{ $artike->links() }}
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
</div>
