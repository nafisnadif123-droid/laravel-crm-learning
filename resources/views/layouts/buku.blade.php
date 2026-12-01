<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Perpustakaan Kampus')</title>
</head>
<body>
    <nav>
        <a href="{{ route('buku.index') }}">Daftar Buku</a> |
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
    </nav>
    <hr>

    <main>
        @yield('content')
    </main>

    <hr>
    <footer>&copy; {{ date('Y') }} Praktikum Framework</footer>
</body>
</html>