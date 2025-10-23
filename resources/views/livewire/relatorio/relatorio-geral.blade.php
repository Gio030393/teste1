<div>
    <div>
        <main id="main" class="main">
            <div class="pagetitle">
                <h1>Relatorio Maternidade:Relatorio Geral,Kada Tinan,Kada Periodu,Kadada Loron</h1>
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
                                <h5 class="card-title">Relatorio Tabela Dadus Maternidade</h5>
                                <code style="font-size:20px;">Relatorio dadus geral maternidade kompostu ho dadus mak hanesan :Dadus
                                    Periodu,Dadus kada loron ,dadus periodu,dadus tinan no fulan.</code>
                                <!-- filtra data-->
                                <form class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label for="inputEmail4" class="form-label">Data Inisiu</label>
                                        <input type="date" class="form-control" id="inputEmail4"
                                            wire:model="tangal1">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="inputPassword4" class="form-label">Data Remata</label>
                                        <input type="date" class="form-control" id="inputPassword4"
                                            wire:model="tangal2">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="button" class="btn btn-primary mb-3" wire:click="buka">Filtra
                                            Data</button>
                                    </div>
                                </form>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-printer"></i> Print
                                </button>

                                <!-- fim filtra data-->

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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($registus as $registu)
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>{{ $registu->parents->mother_name }} | {{ $registu->parents->father_name }}
                                                    </td>
                                                    <td>{{ $registu->doutor?->name }}</td>
                                                    <td>{{ $registu->register_number }}</td>
                                                    <td>{{ $registu->register_date }}</td>
                                                    <td>{{ $registu->child_name }}</td>
                                                    <td>{{ $registu->child_birth_date }}</td>
                                                    <td>{{ $registu->child_gender }}</td>
                                                    <td>{{ $registu->child_weight }}</td>
                                                    <td>{{ $registu->child_place_of_birth }}</td>
                                                    <td>{{ $registu->notes }}</td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $relatorios->links() }}


                                </div>
                            </div>

                        </div>
                    </div>
            </section>

        </main>
    </div>
</div>
