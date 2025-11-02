<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('meta_title', '')</title>
    <meta name="description" content="@yield('meta_description', '')">
    <meta name="keywords" content="@yield('meta_keywords', '')">
    <link rel="shortcut icon" href="https://picsum.photos/32/32" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('meta_tags')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    @yield('custom_css')
</head>

<body class="bg-light">
    <div class="container py-5">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-5">
            <a href="/" class="text-decoration-none">
                <div class="d-flex align-items-center">
                    <img src="https://picsum.photos/50/50" alt="Logo" class="rounded-circle me-2" height="50">
                    <span class="fs-4 fw-bold text-dark">Laravel 11</span>
                </div>
            </a>
            <nav>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4 me-2">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary px-4 me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary px-4">
                                <i class="fas fa-user-plus me-1"></i> Register
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        @yield('content')

        <!-- Footer -->
        <footer class="pt-4 mt-5 border-top">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-muted">&copy; 2025 Laravel 11 App. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="https://laravel.com/docs" class="text-decoration-none text-muted me-3">Documentation</a>
                    <a href="https://github.com/laravel/laravel" class="text-decoration-none text-muted me-3">GitHub</a>
                    <a href="https://laravel.com/docs/11.x/releases"
                        class="text-decoration-none text-muted">Releases</a>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- jQuery Validation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"
        integrity="sha512-KFHXdr2oObHKI9w4Hv1XPKc898mE4kgYx58oqsc/JqqdLMDI4YjOLzom+EMlW8HFUd0QfjfAvxSL6sEq/a42fQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Initialize SweetAlert mixin for success toasts
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
        });
    </script>

    @yield('custom_js')
</body>

</html>
