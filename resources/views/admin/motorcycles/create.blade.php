<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Motor - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT Admin</h1>
    <h2>Tambah Motor</h2>

    <a href="{{ route('admin.motorcycles.index') }}">
        Kembali ke Kelola Motor
    </a>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.motorcycles.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div>
            <label for="name">Nama Motor</label><br>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <br>

        <div>
            <label for="brand_id">Merek</label><br>

            <select id="brand_id" name="brand_id" required>
                <option value="">Pilih Merek</option>

                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}"
                        @selected(old('brand_id') == $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="category_id">Kategori</label><br>

            <select id="category_id" name="category_id" required>
                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="plate_number">Nomor Polisi</label><br>
            <input type="text" id="plate_number" name="plate_number"
                   value="{{ old('plate_number') }}" required>
        </div>

        <br>

        <div>
            <label for="price_per_day">Harga per Hari (Rp)</label><br>
            <input type="number" id="price_per_day" name="price_per_day"
                   value="{{ old('price_per_day') }}"
                   min="1" step="1" required>
        </div>

        <br>

        <div>
            <label for="tank_capacity">Kapasitas Tangki (Liter)</label><br>
            <input type="number" id="tank_capacity" name="tank_capacity"
                   value="{{ old('tank_capacity') }}"
                   min="0.01" step="0.01" required>
        </div>

        <br>

        <div>
            <label for="description">Deskripsi</label><br>
            <textarea id="description" name="description"
                      rows="5" required>{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label for="image">Foto Motor</label><br>
            <input type="file" id="image" name="image"
                   accept="image/jpeg,image/png,image/webp" required>

            <p>Format JPG, PNG, WEBP. Maksimal 2 MB.</p>
        </div>

        <br>

        <div>
            <label for="status">Status Motor</label><br>

            <select id="status" name="status" required>
                <option value="active"
                    @selected(old('status', 'active') === 'active')>
                    Aktif
                </option>

                <option value="maintenance"
                    @selected(old('status') === 'maintenance')>
                    Maintenance
                </option>

                <option value="inactive"
                    @selected(old('status') === 'inactive')>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <br>

        <button type="submit">Simpan Motor</button>

    </form>

</body>
</html>