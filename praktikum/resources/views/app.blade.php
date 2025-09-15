<!-- resources/views/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    {{-- Navbar --}}
    @include('nav')

    <main style="padding: 20px;">
        @yield('content')
    </main>
</body>
</html>