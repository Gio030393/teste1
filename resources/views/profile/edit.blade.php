<x-app-layout>
    <!-- Page Header -->
    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark">
            <p>Profile Management</p>
        </h2>
    </x-slot>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Profile Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

       <section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="py-3">
                <div class="container">
                    <div class="row g-4">
                        <!-- Update Profile Information -->
                        <div class="col-12 col-md-6">
                            <div class="card-control shadow-sm border-0 rounded-3">
                                <div class="card-body">
                                    @include('profile.partials.update-profile-information-form')
                                </div>
                            </div>
                        </div>

                        <!-- Update Password -->
                        <div class="col-12 col-md-6">
                            <div class="card-control shadow-sm border-0 rounded-3">
                                <div class="card-body">
                                    @include('profile.partials.update-password-form')
                                </div>
                            </div>
                        </div>

                        <!-- Delete User -->
                        <div class="col-12">
                            <div class="card-control shadow-sm border-0 rounded-3">
                                <div class="card-body pb-0">
                                    @include('profile.partials.delete-user-form')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    </main>
</x-app-layout>
