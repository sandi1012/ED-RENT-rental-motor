<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class BookingController extends Controller
{
    // ========================================
    // MENAMPILKAN FORM BOOKING
    // ========================================

    public function create(
        Request $request,
        Motorcycle $motorcycle
    ) {
        abort_unless($motorcycle->status === 'active', 404);

        // Memeriksa kelengkapan profil
        if (!$request->user()->hasCompleteProfile()) {
            return redirect()
                ->route('profile.edit')
                ->with(
                    'warning',
                    'Lengkapi profil sebelum melakukan booking.'
                );
        }

        $motorcycle->load(['category', 'brand']);

        $minimumStart = now()->addDay()->ceilMinute();

        $defaultStart = $minimumStart->copy()->addMinutes(5);

        $maxDuration = BookingService::MAX_DURATION_DAYS;

        return view('bookings.create', compact(
            'motorcycle',
            'minimumStart',
            'defaultStart',
            'maxDuration'
        ));
    }


    // ========================================
    // MENYIMPAN BOOKING
    // ========================================

    public function store(
        Request $request,
        Motorcycle $motorcycle,
        BookingService $bookingService
    ) {
        $user = $request->user();

        // Memeriksa kelengkapan profil
        if (!$user->hasCompleteProfile()) {
            return redirect()
                ->route('profile.edit')
                ->with(
                    'warning',
                    'Lengkapi profil sebelum melakukan booking.'
                );
        }

        // Validasi input
        $validated = $request->validate([
            'start_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
            ],

            'duration_days' => [
                'required',
                'integer',
                'min:1',
                'max:' . BookingService::MAX_DURATION_DAYS,
            ],
        ]);

        $startAt = Carbon::createFromFormat(
            '!Y-m-d\TH:i',
            $validated['start_at'],
            config('app.timezone')
        );

        $durationDays = (int) $validated['duration_days'];

        // Menyimpan booking dalam transaction
        $booking = DB::transaction(function () use (
            $motorcycle,
            $bookingService,
            $user,
            $startAt,
            $durationDays
        ) {

            // Mengunci data motor
            $lockedMotorcycle = Motorcycle::query()
                ->lockForUpdate()
                ->findOrFail($motorcycle->id);

            // Memeriksa status motor
            if ($lockedMotorcycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'booking' => 'Motor sedang tidak tersedia.',
                ]);
            }

            // Memeriksa minimal waktu pemesanan
            if ($startAt->lessThan(now()->addDay())) {
                throw ValidationException::withMessages([
                    'start_at' => 'Pemesanan minimal 24 jam sebelum pengambilan.',
                ]);
            }

            // Menghitung tanggal dan harga
            try {
                $endAt = $bookingService->calculateEndAt(
                    $startAt,
                    $durationDays
                );

                $prices = $bookingService->calculatePrice(
                    $lockedMotorcycle,
                    $durationDays
                );

            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages([
                    'duration_days' => $exception->getMessage(),
                ]);
            }

            // Memeriksa ketersediaan motor
            if (!$bookingService->isAvailable(
                $lockedMotorcycle,
                $startAt,
                $endAt
            )) {
                throw ValidationException::withMessages([
                    'booking' => 'Motor tidak tersedia pada jadwal yang dipilih.',
                ]);
            }

            // Menyimpan booking ke database
            return Booking::create([
                'user_id' => $user->id,
                'motorcycle_id' => $lockedMotorcycle->id,
                'booking_code' => 'EDR-' . Str::ulid(),
                'start_at' => $startAt,
                'end_at' => $endAt,
                'duration_days' => $durationDays,
                'price_per_day' => $prices['price_per_day'],
                'subtotal' => $prices['subtotal'],
                'discount' => $prices['discount'],
                'total_price' => $prices['total_price'],
                'status' => 'pending_payment',
                'reserved_until' => now()->addMinutes(15),
            ]);

        }, 3);

        // Mengarahkan customer ke ringkasan booking
        return redirect()
            ->route('bookings.show', $booking->id)
            ->with('success', 'Booking berhasil dibuat.');
    }


    // ========================================
    // MENAMPILKAN RINGKASAN BOOKING
    // ========================================

    public function show(
        Request $request,
        Booking $booking
    ) {
        // Memastikan booking milik customer yang login
        abort_unless(
            $booking->user_id === $request->user()->id,
            403
        );

        // Mengambil informasi booking
        $booking->load([
            'user',
            'motorcycle.brand',
            'motorcycle.category',
        ]);

        // Memeriksa apakah reservasi sudah kedaluwarsa
        $isExpired = $booking->status === 'pending_payment'
            && (
                $booking->reserved_until === null
                || $booking->reserved_until->lessThanOrEqualTo(now())
            );

        // Menampilkan halaman ringkasan
        return view('bookings.show', compact(
            'booking',
            'isExpired'
        ));
    }
}