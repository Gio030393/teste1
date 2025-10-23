<div>
    <div>
        <main id="main" class="main">
            <div class="pagetitle">
                <h1>Dadus Aldeia</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Pages</li>
                        <li class="breadcrumb-item active">Blank</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->

            <section class="section">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:35px; color:red;">Form
                                    Renova Dadus Postu</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: blueviolet">Form Input Dadus renova Mak Hanesan : dadus Postu No
                                    Observasaun hanesan fo kommetario </p>
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Input Dadus</h5>
                                        <!-- Multi Columns Form -->
                                        <form class="row g-3" wire:submit.prevent="update">
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">Naran Aldeia</label>
                                                <input type="text" wire:model="name" class="form-control"
                                                    id="inputName5">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">Observasaun</label>
                                                <textarea wire:model="description" class="form-control" placeholder="fo komentario" style="height: 100px;"></textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="text-left">
                                                <button type="submit" class="btn btn-warning rounded-pill"><i
                                                        class="bi bi-save">|Submite</button></i>
                                                <button type="reset" class="btn btn-danger rounded-pill"><i
                                                        class="bi bi-trash">Reset</button></i>
                                            </div>
                                        </form><!-- End Multi Columns Form -->

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
