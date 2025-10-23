<div>
    <div>
        <main id="main" class="main">
            <div class="pagetitle">
                <h1>Dadus Registu Maternidade</h1>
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
                    <div class="col-lg-4">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Form Input dadus Maternidade</h5>
                                <p>This is an examle page with no contrnt. You can use it as a starter for your custom
                                    pages.</p>
                                <form class="row g-3" wire:submit.prevent="create">

                                    <div class="col-md-12">
                                        <label for="parent_id" class="form-label">Naran Inan</label>
                                          <select wire:model="parent_id" id="parent_id" class="form-select"
                                                    aria-label="Default select example">
                                                    <option value="" selected>Seleksiona Inan</option>
                                                    @foreach ($parents as $parent)
                                                        <option value="{{ $parent->id }}">{{ $parent->mother_name }} & {{ $parent->father_name }}</option>
                                                    @endforeach
                                                </select>

                                        @error('parent_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label for="doutor_id" class="form-label">Naran Doutor</label>
                                          <select wire:model="doutor_id" id="doutor_id" class="form-select"
                                                    aria-label="Default select example">
                                                    <option value="" selected>Seleksiona Doutor</option>
                                                    @foreach ($doutors as $doutor)
                                                        <option value="{{ $doutor->id }}">{{ $doutor->name }}</option>
                                                    @endforeach
                                                </select>

                                        @error('doutor_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                      
                                      <div class="col-md-6">
                                        <label for="register_number" class="form-label">No Registu</label>
                                        <input type="text" wire:model="register_number" class="form-control" id="register_number">
                                        @error('register_number')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="register_date" class="form-label">Data Registu</label>
                                        <input type="date" wire:model="register_date" class="form-control" id="register_date">
                                        @error('register_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                        <div class="col-md-6">
                                            <label for="child_name" class="form-label">Naran Bebe</label>
                                            <input type="text" wire:model="child_name" class="form-control" id="child_name">
                                            @error('child_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="child_birth_date" class="form-label">Data Moris</label>
                                            <input type="date" wire:model="child_birth_date" class="form-control" id="child_birth_date">
                                            @error('child_birth_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="child_gender" class="form-label">Sexu Bebe</label>
                                            <select wire:model="child_gender" id="child_gender" class="form-select" aria-label="Default select example">
                                                <option value="" selected>Seleksiona Sexu</option>
                                                <option value="Male">Mane</option>
                                                <option value="Female">Feto</option>
                                            </select>
                                            @error('child_gender')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="child_weight" class="form-label">Peso Bebe</label>
                                            <input type="number" wire:model="child_weight" class="form-control" id="child_weight">
                                            @error('child_weight')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                          <div class="col-md-12">
                                            <label for="child_place_of_birth" class="form-label">Fatin Moris</label>
                                            <input type="text" wire:model="child_place_of_birth" class="form-control" id="child_place_of_birth">
                                            @error('child_place_of_birth')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    <div class="col-md-12">
                                        <label for="inputDescription" class="form-label">Observasaun</label>
                                        <textarea wire:model="notes" class="form-control" id="inputDescription" placeholder="fo komentario"
                                            style="height: 100px;"></textarea>
                                        @error('notes')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="text-left mt-3">
                                        <button type="submit" class="btn btn-warning rounded-pill">
                                            <i class="bi bi-save"></i> Submit
                                        </button>
                                        <button type="reset" class="btn btn-danger rounded-pill">
                                            <i class="bi bi-trash"></i> Reset
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-8">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Tabela Dadus Prosesu Maternidade</h5>
                                <p>This is an examle page with no contrnt. You can use it as a starter for your custom
                                    pages.</p>

                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Naran Inan Aman</th>
                                                <th scope="col">Naran Doutor</th> 
                                                <th scope="col">No Registu</th>
                                                <th scope="col">Data Registu</th>
                                                <th scope="col">Naran Bebe</th>
                                                <th scope="col">Data Moris</th>
                                                <th scope="col">Seksu</th>
                                                <th scope="col">Pesso Bebe</th>
                                                <th scope="col">Fatin Moris</th>
                                                <th scope="col">Observasaun</th>
                                                <th scope="col">Aksaun</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($registus as $registu)
                                                <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $registu->parents->mother_name }}<br>{{ $registu->parents->father_name }}</td>
                                                <td>{{ $registu->doutor?->name}}</td>
                                                <td>{{ $registu->register_number}}</td>
                                                 <td>{{ $registu->register_date}}</td>
                                                  <td>{{ $registu->child_name}}</td>
                                                   <td>{{ $registu->child_birth_date}}</td>
                                                   <td>{{ $registu->child_gender}}</td>
                                                   <td>{{ $registu->child_weight}}</td>
                                                   <td>{{ $registu->child_place_of_birth}}</td>
                                                   <td>{{ $registu->notes}}</td>
                                                 {{-- <td>{{ $aldeia->suco->name }}</td>
                                                <td>{{ $aldeia->description }}</td> --}}
                                                   
                                                    <td>
                                                        <button class="btn btn-info btn-sm"><i class="bi bi-eye"></i></button>
                                                        <button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></button>
                                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>  
                                    {{ $registus->links() }}  
                                 

                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
