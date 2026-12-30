<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT</h1>
    <h2>Daftar Akun</h2>

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <div>
            <label for="name">Nama Lengkap</label>
            <br>

            <input type="text" id="name" name="name"
                value="{{ old('name') }}" required>

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="email">Email</label>
            <br>

            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required>

            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Password</label>
            <br>

            <input type="password" id="password"
                name="password" required>

            @error('password')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password_confirmation">
                Konfirmasi Password
            </label>
            <br>

            <input type="password" id="password_confirmation"
                name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">Daftar</button>

    </form>
    <p>
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </p>

    <p>
        <a href="{{ route('home') }}">Kembali ke Beranda</a>
    </p>

</body>
</html>
