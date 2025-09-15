<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Tas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f9fafc; }
        nav { background-color: #a8dadc; }
        nav a { color: #1d3557 !important; font-weight: bold; }
        .container {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Laravel Tas</a>
            <div>
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="/tas" class="nav-link">Data Tas</a></li>
                    <li class="nav-item"><a href="/galeri" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="/kontak" class="nav-link">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
