<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Tas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #a5d8dd;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Laravel Tas</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('tas.index') }}" class="nav-link">Data Tas</a></li>
                    <li class="nav-item"><a href="/galeri" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="/kontak" class="nav-link">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten Dinamis --}}
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
