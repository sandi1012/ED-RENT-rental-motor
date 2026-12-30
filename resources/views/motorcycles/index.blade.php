<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Motor - ED-RENT</title>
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

    <h2>Katalog Motor</h2>

    <p>Temukan motor yang sesuai dengan kebutuhan perjalanan Anda.</p>

    <!-- Pesan validasi -->
    @if ($errors->any())

        <ul style="color: red;">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    @endif

    <!-- Form pencarian dan filter -->
    <form action="{{ route('motorcycles.index') }}" method="GET">

        <!-- Pencarian -->
        <div>

            <label for="search">Cari Motor</label><br>

            <input type="text"
                   id="search"
                   name="search"
                   placeholder="Masukkan nama motor"
                   value="{{ request('search') }}">

        </div>

        <br>

        <!-- Filter merek -->
        <div>

            <label for="brand_id">Merek</label><br>

            <select id="brand_id" name="brand_id">

                <option value="">Semua Merek</option>

                @foreach ($brands as $brand)

                    <option value="{{ $brand->id }}"
                        @selected(request('brand_id') == $brand->id)>

                        {{ $brand->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <br>

        <!-- Filter kategori -->
        <div>

            <label for="category_id">Kategori</label><br>

            <select id="category_id" name="category_id">

                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <br>

        <!-- Filter harga minimum -->
        <div>

            <label for="min_price">Harga Minimum (Rp)</label><br>

            <input type="number"
                   id="min_price"
                   name="min_price"
                   min="0"
                   placeholder="Harga minimum"
                   value="{{ request('min_price') }}">

        </div>

        <br>

        <!-- Filter harga maksimum -->
        <div>

            <label for="max_price">Harga Maksimum (Rp)</label><br>

            <input type="number"
                   id="max_price"
                   name="max_price"
                   min="0"
                   placeholder="Harga maksimum"
                   value="{{ request('max_price') }}">

        </div>

        <br>

        <!-- Sorting -->
        <div>

            <label for="sort">Urutkan Motor</label><br>

            <select id="sort" name="sort">

                <option value="latest"
                    @selected(request('sort', 'latest') === 'latest')>
                    Terbaru
                </option>

                <option value="price_asc"
                    @selected(request('sort') === 'price_asc')>
                    Harga Terendah
                </option>

                <option value="price_desc"
                    @selected(request('sort') === 'price_desc')>
                    Harga Tertinggi
                </option>

                <option value="name_asc"
                    @selected(request('sort') === 'name_asc')>
                    Nama A-Z
                </option>

                <option value="name_desc"
                    @selected(request('sort') === 'name_desc')>
                    Nama Z-A
                </option>

            </select>

        </div>

        <br>

        <button type="submit">Terapkan Filter</button>

        <a href="{{ route('motorcycles.index') }}">
            Reset Filter
        </a>

    </form>

    <hr>

    <!-- Informasi jumlah motor -->
    <p>Total Motor: {{ $motorcycles->total() }}</p>

    @if ($motorcycles->count() > 0)

        <p>
            Menampilkan
            {{ $motorcycles->firstItem() }}
            -
            {{ $motorcycles->lastItem() }}
            dari {{ $motorcycles->total() }} motor
        </p>

    @endif

    <!-- Daftar motor -->
    @forelse ($motorcycles as $motorcycle)

        <article>

            <!-- Foto motor -->
            @if ($motorcycle->image &&
                \Illuminate\Support\Facades\Storage::disk('public')->exists($motorcycle->image))

                <img src="{{ asset('storage/' . $motorcycle->image) }}"
                     alt="{{ $motorcycle->name }}"
                     width="200">

            @else

                <p>Belum ada foto motor.</p>

            @endif

            <h3>{{ $motorcycle->name }}</h3>

            <p>Merek: {{ $motorcycle->brand->name }}</p>

            <p>Kategori: {{ $motorcycle->category->name }}</p>

            <p>Kapasitas Tangki: {{ $motorcycle->tank_capacity }} L</p>

            <p>{{ $motorcycle->description }}</p>

            <p>
                <strong>
                    Rp{{ number_format($motorcycle->price_per_day, 0, ',', '.') }}
                    / hari
                </strong>
            </p>

            <a href="{{ route('motorcycles.show', $motorcycle->id) }}">
                Lihat Detail
            </a>

        </article>

        <hr>

    @empty

        <p>Tidak ada motor yang sesuai dengan pencarian atau halaman ini.</p>

    @endforelse

    <!-- Pagination -->
    {{ $motorcycles->links() }}

</body>
</html>