<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ED-RENT</title>
</head>
<body>

    <h1>ED-RENT</h1>
    <h2>Login</h2>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password"
                   name="password" required>

            @error('password')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

    <p>
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>

    <a href="{{ route('home') }}">Kembali ke Beranda</a>

</body>
</html>