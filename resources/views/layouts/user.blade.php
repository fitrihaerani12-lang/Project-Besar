<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HeyraShop') }}</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Figtree -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        :root {
            /* HeyraShop Palette */
            --primary-color: #FACC15;
            /* Yellow-400 */
            --primary-hover: #EAB308;
            /* Yellow-500 */
            --dark-bg: #111827;
            /* Gray-900 */
            --darker-bg: #030712;
            /* Gray-950 */
            --card-bg: #FFFFFF;
            --text-color: #1F2937;
            /* Gray-800 */
            --text-muted: #6B7280;
            /* Gray-500 */
            --light-bg: #F3F4F6;
            /* Gray-100 */
            --border-color: #E5E7EB;
            /* Gray-200 */
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--dark-bg);
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-primary {
            background-color: var(--primary-color) !important;
        }

        /* Use custom class for text on yellow background */
        .text-on-primary {
            color: var(--dark-bg) !important;
        }

        /* Bootstrap Color Overrides */
        .text-warning {
            color: var(--primary-color) !important;
        }

        .bg-warning {
            background-color: var(--primary-color) !important;
        }

        .btn-warning {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--dark-bg);
            font-weight: 700;
        }

        .btn-warning:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: var(--dark-bg);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(250, 204, 21, 0.4);
        }

        .bg-dark {
            background-color: var(--dark-bg) !important;
        }

        .text-dark {
            color: var(--dark-bg) !important;
        }

        /* Navbar Override */
        .navbar {
            background-color: var(--dark-bg) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            letter-spacing: -0.025em;
        }

        .navbar-brand span {
            color: var(--primary-color);
        }

        .nav-link {
            color: #9CA3AF !important;
            /* Gray-400 */
            font-weight: 500;
            transition: color 0.2s ease;
            font-size: 0.95rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white !important;
        }

        .nav-link.active {
            font-weight: 700;
            color: var(--primary-color) !important;
        }

        /* Buttons */
        .btn {
            border-radius: 9999px;
            /* Pill shape */
            font-weight: 600;
            transition: all 0.2s ease;
            padding: 0.625rem 1.5rem;
            letter-spacing: 0.01em;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--dark-bg);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: var(--dark-bg);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(250, 204, 21, 0.4);
        }

        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--dark-bg);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--dark-bg);
        }

        .btn-dark {
            background-color: var(--dark-bg);
            border-color: var(--dark-bg);
            color: white;
        }

        .btn-dark:hover {
            background-color: var(--darker-bg);
            border-color: var(--darker-bg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            background-color: var(--card-bg);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card.hover-shadow:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--border-color);
        }

        /* Form Inputs */
        .form-control,
        .form-select {
            border-radius: 0.5rem;
            border-color: var(--border-color);
            padding: 0.625rem 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(250, 204, 21, 0.25);
        }

        .input-group-text {
            border-color: var(--border-color);
        }

        /* Footer */
        footer {
            background-color: var(--dark-bg);
            color: #9CA3AF;
            margin-top: auto;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    @include('layouts.user_navigation')

    <main class="flex-grow-1 py-5">
        @yield('content')
    </main>

    <footer class="py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0 small">&copy; {{ date('Y') }} {{ config('app.name', 'HeyraShop') }}. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                toast: true,
                position: 'top-end',
                background: '#fff',
                iconColor: '#10B981'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 3000,
                toast: true,
                position: 'top-end',
                background: '#fff',
                iconColor: '#EF4444'
            });
        </script>
    @endif

    @stack('scripts')
</body>

</html>