<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') | SiPanen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .sidebar .accordion-button { background: transparent; box-shadow: none; }
        .sidebar .accordion-button:not(.collapsed) { color: #75d5a0; }
        .sidebar .list-group-item { border: 0; padding-left: 2.6rem; font-size: .9rem; }
        .sidebar .list-group-item.active { background: #198754; }
        .kartu-modul:hover { transform: translateY(-2px); transition: .15s; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    @include('partials.navbar')

    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row flex-grow-1">
            @include('partials.sidebar')

            <main class="col-lg-9 col-xl-10 py-4 px-lg-4">
                @yield('isi')
            </main>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.7.9/dist/axios.min.js"></script>
    <script>
        // Pengaturan Axios untuk seluruh halaman: kirim token CSRF dan minta respons JSON.
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
        axios.defaults.headers.common['Accept'] = 'application/json';
    </script>
    <script src="{{ asset('js/sipanen.js') }}"></script>
    @stack('scripts')
</body>
</html>
