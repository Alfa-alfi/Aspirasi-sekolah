<!DOCTYPE html>
<html>
<head>
    <title>Aspirasi Sekolah</title>
</head>
<body>
    <h1>Aspirasi Sekolah</h1>
    <hr>
    <nav style="display: flex; align-items: center; gap: 10px;">
        <a href="{{ route('home') }}">Home</a> |
        <!-- jika rolenya siswa maka tambah user tidak muncul -->
        @if (auth()->user()->role === 'user')
            <a href="{{ route('aspirasi.create') }}">Buat Aspirasi</a> | 
        @endif
        <!-- jika rolenya admin maka tambah aspirasi tidak muncul -->
        @if (auth()->user()->role === 'admin')
        <a href="{{ route('user.index') }}">Managemnet Akun</a> |       
        @endif
        <p style="margin: 0;">Hai, {{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
        </form>
    </nav>
    <hr>
    <h2>{{ $title ?? '' }}</h2>
    @yield('content')
</body>
</html>