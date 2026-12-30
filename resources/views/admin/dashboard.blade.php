<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT Admin</h1>
    <h2>Dashboard Admin</h2>

    <p>Selamat datang, {{ auth()->user()->name }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    <hr>

    <h3>Menu Admin</h3>

    <ul>
        <li>
            <a href="{{ route('admin.motorcycles.index') }}">
            Kelola Motor
            </a>
        </li>
        <li>Kelola Booking</li>
        <li>Kelola Pembayaran</li>
        <li>Laporan Pendapatan</li>
    </ul>

    <hr>

    <a href="{{ route('home') }}">Lihat Website</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>