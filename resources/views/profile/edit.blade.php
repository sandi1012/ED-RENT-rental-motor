<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Customer - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT</h1>

    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('motorcycles.index') }}">Katalog Motor</a>
        <a href="{{ route('profile.edit') }}">Profil Saya</a>

        <form action="{{ route('logout') }}"
              method="POST"
              style="display: inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    <hr>

    <h2>Profil Customer</h2>

    <p>Lengkapi identitas Anda sebelum melakukan rental motor.</p>

    <!-- Pesan peringatan -->
    @if (session('warning'))
        <p style="color: orange;">
            {{ session('warning') }}
        </p>
    @endif

    <!-- Pesan berhasil -->
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <!-- Form profil -->
    <form action="{{ route('profile.update') }}" method="POST">

        @csrf
        @method('PUT')

        <!-- Nama lengkap -->
        <div>
            <label for="name">Nama Lengkap</label><br>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $user->name) }}"
                   maxlength="255"
                   required>

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <!-- Email -->
        <div>
            <label for="email">Email</label><br>

            <input type="email"
                   id="email"
                   value="{{ $user->email }}"
                   readonly>
        </div>

        <br>

        <!-- Nomor WhatsApp -->
        <div>
            <label for="phone">Nomor WhatsApp</label><br>

            <input type="tel"
                   id="phone"
                   name="phone"
                   value="{{ old('phone', $user->phone) }}"
                   placeholder="081234567890"
                   maxlength="20"
                   required>

            @error('phone')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <!-- Nomor KTP -->
        <div>
            <label for="ktp_number">Nomor KTP</label><br>

            <input type="text"
                   id="ktp_number"
                   name="ktp_number"
                   inputmode="numeric"
                   value="{{ old('ktp_number', $user->ktp_number) }}"
                   placeholder="16 digit nomor KTP"
                   maxlength="16"
                   required>

            @error('ktp_number')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <!-- Nomor SIM -->
        <div>
            <label for="sim_number">Nomor SIM</label><br>

            <input type="text"
                   id="sim_number"
                   name="sim_number"
                   inputmode="numeric"
                   value="{{ old('sim_number', $user->sim_number) }}"
                   placeholder="Masukkan nomor SIM"
                   maxlength="16"
                   required>

            @error('sim_number')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan Profil</button>

        <a href="{{ route('home') }}">Kembali</a>

    </form>

</body>
</html>