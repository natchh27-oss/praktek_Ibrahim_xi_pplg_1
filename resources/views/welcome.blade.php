<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Recoll Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <h2> ☕Recoll Coffee</h2>
            </a>
            <div class="d-flex">
                <a href="{{ route('menus.index') }}" class="btn btn-outline-light btn-sm me-2">Menu</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-light btn-sm me-2">Order Item</a>
                <a href="{{ route('orders.create') }}" class="btn btn-warning btn-sm">Order</a>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <small>&copy; {{ date('Y') }} Recoll Coffee</small>
    </footer>

    @stack('scripts')
</body>
</html>
