<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>@yield('title') - RiaBid</title>

    <!-- Fontfaces CSS-->



    <link href="{{ asset('theme/css/font-face.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/font-awesome-4.7/css/font-awesome.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/font-awesome-5/css/fontawesome-all.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/mdi-font/css/material-design-iconic-font.min.css') }}" rel="stylesheet"
        media="all">

    <!-- Bootstrap CSS-->
    <link href="{{ asset('theme/vendor/bootstrap-4.1/bootstrap.min.css') }}" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="{{ asset('theme/vendor/animsition/animsition.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css') }}" rel="stylesheet"
        media="all">
    <link href="{{ asset('theme/vendor/wow/animate.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/css-hamburgers/hamburgers.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/slick/slick.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/select2/select2.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ asset('theme/vendor/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="{{ asset('theme/css/personal.css') }}" rel="stylesheet" media="all">

    <link href="{{ asset('theme/css/theme.css') }}" rel="stylesheet" media="all">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>


</head>

<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
                            <h3>RiaBid</h3>
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow" href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>

                        </li>
                        <li>
                            <a href="chart.html">
                                <i class="fas fa-chart-bar"></i>Charts</a>
                        </li>




                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <h3>RiaBid {{ Auth::user() }}</h3>
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        {{-- <li class="has-sub">
                            <a class="js-arrow" href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
 
                        </li> --}}


                        @if (Session::get('role') && Session::get('role')->name == 'Curator')
                            <li>
                                <a class="nav-button {{ Request::is('admin/artworks') ? 'active' : '' }}"
                                    href="/admin/artworks">
                                    <i class="far fa-check-square"></i>Artworks</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/auction-places') ? 'active' : '' }}"
                                    href="/admin/auction-places">
                                    <i class="fas fa-calendar-alt"></i>Auctions</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/curators/information') ? 'active' : '' }}"
                                    href="/admin/curators/information">
                                    <i class="fas fa-calendar-alt"></i>My Information</a>
                            </li>
                        @endif

                        @if (Session::get('role') && Session::get('role')->name == 'Super Admin')
                            <li>
                                <a class="nav-button {{ Request::is('admin/users') ? 'active' : '' }}"
                                    href="/admin/users">
                                    <i class="fas fa-users"></i>Users</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/artworks') ? 'active' : '' }}"
                                    href="/admin/artworks">
                                    <i class="far fa-check-square"></i>Artworks</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/artists') ? 'active' : '' }}"
                                    href="/admin/artists">
                                    <i class="fas fa-calendar-alt"></i>Artists</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/auction-places') ? 'active' : '' }}"
                                    href="/admin/auction-places">
                                    <i class="fas fa-calendar-alt"></i>Auctions</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/packages') ? 'active' : '' }}"
                                    href="{{ route('packages.index') }}">
                                    <i class="fas fa-calendar-alt"></i>Packages</a>
                            </li>

                            <li>
                                <a class="nav-button {{ Request::is('admin/orders') ? 'active' : '' }}"
                                    href="/admin/orders">
                                    <i class="fas fa-calendar-alt"></i>Orders</a>
                            </li>




                            <li>
                                <a class="nav-button {{ Request::is('admin/subscriptions') ? 'active' : '' }} "
                                    href="/admin/subscriptions">
                                    <i class="fas fa-calendar-alt"></i>Subscriptions</a>
                            </li>

                            <li>
                                <a class="nav-button  {{ Request::is('admin/curator-biographies') ? 'active' : '' }} "
                                    href="/admin/curator-biographies">
                                    <i class="fas fa-calendar-alt"></i>Curator Biographies</a>
                            </li>


                            <li>
                                <a class="nav-button  {{ Request::is('admin/collections') ? 'active' : '' }} "
                                    href="/admin/collections">
                                    <i class="fas fa-calendar-alt"></i>Collections</a>
                            </li>



                            <li>
                                <a class="nav-button  {{ Request::is('admin/roles') ? 'active' : '' }} "
                                    href="/admin/roles">
                                    <i class="fas fa-calendar-alt"></i>Roles</a>
                            </li>



                            <li>
                                <a class="nav-button  {{ Request::is('admin/press') ? 'active' : '' }} "
                                    href="/admin/press">
                                    <i class="fas fa-calendar-alt"></i>Press</a>
                            </li>




                            <li>
                                <a class="nav-button  {{ Request::is('admin/blog') ? 'active' : '' }} "
                                    href="/admin/blog">
                                    <i class="fas fa-calendar-alt"></i>Blog</a>
                            </li>


                            <li>
                                <a class="nav-button {{ Request::is('admin/settings') ? 'active' : '' }}"
                                    href="/admin/settings">
                                    <i class="fas fa-cog"></i>Site Settings</a>
                            </li>



                            <li>
                                <a class="nav-button" {{ Request::is('admin/contact') ? 'active' : '' }}
                                    href="/admin/contact">
                                    <i class="fas fa-calendar-alt"></i>Contact</a>
                            </li>
                        @endif

                        <li>
                            <a class="nav-button" href="/admin/logout">
                                <i class="fas fa-sign-out-alt"></i>Logout</a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <div class="page-container">

            @yield('content')

        </div>

    </div>

    {{-- <script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script> --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js" defer>
    </script>
    <!-- Jquery JS-->
    <script src="{{ asset('theme/vendor/jquery-3.2.1.min.js') }}"></script>
    <!-- Bootstrap JS-->
    <script src="{{ asset('theme/vendor/bootstrap-4.1/popper.min.js') }}"></script>
    <script
        src="{{ asset('theme/vendor/bootstrap-4.1/bootstrap.min.js') }}
                                                                                                                                                                                                                                            ">
    </script>
    <!-- Vendor JS       -->
    <script src="{{ asset('theme/vendor/slick/slick.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/wow/wow.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/animsition/animsition.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/counter-up/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/counter-up/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/circle-progress/circle-progress.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('theme/vendor/chartjs/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('theme/vendor/select2/select2.min.js') }}"></script>

    <!-- Main JS-->
    <script src="{{ asset('theme/js/main.js') }}"></script>


</body>

</html>
<!-- end document-->
