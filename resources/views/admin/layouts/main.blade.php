<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - @yield('title')</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    @stack('styles')

</head>

<body id="page-top">
    <style>
        /* Layout helpers: ensure wrapper fills viewport so footer sits flush */
        html,
        body,
        #wrapper,
        #content-wrapper {
            height: 100%;
        }

        #wrapper {
            min-height: 100vh;
        }

        #content-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #content {
            flex: 1 1 auto;
            min-height: 0;
        }

        footer.sticky-footer {
            padding: 0.5rem 0;
        }

        /* Reduce perceived zoom: slightly smaller base font and tighter spacing for admin UI */
        body#page-top {
            font-size: 0.85rem;
            /* Reduced from 14px to approx 13.6px relative, slightly smaller */
            line-height: 1.4;
        }

        /* Headings: keep visual hierarchy but reduce sizes */
        h1 {
            font-size: 1.5rem;
        }

        h2 {
            font-size: 1.2rem;
        }

        h3 {
            font-size: 1.0rem;
        }

        h4 {
            font-size: 0.9rem;
        }

        h5,
        h6 {
            font-size: 0.8rem;
        }

        /* Topbar / header */
        nav.navbar,
        .topbar {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
            height: 3.5rem;
            /* Explicit height reduction */
        }

        .topbar .img-profile {
            width: 30px;
            height: 30px;
        }

        /* Cards and panels: reduce padding and margins */
        .card,
        .card .card {
            margin-bottom: 0.75rem;
        }

        .card .card-body,
        .card-body {
            padding: 0.75rem;
        }

        .card-header {
            padding: 0.5rem 0.75rem;
        }

        /* Containers: reduce horizontal padding so content fits better */
        .container,
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Forms, tables and lists */
        .form-control,
        .input-group .form-control {
            padding: 0.25rem 0.5rem;
            font-size: 0.85rem;
            height: calc(1.5em + 0.5rem + 2px);
        }

        table.table td,
        table.table th {
            padding: 0.35rem 0.5rem;
        }

        /* Buttons */
        .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.85rem;
        }

        /* Sidebar: tighten spacing and slightly reduce text size */
        #admin-sidebar {
            padding: 10px;
        }

        #admin-sidebar .menu-item {
            padding: 8px 8px;
            font-size: 0.85rem;
        }

        #admin-sidebar .menu-item i {
            font-size: 0.9rem;
            width: 20px;
        }

        #admin-sidebar .group-title {
            font-size: 0.65rem;
            margin-top: 0.75rem;
            margin-bottom: 0.25rem;
        }

        #admin-sidebar .sidebar-brand {
            height: 3.5rem;
        }

        /* Breadcrumbs / small text */
        .small,
        small {
            font-size: 0.75rem;
        }

        /* Utilities: reduce large vertical spacings used by some components */
        .py-5 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .py-4 {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }

        .mb-5 {
            margin-bottom: 1rem !important;
        }

        .mt-4 {
            margin-top: 1rem !important;
        }

        .mb-4 {
            margin-bottom: 1rem !important;
        }

        /* Keep responsive readability on smaller screens */
        @media (max-width: 768px) {
            body#page-top {
                font-size: 13px;
            }

            #admin-sidebar {
                width: 72px;
            }

            .card .card-body {
                padding: 0.5rem;
            }
        }
    </style>
    @if (session('clear_local_storage'))
        <script>
            (function() {
                try {
                    localStorage.clear();
                    console.info('localStorage cleared after login (admin layout)');
                } catch (e) {
                    console.warn('Failed to clear localStorage', e);
                }
            })();
        </script>
    @endif

    <!-- Page Wrapper -->
    <div id="wrapper">
        @unless (isset($hideSidebar) && $hideSidebar)
            @include('admin.layouts.includes.navigation-drawer')
        @endunless

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                @include('admin.layouts.includes.header')
                @include('admin.layouts.includes.toasts')

                @yield('content')

            </div>
            <!-- End of Main Content -->

            @include('admin.layouts.includes.footer')

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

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
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">

                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/admin/js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('assets/admin/vendor/chart.js/Chart.min.js') }}"></script>
    @stack('scripts')

</body>

</html>
