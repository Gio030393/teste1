<div>
    <div>
        <main id="main" class="main">
         <!-- End Page Title -->

            <section class="section">
                <div class="row">

                    <div class="col-lg-12">
                        @session('message')
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endsession
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title" style="font-family: URW Bookman; font-size:20px; color:orange;text-align:center;">
                                    Relatorio dadus Inan aman</h5>
                                <hr style="border:2px solid rgb(12, 21, 153);">
                                <p style="color: rgb(68, 187, 13);text-align:center;">Relatorio Dadus Inan Aman : <code>
                                    Naran aldeia,Naran Inan,Naran Aman,Data Moris Inan,Data Moris Aman,Fatin Moris Inan,Fatin Moris aman
                                    </code></p>
                                      <button type="button" class="btn btn-primary">
                                    <i class="bi bi-printer"></i> Print
                                </button><br><br>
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

                                            </tr>
                                            
                                        @endforeach

                                    </tbody>
                                </table>
                              
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
