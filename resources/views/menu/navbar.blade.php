<!doctype html>
<html lang="en">


<!-- Mirrored from themesbrand.com/lexa-mvc5/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 14 Jan 2026 08:16:48 GMT -->

<head>

    <meta charset="utf-8" />
    <title>Adi Nugroho</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <link href="{{ asset('assets/libs/admin-resources/rwd-table/rwd-table.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style-custom.css') }}">

</head>


<body data-sidebar="dark">

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    @php
                    $role = auth()->user()->role;
                    @endphp
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Main</li>

                        <!-- Menu yg hanya bisa untuk admin-->
                        @if($role == 'admin')


                        <li>
                            <a href="{{ route('dashboard') }}" class=" waves-effect">
                                <i class="mdi mdi-view-dashboard"></i>
                                <span class="badge rounded-pill bg-primary float-end">2</span>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('user') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Kelola User</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Tarif.tarif') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Tarif Parkir</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Kendaraan.kendaraan') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Kendaraan</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Area.area') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Area Parkir</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Aktivitas.aktivitas') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Log Aktivitas</span>
                            </a>
                        </li>
                        @endif

                        <!-- Menu yg hanya bisa untuk Petugas-->
                        @if($role == 'petugas')

                        <li>
                            <a href="{{ route('dashboard') }}" class=" waves-effect">
                                <i class="mdi mdi-view-dashboard"></i>
                                <span class="badge rounded-pill bg-primary float-end">2</span>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Kendaraan.kendaraan') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Kendaraan</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Transaksi.transaksi') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Transaksi</span>
                            </a>
                        </li>

                        @endif

                        <!-- Menu yg hanya bisa untuk Owner-->
                        @if($role == 'owner')

                        <li>
                            <a href="{{ route('dashboard') }}" class=" waves-effect">
                                <i class="mdi mdi-view-dashboard"></i>
                                <span class="badge rounded-pill bg-primary float-end">2</span>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('Riwayat.riwayat') }}" class=" waves-effect">
                                <i class="mdi mdi-calendar-check"></i>
                                <span>Riwayat</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- Start Header Area -->
        @include('layouts.header')
        <!-- End Header Area -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">

            <div class="rightbar-title d-flex align-items-center px-3 py-4">

                <h5 class="m-0 me-2">Settings</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="mt-0" />


            <div class="px-4 py-2">
                <h6 class="mb-3">Select Custome Colors</h6>
                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-default" value="default" onchange="document.documentElement.setAttribute('data-theme-mode', 'default')" checked>
                    <label class="form-check-label" for="theme-default">Default</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-red" value="red" onchange="document.documentElement.setAttribute('data-theme-mode', 'red')">
                    <label class="form-check-label" for="theme-red">Red</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-teal" value="teal" onchange="document.documentElement.setAttribute('data-theme-mode', 'teal')">
                    <label class="form-check-label" for="theme-teal">Teal</label>
                </div>
            </div>


            <h6 class="text-center mb-0 mt-3">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-1.jpg') }}" class="img-thumbnail" alt="">
                </div>
                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input theme-choice" id="light-mode-switch" checked />
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-2.jpg') }}" class="img-thumbnail" alt="">
                </div>
                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input theme-choice" id="dark-mode-switch" data-bsStyle="{{ asset('assets/css/bootstrap-dark.min.css') }}" data-appStyle="{{ asset('assets/css/app-dark.min.html') }}" />
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-3.jpg') }}" class="img-thumbnail" alt="">
                </div>
                <div class="form-check form-switch mb-5">
                    <input type="checkbox" class="form-check-input theme-choice" id="rtl-mode-switch" data-appStyle="{{ asset('assets/css/app-rtl.min.css') }}" />
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- RIGHT BAR -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="p-4">
                <img src="{{ asset('assets/images/layouts/layout-1.jpg') }}" class="img-thumbnail mb-3">
                <img src="{{ asset('assets/images/layouts/layout-2.jpg') }}" class="img-thumbnail mb-3">
                <img src="{{ asset('assets/images/layouts/layout-3.jpg') }}" class="img-thumbnail">
            </div>
        </div>
    </div>

    <div class="rightbar-overlay"></div>

    <!-- JS -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <!--Morris Chart-->
    <script src="{{ asset('assets/libs/morris.js/morris.min.js') }}"></script>
    <script src="{{ asset('assets/libs/raphael/raphael.min.js') }}"></script>

    <script src="{{ asset('assets/js/pages/dashboard.init.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/user.js') }}"></script>
    <script src="{{ asset('assets/js/create.js') }}"></script>

</body>


<!-- Mirrored from themesbrand.com/lexa-mvc5/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 14 Jan 2026 08:17:12 GMT -->

</html>