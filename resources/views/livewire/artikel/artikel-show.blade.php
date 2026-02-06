<div>
    <main id="main" class="main bg-light p-4">

        <div class="pagetitle mb-4">
            <div class="d-flex align-items-center">
                <a href="/artigu" class="btn btn-white shadow-sm rounded-circle me-3 bg-white">
                    <i class="bi bi-arrow-left text-primary"></i>
                </a>
                <div>
                    <nav>
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="/dashboard"
                                    class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item"><a href="/artigu"
                                    class="text-decoration-none text-muted">Artigu</a></li>
                            <li class="breadcrumb-item active text-primary fw-semibold">Detallu</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold text-dark m-0">Detallu Artigu</h2>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">

                        <div style="height: 6px; background: linear-gradient(to right, #0d6efd, #6610f2);"></div>

                        <div class="card-body p-md-5 p-4">

                            <div class="mb-4 text-center">
                                <span class="badge rounded-pill mb-2 px-3 py-2"
                                    style="background-color: rgba(13, 110, 253, 0.1); color: #0d6efd;">
                                    {{ $arti->status ?? 'Public' }}
                                </span>
                                <h1 class="fw-bold text-dark display-6 mb-3">
                                    {{ $arti->title }}
                                </h1>
                                <div class="d-flex justify-content-center align-items-center gap-3 text-muted">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-person-circle me-2 text-primary"></i>
                                        <span>{{ $arti->mahasiswa->nama_mahasiswa }}</span>
                                    </div>
                                    <span class="text-light">|</span>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-calendar3 me-2 text-primary"></i>
                                        <span>{{ $arti->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 opacity-25">

                            <div class="article-body">
                                <h5 class="fw-bold mb-3 text-dark">
                                    <i class="bi bi-justify-left me-2 text-primary"></i>Konteudu Artigu
                                </h5>
                                <div class="text-secondary lh-lg fs-5"
                                    style="white-space: pre-line; text-align: justify;">
                                    {{ $arti->content }}
                                </div>
                            </div>

                            <div
                                class="mt-5 p-4 bg-light rounded-4 border d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white p-3 rounded-3 shadow-sm me-3 text-danger">
                                        <i class="bi bi-file-earmark-pdf-fill fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Dokumentu PDF</h6>
                                        <small class="text-muted">Klik hodi loke dokumentu kompletu</small>
                                    </div>
                                </div>

                                @if ($arti->file_pdf)
                                    <a href="{{ asset('storage/' . $arti->file_pdf) }}" target="_blank"
                                        class="btn btn-danger px-4 rounded-pill shadow-sm">
                                        <i class="bi bi-box-arrow-up-right me-2"></i> Loke PDF
                                    </a>
                                @else
                                    <span class="text-muted small italic">Dokumentu la disponivel</span>
                                @endif
                            </div>

                            <div class="mt-5 d-flex gap-2 justify-content-center">
                                <a href="/artigu" class="btn btn-light px-4 py-2 rounded-pill text-muted">
                                    Fila fali
                                </a>
                                <a href="#" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                                    <i class="bi bi-printer me-1"></i> Imprime
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>


