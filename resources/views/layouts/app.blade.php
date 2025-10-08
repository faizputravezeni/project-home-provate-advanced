<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Laravel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #productChart {
            min-height: 300px;
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    @include('partials.navbar')

    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    {{-- @include('partials.footer') --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Stack untuk script tambahan --}}
    @stack('scripts')
</body>
</html>