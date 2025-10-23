<div>
    <div>
        <main id="main" class="main">
         <!-- End Page Title -->

            <section class="section">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:20px; color:red;">Form
                                    Input Dadus Inan Aman</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: blueviolet">Form Input Dadus Inan Aman Mak Hanesan : <code>
                                    Naran aldeia,Naran Inan,Naran Aman,Data Moris Inan,Data Moris Aman,Fatin Moris Inan,Fatin Moris aman
                                </code> </p>
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Input Dadus</h5>
                                        <!-- Multi Columns Form -->
                                        <form class="row g-3" wire:submit.prevent="create" enctype="multipart/form-data">
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">Naran Aldeia</label>
                                                 <select wire:model="aldeia_id" class="form-control form-select" id="">
                                            <option value="">-- Select Aldeia --</option>
                                            @foreach ($aldeias as $aldeia)
                                                <option value="{{ $aldeia->id }}">{{ $aldeia->name }}</option>
                                            @endforeach
                                        </select>
                                                @error('aldeia_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                 <label for="inputName5" class="form-label">Naran Inan</label>
                                                <input type="text" wire:model="mother_name" class="form-control"
                                                    id="inputName5">
                                                @error('mother_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Data Moris Inan</label>
                                                    <input type="date" wire:model="mother_bird_date"
                                                        class="form-control" id="inputName5">
                                                    @error('mother_bird_date')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Fatin Moris Inan</label>
                                                    <input type="text" wire:model="mother_place_of_birth"
                                                        class="form-control" id="inputName5">
                                                    @error('mother_place_of_birth')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Foto Inan</label>
                                                    <input type="file" wire:model="photo1" class="form-control"
                                                        id="inputName5">
                                                        @if ($photo1)
                                            <img src="{{ $photo1->temporaryUrl() }}" alt="Photo Preview" width="70">
                                        @endif
                                                    @error('photo1')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <!---------------------------------------------------------------------------------------->
                                            <div class="col-md-6">
                                                 <label for="inputName5" class="form-label">Naran Aman</label>
                                                <input type="text" wire:model="father_name" class="form-control"
                                                    id="inputName5">
                                                @error('father_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Data Moris Aman</label>
                                                    <input type="date" wire:model="father_bird_date"
                                                        class="form-control" id="inputName5">
                                                    @error('father_bird_date')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Fatin Moris aman</label>
                                                    <input type="text" wire:model="father_place_of_birth"
                                                        class="form-control" id="inputName5">
                                                    @error('father_place_of_birth')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inputName5" class="form-label">Foto aman</label>
                                                    <input type="file" wire:model="photo2" class="form-control"
                                                        id="inputName5">
                                                        @if ($photo2)
                                            <img src="{{ $photo2->temporaryUrl() }}" alt="Photo Preview" width="70">
                                        @endif
                                                    @error('photo2')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">Observasaun</label>
                                                <textarea wire:model="notes" class="form-control" placeholder="fo komentario" style="height: 100px;"></textarea>
                                                @error('notes')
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

                    <div class="col-lg-8">
                        @session('message')
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endsession
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:20px; color:orange;">
                                    Tabela dadus Inan aman</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: rgb(68, 187, 13)">Form Tabela Dadus Mak Hanesan : <code>
                                    Naran aldeia,Naran Inan,Naran Aman,Data Moris Inan,Data Moris Aman,Fatin Moris Inan,Fatin Moris aman
                                    </code></p>
                                <div class="col-12">
                                    <input type="text" class="form-control" placeholder="Search..."
                                        wire:model.live.debounce.500ms="search"><br>
                                </div>
                                <table class="table table-striped">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Naran Aldeia</th>
                                              <th scope="col">Naran Inan</th>
                                            <th scope="col">Data Moris Inann</th>
                                            <th scope="col">Fatin Moris Inan</th>
                                            <th scope="col">Foto Inan</th>
                                            
                                            <th scope="col">Naran Aman</th>
                                            <th scope="col">Data Moris Aman</th>
                                            <th scope="col">Fatin Moris Aman</th>
                                            <th scope="col">Foto Aman</th>
                                            <th scope="col">Obs</th>
                                            <th scope="col">Action</th>
                                            

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($parents as $parent)

                                             <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $parent->aldeia->name }}</td>
                                                <td>{{ $parent->mother_name }}</td>
                                                <td>{{ $parent->mother_bird_date }}</td>
                                                 <td>{{ $parent->mother_place_of_birth }}</td>
                                                 <td><img src="{{ asset('storage/' . $parent->photo1) }}" style="height: 60px;"></td>
                                                 <td>{{ $parent->father_name }}</td>
                                                 <td>{{ $parent->father_bird_date }}</td>
                                                 <td>{{ $parent->father_place_of_birth }}</td>
                                                 <td><img src="{{ asset('storage/' . $parent->photo2) }}" style="height: 60px;"></td>
                                                <td>{{ $parent->notes }}</td>

                                                <td style="display: flex; gap:10px; ">
                                                    <a wire:navigate href="/postu/{{ $parent->id }}/renova"
                                                        class="btn btn-sm btn-warning">Edit</a>
                                                    <button wire:click="delete({{ $parent->id }})"
                                                        class="btn btn-sm btn-danger">Delete</button>
                                                </td>
                                            </tr>
                                            
                                        @endforeach

                                    </tbody>
                                </table>
                                {{ $parents->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
