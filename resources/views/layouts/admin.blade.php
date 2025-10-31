<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- <meta name="description" content="Laravel SB Admin 2"> --}}

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Favicon -->
    {{-- <link href="{{ asset('img/favicon.png') }}" rel="icon" type="image/png"> --}}
    <link rel="icon" href="{{ Storage::disk('private')->url('files/unipalogoterbarux.png') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* Hanya mengatur z-index dan posisi sidebar */
        ul#accordionSidebar.navbar-nav.bg-gradient-primary.sidebar.sidebar-dark.accordion {
            height: auto !important;
            position: relative !important;
        }

        #accordionSidebar {
            z-index: 3 !important;
        }


        /* Style untuk tombol toggle di sidebar */
        .sidebar .text-center {
            display: block !important;
            /* Override d-none class */
            margin-bottom: 1rem;
        }

        /* Fix toggle button position */
        #sidebarToggleTop {
            position: fixed !important;
            top: 1rem !important;
            left: 1rem !important;
            z-index: 4 !important;
        }

        #sidebarToggle:hover {
            background-color: rgba(255, 255, 255, 0.3);
            color: rgba(255, 255, 255, 0.8);
        }
    </style>
    @php
        // Cek kelengkapan biodata untuk role 2
        $biodataLengkap = true;
        if (Auth::check() && Auth::user()->role == '2') {
            $user = Auth::user();
            if (
                empty($user->nik) ||
                empty($user->tempat_lahir) ||
                empty($user->tanggal_lahir) ||
                empty($user->jk) ||
                empty($user->alamat) ||
                empty($user->hp)
            ) {
                $biodataLengkap = false;
            }
        }
    @endphp
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/home') }}">
                {{-- <div class="sidebar-brand-icon rotate-n-15"> --}}
                <div class="sidebar-brand-icon">
                    {{-- <i class="fas fa-laugh-wink"></i> --}}
                    <img src="{{ Storage::disk('private')->url('files/unipalogoterbaru.png') }}" alt="Logo"
                        style="width: 50px; height: auto;">
                </div>
                <div class="sidebar-brand-text mx-3">RPL</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ Nav::isRoute('home') }}">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>{{ __('DASHBOARD') }}</span></a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                {{ __('PROFILE & PENDAFTARAN PRODI') }}
            </div>
            <!-- Nav Item - Profile -->
            <li class="nav-item {{ Nav::isRoute('profile') }}">
                <a class="nav-link" href="{{ route('profile') }}">
                    <i class="fas fa-fw fa-user"></i>
                    <span>{{ __('PROFILE') }}</span>
                </a>
            </li>

            @if (Auth::user()->role == 1)
                <!-- Divider -->
                <hr class="sidebar-divider">

                <!-- Heading -->
                <div class="sidebar-heading">
                    {{ __('Settings Administrator') }}
                </div>
                <li class="nav-item {{ Nav::isRoute('dfusers.index') }}">
                    <a class="nav-link" href="{{ route('dfusers.index') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>{{ __('DAFTAR USERS') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Nav::isRoute('roles.index') }}">
                    <a class="nav-link" href="{{ route('roles.index') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>{{ __('ROLES') }}</span>
                    </a>
                </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                {{ __('Jalur') }}
            </div>
            <li class="nav-item {{ Nav::isRoute('jalur.index') }}">
                <a class="nav-link" href="{{ route('jalur.index') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>{{ __('JALUR ALUR REKOGNISI PEMBELAJARAN LAMPAU (RPL)') }}</span>
                </a>
            </li>

            <li class="nav-item {{ Nav::isRoute('sertifikat.index') }}">
                <a class="nav-link" href="{{ route('sertifikat.index') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>{{ __('SERTIFIKAT PELAKSANAAN REKOGNISI PEMBELAJARAN LAMPAU (RPL) SESUAI PILIHAN') }}</span>
                </a>
            </li>

            @if (Auth::user()->role == 1 || Auth::user()->role == 3 || Auth::user()->role == 4 || Auth::user()->role == 5)
                <!-- Divider -->
                <hr class="sidebar-divider">

                <!-- Heading -->
                <div class="sidebar-heading">
                    {{ __('Data Pendaftar') }}
                </div>
                <li class="nav-item {{ Nav::isRoute('pendaftar.index') }}">
                    <a class="nav-link" href="{{ route('pendaftar.index') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>{{ __('DATA PENDAFTAR RPL') }}</span>
                    </a>
                </li>
            @endif
            @if ((Auth::user()->role == 1) || (Auth::user()->role == 2 && $biodataLengkap))
                <!-- Divider -->
                <hr class="sidebar-divider">
                <!-- Heading -->
                <div class="sidebar-heading">
                    {{ __('DAFTAR MENU') }}
                </div>
                <li class="nav-item {{ request()->is('berkas/upload/1') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('berkas.upload', ['kode_file' => '1']) }}">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR DAFTAR RIWAYAT HIDUP (CURRICULUM VITAE)') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('berkas/upload/2') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('berkas.upload', ['kode_file' => '2']) }}">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR APLIKASI RPL TIPE A (Form 2/F02)') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('berkas/upload/3') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('berkas.upload', ['kode_file' => '3']) }}">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR EVALUASI DIRI RPL TIPE A (Form 3/F03)') }}</span>
                    </a>
                </li>
            @elseif (Auth::user()->role == 2 && !$biodataLengkap)
                <!-- Menu yang dinonaktifkan untuk role 2 dengan biodata tidak lengkap -->
                <hr class="sidebar-divider">
                <div class="sidebar-heading">
                    {{ __('DAFTAR MENU') }}
                </div>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" style="color: rgba(255,255,255,0.5);">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR DAFTAR RIWAYAT HIDUP (CURRICULUM VITAE)') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" style="color: rgba(255,255,255,0.5);">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR APLIKASI RPL TIPE A (Form 2/F02)') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" style="color: rgba(255,255,255,0.5);">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('FORMULIR EVALUASI DIRI RPL TIPE A (Form 3/F03)') }}</span>
                    </a>
                </li>
            @endif
            <!-- Heading -->
            @if (Auth::user()->role == 1 || Auth::user()->role == 3 || Auth::user()->role == 4 || Auth::user()->role == 5)
                <!-- Divider -->
                <hr class="sidebar-divider">
                <div class="sidebar-heading">
                    {{ __('Laporan') }}
                </div>
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapseLaporan" aria-expanded="true" aria-controls="collapseLaporan">
                        <i class="fas fa-fw fa-file-alt"></i>
                        <span>{{ __('LAPORAN') }}</span>
                    </a>
                    <div id="collapseLaporan"
                        class="collapse {{ request()->is('laporan-pendaftar-rpl*') ? 'show' : '' }}"
                        aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">Menu Laporan:</h6>
                            <a class="collapse-item {{ request()->is('laporan-pendaftar-rpl*') ? 'active' : '' }}"
                                href="{{ route('laporan.pendaftar.index') }}">
                                {{ __('Laporan Pendaftar RPL') }}
                            </a>
                            <!-- Menu laporan lainnya bisa ditambahkan di sini -->
                        </div>
                    </div>
                </li>
            @endif
            <!-- Nav Item - About -->
            @if (Auth::user()->role == 1)
                <li class="nav-item {{ Nav::isRoute('about') }}">
                    <a class="nav-link" href="{{ route('about') }}">
                        <i class="fas fa-fw fa-hands-helping"></i>
                        <span>{{ __('ABOUT') }}</span>
                    </a>
                </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    {{-- <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form> --}}

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        {{-- <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li> --}}

                        <!-- Nav Item - Alerts -->
                        {{-- <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            <!-- Counter - Alerts -->
                            <span class="badge badge-danger badge-counter">3+</span>
                        </a>
                        <!-- Dropdown - Alerts -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">
                                Alerts Center
                            </h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="mr-3">
                                    <div class="icon-circle bg-primary">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 12, 2019</div>
                                    <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="mr-3">
                                    <div class="icon-circle bg-success">
                                        <i class="fas fa-donate text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 7, 2019</div>
                                    $290.29 has been deposited into your account!
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="mr-3">
                                    <div class="icon-circle bg-warning">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 2, 2019</div>
                                    Spending Alert: We've noticed unusually high spending for your account.
                                </div>
                            </a>
                            <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                        </div>
                    </li> --}}

                        <!-- Nav Item - Messages -->
                        {{-- <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-envelope fa-fw"></i>
                            <!-- Counter - Messages -->
                            <span class="badge badge-danger badge-counter">7</span>
                        </a>
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header">
                                Message Center
                            </h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://source.unsplash.com/fn_BT9fwg_E/60x60" alt="">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div class="font-weight-bold">
                                    <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been having.</div>
                                    <div class="small text-gray-500">Emily Fowler · 58m</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://source.unsplash.com/AU4VPcFN4LE/60x60" alt="">
                                    <div class="status-indicator"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">I have the photos that you ordered last month, how would you like them sent to you?</div>
                                    <div class="small text-gray-500">Jae Chun · 1d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://source.unsplash.com/CS2uCrpNzJY/60x60" alt="">
                                    <div class="status-indicator bg-warning"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Last month's report looks great, I am very happy with the progress so far, keep up the good work!</div>
                                    <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60" alt="">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Am I a good boy? The reason I ask is because someone told me that people say this to all dogs, even if they aren't good...</div>
                                    <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                </div>
                            </a>
                            <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                        </div>
                    </li> --}}

                        {{-- <div class="topbar-divider d-none d-sm-block"></div> --}}

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                @if (Auth::user()->image == '')
                                    <figure class="img-profile rounded-circle avatar font-weight-bold"
                                        data-initial="{{ Auth::user()->name[0] }}"></figure>
                                @else
                                    {{-- Tambahkan ini untuk debug --}}
                                    {{-- {{ dd(asset('storage/app/public/images/'.Auth::user()->image)) }} --}}

                                    <img class="img-profile rounded-circle"
                                        src="{{ asset('storage/images/' . Auth::user()->image) }}"
                                        alt="Profile Photo">
                                @endif

                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    {{ __('Profile') }}
                                </a>
                                {{-- <a class="dropdown-item" href="javascript:void(0)">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Settings') }}
                            </a>
                            <a class="dropdown-item" href="javascript:void(0)">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Activity Log') }}
                            </a> --}}
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    {{ __('Logout') }}
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @if (Auth::user()->role == '2' && !$biodataLengkap)
                        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                            <h4 class="alert-heading">Lengkapi Biodata Anda!</h4>
                            <p>Anda harus melengkapi biodata sebelum dapat mengakses fitur-fitur lain pada sistem.</p>
                            <hr>
                            <p class="mb-0">Silakan kunjungi halaman <a href="{{ route('profile') }}"
                                    class="alert-link">Profile</a> untuk melengkapi data berikut:
                                <strong>
                                    @php
                                        $fields = [];
                                        if (empty(Auth::user()->nik)) {
                                            $fields[] = 'NIK';
                                        }
                                        if (empty(Auth::user()->tempat_lahir)) {
                                            $fields[] = 'Tempat Lahir';
                                        }
                                        if (empty(Auth::user()->tanggal_lahir)) {
                                            $fields[] = 'Tanggal Lahir';
                                        }
                                        if (empty(Auth::user()->jk)) {
                                            $fields[] = 'Jenis Kelamin';
                                        }
                                        if (empty(Auth::user()->alamat)) {
                                            $fields[] = 'Alamat';
                                        }
                                        if (empty(Auth::user()->hp)) {
                                            $fields[] = 'Nomor HP';
                                        }
                                        echo implode(', ', $fields);
                                    @endphp
                                </strong>
                            </p>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @yield('main-content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; <a href="#" target="_blank">Adi Buana Surabaya</a>
                            {{ now()->year }}</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Ready to Leave?') }}</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-link" type="button" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <a class="btn btn-danger" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('js')
    @stack('scripts')
    <!-- Tambahkan script profile image update -->
    <script>
        function uploadImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar',
                        text: 'Ukuran file maksimal 2MB',
                        timer: 3000,
                        timerProgressBar: true
                    });
                    resetFileInput(input);
                    return;
                }

                // Validasi tipe file
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tipe File Tidak Valid',
                        text: 'Hanya file JPG, PNG yang diizinkan',
                        timer: 3000,
                        timerProgressBar: true
                    });
                    resetFileInput(input);
                    return;
                }

                // Preview image sebelum upload
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Update semua instance foto profil dengan preview
                    updateAllProfileImages(e.target.result);
                }
                reader.readAsDataURL(file);

                // Update label file
                $(input).next('.custom-file-label').html(file.name);

                const formData = new FormData();
                formData.append('image', file);
                formData.append('_token', document.querySelector('input[name="_token"]').value);
                formData.append('_method', 'PUT');

                // Show loading
                Swal.fire({
                    title: 'Sedang Mengupload',
                    text: 'Mohon tunggu...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('/profile', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update semua instance foto profil dengan URL server
                            const timestamp = new Date().getTime();
                            const imageUrl = data.image_url + '?t=' + timestamp;
                            updateAllProfileImages(imageUrl);

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Foto profil berhasil diperbarui',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });

                            // Reset input setelah success
                            setTimeout(() => {
                                resetFileInput(input);
                            }, 2000);
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Gagal',
                            text: error.message || 'Terjadi kesalahan saat mengupload foto',
                            timer: 3000,
                            timerProgressBar: true
                        });
                        resetFileInput(input);
                    });
            }
        }

        // Fungsi untuk update semua instance foto profil
        function updateAllProfileImages(imageSource) {
            // Update foto di card profile
            const profileImage = document.querySelector('#profile-image');
            if (profileImage) {
                if (profileImage.tagName.toLowerCase() === 'img') {
                    profileImage.src = imageSource;
                } else {
                    const newImg = document.createElement('img');
                    newImg.src = imageSource;
                    newImg.id = 'profile-image';
                    newImg.className = 'rounded-circle avatar-image';
                    newImg.style = 'font-size: 60px; height: 180px; width: 180px;';
                    newImg.alt = 'Profile Image';
                    profileImage.parentNode.replaceChild(newImg, profileImage);
                }
            }

            // Update foto di navbar
            const navbarFigure = document.querySelector('#userDropdown .avatar');
            const navbarImg = document.querySelector('#userDropdown .img-profile');

            if (navbarFigure && navbarFigure.classList.contains('avatar')) {
                // Jika masih menggunakan figure (inisial), ganti dengan img
                const newImg = document.createElement('img');
                newImg.src = imageSource;
                newImg.className = 'img-profile rounded-circle';
                newImg.alt = 'Profile Photo';
                navbarFigure.parentNode.replaceChild(newImg, navbarFigure);
            } else if (navbarImg) {
                // Jika sudah ada img, update src saja
                navbarImg.src = imageSource;
            }
        }

        // Helper function untuk reset file input
        function resetFileInput(input) {
            input.value = '';
            $(input).next('.custom-file-label').html('Pilih foto...');
        }

        // Initialize when document ready
        document.addEventListener('DOMContentLoaded', function() {
            // Add timestamp to prevent caching untuk semua foto profil
            document.querySelectorAll('.img-profile, #profile-image').forEach(img => {
                if (img.tagName.toLowerCase() === 'img' && img.src) {
                    const timestamp = new Date().getTime();
                    img.src = img.src + '?t=' + timestamp;
                }
            });

            // File input styling
            const imageInput = document.getElementById('image');
            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    const fileName = this.files[0]?.name || 'Pilih foto...';
                    $(this).next('.custom-file-label').html(fileName);
                });
            }

            // Cari semua link yang disabled
            document.querySelectorAll('.nav-link.disabled').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Lengkapi Biodata',
                        text: 'Anda harus melengkapi biodata terlebih dahulu sebelum dapat mengakses menu ini.',
                        footer: '<a href="{{ route('profile') }}">Klik di sini untuk melengkapi biodata</a>'
                    });
                });
            });
        });
    </script>
</body>

</html>
