<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Motor - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT Admin</h1>
    <h2>Kelola Motor</h2>

    <a href="{{ route('admin.dashboard') }}">
        Kembali ke Dashboard
    </a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <p>
        <a href="{{ route('admin.motorcycles.create') }}">
            Tambah Motor
        </a>
    </p>

    <p>Total Motor: {{ $motorcycles->total() }}</p>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Motor</th>
                <th>Merek</th>
                <th>Kategori</th>
                <th>Nomor Polisi</th>
                <th>Harga / Hari</th>
                <th>Kapasitas Tangki</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($motorcycles as $motorcycle)

                <tr>
                    <td>
                        {{ $motorcycles->firstItem() + $loop->index }}
                    </td>

                    <td>
                        @if ($motorcycle->image &&
                            \Illuminate\Support\Facades\Storage::disk('public')->exists($motorcycle->image))

                            <img src="{{ asset('storage/' . $motorcycle->image) }}"
                                 alt="{{ $motorcycle->name }}"
                                 width="100">
                        @else
                            Belum ada foto
                        @endif
                    </td>

                    <td>{{ $motorcycle->name }}</td>
                    <td>{{ $motorcycle->brand->name }}</td>
                    <td>{{ $motorcycle->category->name }}</td>
                    <td>{{ $motorcycle->plate_number }}</td>

                    <td>
                        Rp{{ number_format($motorcycle->price_per_day, 0, ',', '.') }}
                    </td>

                    <td>{{ $motorcycle->tank_capacity }} L</td>
                    <td>{{ $motorcycle->status }}</td>

                    <td>
                        <a href="{{ route('admin.motorcycles.edit', $motorcycle) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.motorcycles.destroy', $motorcycle) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus motor ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10">
                        Belum ada data motor.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{ $motorcycles->links() }}

</body>
</html>