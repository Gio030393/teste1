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
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:35px; color:red;">Form
                                    Input Dadus Postu</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: blueviolet">Form Input Dadus suku Mak Hanesan : dadus Postu No
                                    Observasaun hanesan fo kommetario </p>
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Input Dadus</h5>
                                        <!-- Multi Columns Form -->
                                        <form class="row g-3" wire:submit.prevent="create">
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

                    <div class="col-lg-6">
                        @session('message')
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endsession
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:35px; color:orange;">
                                    Tabela dadus Postu</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: rgb(68, 187, 13)">Form Tabela Dadus Mak Hanesan : dadus Postu No
                                    Observasaun hanesan fo kommetario </p>
                                      <div class="col-12">
                                       <input type="text" class="form-control" placeholder="Search..." wire:model.live.debounce.500ms="search"><br>
                                    </div>
                                <table class="table table-striped">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Naran Postu</th>
                                            <th scope="col">Observasaun</th>
                                            <th scope="col">Actions</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($postus as $postu)
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $postu->name }}</td>
                                                <td>{{ $postu->description }}</td>
                                                <td style="display: flex; gap:10px; ">
                                                    <a wire:navigate href="/postu/{{ $postu->id }}/renova"
                                                        class="btn btn-sm btn-warning">Edit</a>
                                                    <button wire:click="hamos({{ $postu->id }})"
                                                        class="btn btn-sm btn-danger">Delete</button>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                                {{ $postus->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
