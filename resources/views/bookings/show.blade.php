<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Booking - ED-RENT</title>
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

    <h2>Ringkasan Booking</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <p>
        Kode Booking:
        <strong>{{ $booking->booking_code }}</strong>
    </p>

    <!-- Status booking -->
    <p>
        Status:

        @if ($isExpired)
            <strong style="color: red;">
                Reservasi Kedaluwarsa
            </strong>
        @elseif ($booking->status === 'pending_payment')
            <strong style="color: orange;">
                Menunggu Pembayaran
            </strong>
        @elseif ($booking->status === 'awaiting_pickup')
            <strong style="color: green;">
                Menunggu Pengambilan
            </strong>
        @elseif ($booking->status === 'ongoing')
            <strong>Sedang Disewa</strong>
        @elseif ($booking->status === 'completed')
            <strong>Selesai</strong>
        @elseif ($booking->status === 'cancelled')
            <strong style="color: red;">Dibatalkan</strong>
        @else
            <strong>{{ $booking->status }}</strong>
        @endif
    </p>

    <p>
        Tanggal Booking:
        {{ $booking->created_at->format('d/m/Y H:i') }} WIB
    </p>

    <hr>

    <!-- Informasi motor -->
    <h3>Informasi Motor</h3>

    @if ($booking->motorcycle->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($booking->motorcycle->image))
        <img src="{{ asset('storage/' . $booking->motorcycle->image) }}"
             alt="{{ $booking->motorcycle->name }}"
             width="250">
    @else
        <p>Belum ada foto motor.</p>
    @endif

    <h3>{{ $booking->motorcycle->name }}</h3>

    <p>Merek: {{ $booking->motorcycle->brand->name }}</p>
    <p>Kategori: {{ $booking->motorcycle->category->name }}</p>

    <p>
        Harga per hari:
        Rp{{ number_format($booking->price_per_day, 2, ',', '.') }}
    </p>

    <hr>

    <!-- Informasi penyewa -->
    <h3>Informasi Penyewa</h3>

    <p>Nama: {{ $booking->user->name }}</p>
    <p>Email: {{ $booking->user->email }}</p>
    <p>WhatsApp: {{ $booking->user->phone }}</p>

    <hr>

    <!-- Jadwal rental -->
    <h3>Jadwal Rental</h3>

    <p>
        Tanggal Pengambilan:
        {{ $booking->start_at->format('d/m/Y H:i') }} WIB
    </p>

    <p>
        Tanggal Pengembalian:
        {{ $booking->end_at->format('d/m/Y H:i') }} WIB
    </p>

    <p>Durasi: {{ $booking->duration_days }} hari</p>

    <hr>

    <!-- Rincian pembayaran -->
    <h3>Rincian Pembayaran</h3>

    <table cellpadding="8">
        <tr>
            <td>Harga per hari</td>
            <td>
                Rp{{ number_format($booking->price_per_day, 2, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Durasi Rental</td>
            <td>{{ $booking->duration_days }} hari</td>
        </tr>

        <tr>
            <td>Subtotal</td>
            <td>
                Rp{{ number_format($booking->subtotal, 2, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Diskon</td>
            <td>
                Rp{{ number_format($booking->discount, 2, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td><strong>Total Pembayaran</strong></td>
            <td>
                <strong>
                    Rp{{ number_format($booking->total_price, 2, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

    <hr>

    <!-- Informasi reservasi -->
    @if ($booking->status === 'pending_payment')

        @if ($isExpired)

            <p style="color: red;">
                Reservasi telah kedaluwarsa.
                Silakan lakukan booking ulang.
            </p>

            <a href="{{ route('motorcycles.index') }}">
                Booking Ulang
            </a>

        @else

            <p>
                Batas Waktu Pembayaran:
                <strong>
                    {{ $booking->reserved_until->format('d/m/Y H:i:s') }}
                    WIB
                </strong>
            </p>

            <p>
                Sisa Waktu:
                <strong id="countdown">--:--</strong>
            </p>

            <p id="reservation-message">
                Selesaikan pembayaran sebelum reservasi kedaluwarsa.
            </p>

            <button type="button" disabled>
                Lanjut Pembayaran
            </button>

            <p>Fitur pembayaran akan segera tersedia.</p>

        @endif

    @endif

    <br>

    <a href="{{ route('motorcycles.index') }}">
        Kembali ke Katalog Motor
    </a>

    @if ($booking->status === 'pending_payment' && !$isExpired)

        <script>

            const reservedUntil = @json($booking->reserved_until->timestamp * 1000);

            const serverTime = @json(now()->timestamp * 1000);

            const pageStart = performance.now();

            const countdown = document.getElementById('countdown');

            const reservationMessage =
                document.getElementById('reservation-message');

            function updateCountdown() {

                const currentTime =
                    serverTime + (performance.now() - pageStart);

                const remaining = reservedUntil - currentTime;

                if (remaining <= 0) {

                    countdown.textContent = '00:00';

                    reservationMessage.textContent =
                        'Reservasi telah kedaluwarsa.';

                    reservationMessage.style.color = 'red';

                    return false;
                }

                const totalSeconds = Math.ceil(remaining / 1000);

                const minutes = Math.floor(totalSeconds / 60);

                const seconds = totalSeconds % 60;

                countdown.textContent =
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');

                return true;
            }

            if (updateCountdown()) {

                const timer = setInterval(function () {

                    if (!updateCountdown()) {
                        clearInterval(timer);
                    }

                }, 1000);

            }

        </script>

    @endif

</body>
</html>