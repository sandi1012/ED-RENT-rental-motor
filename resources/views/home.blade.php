<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ED-RENT</title>
</head>
<body>

    <h1>ED-RENT</h1>
    <p>Website Rental Motor</p>

    <a href="{{ route('motorcycles.index') }}">
    Lihat Katalog Motor
    </a>

    @guest
        <a href="{{ route('register') }}">Daftar Akun</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <p>Selamat datang, {{ auth()->user()->name }}</p>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">
                Dashboard Admin
            </a>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    <hr>

    <h2>Daftar Motor</h2>

    @forelse ($motorcycles as $motorcycle)
        <h3>{{ $motorcycle->name }}</h3>

        <p>
            Rp{{ number_format($motorcycle->price_per_day, 0, ',', '.') }}
            / hari
        </p>

        <p>Status: {{ $motorcycle->status }}</p>

        <hr>
    @empty
        <p>Belum ada motor yang tersedia.</p>
    @endforelse

</body>
</html>