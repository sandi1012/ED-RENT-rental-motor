<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $motorcycle->name }} - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT</h1>

    <!-- Navigasi -->
    <nav>

        <a href="{{ route('home') }}">Beranda</a>

        <a href="{{ route('motorcycles.index') }}">
            Katalog Motor
        </a>

        @guest

            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>

        @endguest

        @auth

            <span>Halo, {{ auth()->user()->name }}</span>

            <!-- Profil Customer (BARU) -->
            @if (auth()->user()->isCustomer())
                <a href="{{ route('profile.edit') }}">
                    Profil Saya
                </a>
            @endif

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard Admin
                </a>
            @endif

            <form action="{{ route('logout') }}"
                  method="POST"
                  style="display: inline;">

                @csrf

                <button type="submit">Logout</button>

            </form>

        @endauth

    </nav>

    <hr>

    <!-- Breadcrumb -->
    <p>

        <a href="{{ route('home') }}">Beranda</a>

        /

        <a href="{{ route('motorcycles.index') }}">Katalog Motor</a>

        /

        {{ $motorcycle->name }}

    </p>

    <main>

        <!-- Nama motor -->
        <h2>{{ $motorcycle->name }}</h2>

        <!-- Foto motor -->
        @if ($motorcycle->image &&
            \Illuminate\Support\Facades\Storage::disk('public')->exists($motorcycle->image))

            <img src="{{ asset('storage/' . $motorcycle->image) }}"
                 alt="{{ $motorcycle->name }}"
                 width="400">

        @else

            <p>Belum ada foto motor.</p>

        @endif

        <!-- Harga -->
        <h3>
            Rp{{ number_format($motorcycle->price_per_day, 0, ',', '.') }}
            / hari
        </h3>

        <p>Status Operasional: Aktif</p>

        <hr>

        <!-- Spesifikasi motor -->
        <h3>Spesifikasi Motor</h3>

        <table cellpadding="8">

            <tr>
                <td>Nama Motor</td>
                <td>{{ $motorcycle->name }}</td>
            </tr>

            <tr>
                <td>Merek</td>
                <td>{{ $motorcycle->brand->name }}</td>
            </tr>

            <tr>
                <td>Kategori</td>
                <td>{{ $motorcycle->category->name }}</td>
            </tr>

            <tr>
                <td>Kapasitas Tangki</td>
                <td>{{ $motorcycle->tank_capacity }} L</td>
            </tr>

        </table>

        <hr>

        <!-- Deskripsi -->
        <h3>Deskripsi Motor</h3>

        <p>{{ $motorcycle->description }}</p>

        <hr>

        <!-- Perlengkapan rental -->
        <h3>Perlengkapan Rental</h3>

        <ul>
            <li>2 Helm SNI</li>
            <li>2 Jas Hujan</li>
            <li>STNK</li>
            <li>Tas</li>
            <li>Sarung Tangan</li>
            <li>1 Liter BBM Awal</li>
        </ul>

        <hr>

        <!-- Informasi rental -->
        <h3>Informasi Rental</h3>

        <p>Durasi satu hari rental adalah 24 jam.</p>

        <p>
            Ketersediaan motor berdasarkan tanggal rental
            akan diperiksa saat melakukan booking.
        </p>

        @guest

            <a href="{{ route('bookings.create', $motorcycle->id) }}">
                Rental Sekarang
            </a>

        @endguest

        @auth

            @if (auth()->user()->isCustomer())

                <a href="{{ route('bookings.create', $motorcycle->id) }}">
                    Rental Sekarang
                </a>

        @else

            <p>Rental hanya dapat dilakukan oleh customer.</p>

        @endif

    @endauth

        <a href="{{ route('motorcycles.index') }}">
            Kembali ke Katalog
        </a>

    </main>

</body>
</html>