<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>{{ $title ?? 'Maternidade-App' }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="images/favicon.png" rel="icon">
    <link href="images/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Vendor CSS Files -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/css/quill.snow.css" rel="stylesheet">
    <link href="/assets/css/quill.bubble.css" rel="stylesheet">
    <link href="/assets/css/remixicon.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="/assets/css/style_1.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 7 2025 with Bootstrap v5.3.5
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

    <style>
        .footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background-color: rgb(219, 243, 243);
            color: white;
            text-align: center;
        }

        .article-body {
            font-family: 'Inter', sans-serif;
            color: #444;
        }

        .btn-white:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            transition: all 0.2s;
        }

        /* Styling input agar lebih soft */
        .form-control:focus,
        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
            border: 1px solid #0d6efd !important;
        }

        /* Mempercantik radio button */
        .custom-radio .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .form-label {
            letter-spacing: 0.5px;
        }

        .x-small {
            font-size: 0.75rem;
        }

        .custom-table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.02);
        }

        .btn-check:checked+.btn-outline-primary {
            background-color: #0d6efd;
            color: white;
        }
      

    </style>
    @livewireStyles
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="#" class="logo d-flex align-items-center">
                <img src="/assets/images/logo_1.png" alt="">
                <span class="d-none d-lg-block">MATERNIDADE</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->
        <!-- End Search Bar -->

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item d-block d-lg-none">
                    <a class="nav-link nav-icon search-bar-toggle " href="#">
                        <i class="bi bi-search"></i>
                    </a>
                </li><!-- End Search Icon-->

                <li class="nav-item dropdown">

                    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <span class="badge bg-primary badge-number">4</span>
                    </a><!-- End Notification Icon -->


                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                        data-bs-toggle="dropdown">
                        <img src="/assets/images/profile-img.jpg" alt="Profile" class="rounded-circle">
                        <span class="d-none d-md-block dropdown-toggle ps-2">Denisia </span>
                    </a><!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6>Denisia</h6>
                            <span>Web Designer</span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="bi bi-box-arrow-right"></i>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <span> LogOut</span>
                                    </button>
                                </form>
                            </a>


                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">

        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/dashboard">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/aldeia">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Dadus Aldeia</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/suco">
                    <i class="bi bi-person-gear"></i>
                    <span>Dadus Suku</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/postu">
                    <i class="bi bi-person-gear"></i>
                    <span>Dadus Postu</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/mahasiswa">
                    <i class="bi bi-person-gear"></i>
                    <span>Mahasiswa</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/artigu">
                    <i class="bi bi-person-gear"></i>
                    <span>Artigu</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/doutor">
                    <i class="bi bi-person-gear"></i>
                    <span>Dadus Doutor</span>
                </a>
            </li>
            <li class="nav-item">
                <a wire:navigate class="nav-link " href="/parents">
                    <i class="bi bi-person-bounding-box"></i>
                    <span>Inan Aman</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-journal-text"></i><span>Prosesu-Registu</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/registu">
                            <i class="bi bi-circle"></i><span>Registu Maternidade</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-journal-text"></i><span>Relatorio</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/relatoriogeral">
                            <i class="bi bi-circle"></i><span>Relatorio Geral</span>
                        </a>
                    </li>
                    <li>
                        <a href="/inanaman">
                            <i class="bi bi-circle"></i><span>Relatorio Inan Aman</span>
                        </a>
                    </li>
                </ul>
        </ul>

    </aside><!-- End Sidebar-->
    {{ $slot }}
    <!--fatin main-->
    @livewireScripts
    <!-- ======= Footer ======= -->
    <footer class="footer">
        <div class="copyright">
            <strong><span>Rekapitulasaun</span></strong>. All Rights Reserved
        </div>

    </footer><!-- End Footer -->



    <!-- Vendor JS Files -->
    <script src="/assets/js/apexcharts.min.js"></script>
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/chart.umd.js"></script>
    <script src="/assets/js/echarts.min.js"></script>
    <script src="/assets/js/quill.js"></script>
    <script src="/assets/js/simple-datatables.js"></script>
    <script src="/assets/js/tinymce.min.js"></script>
    <script src="/assets/js/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/assets/js/main.js"></script>

</body>

</html>
