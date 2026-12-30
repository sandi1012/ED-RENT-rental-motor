<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Motor - ED-RENT</title>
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

    <h2>Booking Motor</h2>

    <!-- Pesan berhasil -->
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <!-- Pesan error -->
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3>{{ $motorcycle->name }}</h3>

    @if ($motorcycle->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($motorcycle->image))
        <img src="{{ asset('storage/' . $motorcycle->image) }}"
             alt="{{ $motorcycle->name }}"
             width="250">
    @else
        <p>Belum ada foto motor.</p>
    @endif

    <p>Merek: {{ $motorcycle->brand->name }}</p>
    <p>Kategori: {{ $motorcycle->category->name }}</p>

    <p>
        Harga: Rp{{ number_format($motorcycle->price_per_day, 2, ',', '.') }}
        / hari
    </p>

    <hr>

    <h3>Informasi Penyewa</h3>

    <p>Nama: {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>WhatsApp: {{ auth()->user()->phone }}</p>

    <a href="{{ route('profile.edit') }}">Ubah Profil</a>

    <hr>

    <h3>Jadwal Rental</h3>

    <p>Pemesanan minimal 24 jam sebelum pengambilan.</p>
    <p>Durasi satu hari rental adalah 24 jam.</p>

    <form id="booking-form"
          action="{{ route('bookings.store', $motorcycle->id) }}"
          method="POST">

        @csrf

        <div>
            <label for="start_at">
                Tanggal dan Jam Pengambilan (WIB)
            </label><br>

            <input type="datetime-local"
                   id="start_at"
                   name="start_at"
                   min="{{ $minimumStart->format('Y-m-d\TH:i') }}"
                   value="{{ old('start_at', $defaultStart->format('Y-m-d\TH:i')) }}"
                   required>
        </div>

        <br>

        <div>
            <label for="duration_days">
                Durasi Rental (Hari)
            </label><br>

            <input type="number"
                   id="duration_days"
                   name="duration_days"
                   min="1"
                   max="{{ $maxDuration }}"
                   step="1"
                   value="{{ old('duration_days', 1) }}"
                   required>
        </div>

        <br>

        <div>
            <label for="end_at">
                Tanggal dan Jam Pengembalian (WIB)
            </label><br>

            <input type="datetime-local"
                   id="end_at"
                   readonly>
        </div>

        <p id="calculation-error" style="color: red;"></p>

        <hr>

        <h3>Ringkasan Harga</h3>

        <p>
            Harga per hari:
            Rp{{ number_format($motorcycle->price_per_day, 2, ',', '.') }}
        </p>

        <p>
            Durasi: <span id="summary-duration">-</span>
        </p>

        <p>
            Subtotal: <span id="subtotal-price">-</span>
        </p>

        <p>Diskon: Rp0</p>

        <h3>
            Total: <span id="total-price">-</span>
        </h3>

        <p>
            Reservasi berlaku selama 15 menit
            setelah booking berhasil dibuat.
        </p>

        <button type="submit"
                id="submit-booking"
                disabled>
            Buat Booking
        </button>

        <a href="{{ route('motorcycles.show', $motorcycle->id) }}">
            Kembali ke Detail Motor
        </a>

    </form>

    <script>

        const pricePerDay = Number(@json($motorcycle->price_per_day));

        const bookingForm = document.getElementById('booking-form');
        const submitButton = document.getElementById('submit-booking');

        const startAt = document.getElementById('start_at');
        const durationDays = document.getElementById('duration_days');
        const endAt = document.getElementById('end_at');

        const summaryDuration = document.getElementById('summary-duration');
        const subtotalPrice = document.getElementById('subtotal-price');
        const totalPrice = document.getElementById('total-price');
        const calculationError = document.getElementById('calculation-error');

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            }).format(amount);
        }

        function resetSummary(message) {
            endAt.value = '';
            summaryDuration.textContent = '-';
            subtotalPrice.textContent = '-';
            totalPrice.textContent = '-';
            calculationError.textContent = message;

            submitButton.disabled = true;
        }

        function calculateBooking() {

            const duration = Number(durationDays.value);

            if (!startAt.checkValidity() ||
                !durationDays.checkValidity() ||
                !Number.isInteger(duration)) {

                resetSummary('Tanggal atau durasi rental tidak valid.');
                return false;
            }

            // Menghitung tanggal pengembalian
            const startDate = new Date(startAt.value + 'Z');

            if (Number.isNaN(startDate.getTime())) {
                resetSummary('Tanggal pengambilan tidak valid.');
                return false;
            }

            const endDate = new Date(
                startDate.getTime() + duration * 24 * 60 * 60 * 1000
            );

            // Menghitung harga
            const priceInCents = Math.round(pricePerDay * 100);
            const subtotalInCents = priceInCents * duration;

            if (subtotalInCents > 999999999999) {
                resetSummary('Total harga melebihi batas penyimpanan.');
                return false;
            }

            const subtotal = subtotalInCents / 100;
            const discount = 0;
            const total = subtotal - discount;

            // Menampilkan hasil
            endAt.value = endDate.toISOString().slice(0, 16);

            summaryDuration.textContent = duration + ' hari';
            subtotalPrice.textContent = formatRupiah(subtotal);
            totalPrice.textContent = formatRupiah(total);
            calculationError.textContent = '';

            submitButton.disabled = false;

            return true;
        }

        startAt.addEventListener('input', calculateBooking);
        durationDays.addEventListener('input', calculateBooking);

        // Mencegah klik tombol berulang
        bookingForm.addEventListener('submit', function (event) {

            if (!calculateBooking()) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Memproses Booking...';

        });

        calculateBooking();

    </script>

</body>
</html>