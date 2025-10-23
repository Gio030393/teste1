<div>
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Dadus Doutor</h1>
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
                                Input Dadus Doutor</h5>
                            <hr style="border:2px solid rgb(12, 21, 153);">
                            <p style="color: blueviolet">Form Input Dadus Doutor Mak Hanesan : dadus Suku No
                                Observasaun hanesan fo kommetario </p>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Input Dadus</h5>


                                    <form class="row g-3" wire:submit.prevent="create">

                                        <div class="col-md-12">
                                            <label for="inputName5" class="form-label">Naran Doutor</label>
                                            <input type="text" wire:model="name" class="form-control"
                                                id="inputName5">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <label for="inputName5" class="form-label">Naran Espesialidade</label>
                                            <input type="text" wire:model="specialty" class="form-control"
                                                id="inputName5">
                                            @error('specialty')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <label for="inputName5" class="form-label">No Telefone</label>
                                            <input type="text" wire:model="phone" class="form-control"
                                                id="inputName5">
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <label for="inputEmail5" class="form-label">Email</label>
                                            <input type="email" wire:model="email" class="form-control"
                                                id="inputEmail5">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="text-left">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                            <button type="reset" class="btn btn-secondary">Reset</button>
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
                                Tabela dadus Doutor</h5>
                            <hr style="border:2px solid rgb(12, 21, 153);">
                            <p style="color: rgb(68, 187, 13)">Form Tabela Dadus Mak Hanesan : dadus Suku No
                                Observasaun hanesan fo kommetario </p>

                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Search..."
                                    wire:model.live.debounce.500ms="search"><br>
                            </div>
                            <table class="table table-striped">
                                <thead class="table-primary">
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Naran Doutor</th>
                                        <th scope="col">Naran Espesialidade</th>
                                        <th scope="col">No Telefone</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($doutors as $doutor)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td>{{ $doutor->name }}</td>
                                            <td>{{ $doutor->specialty }}</td>
                                            <td>{{ $doutor->phone }}</td>
                                            <td>{{ $doutor->email }}</td>
                                            <td style="display: flex; gap:10px; ">
                                                <a wire:navigate href="/doutor/{{ $doutor->id }}/renova"
                                                    class="btn btn-sm btn-warning">Edit</a>
                                                <button wire:click="hamos({{ $doutor->id }})"
                                                    wire:confirm="Tem certeza que deseja excluir este hotel?"
                                                    class="btn btn-danger btn-sm">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            {{ $doutors->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>
