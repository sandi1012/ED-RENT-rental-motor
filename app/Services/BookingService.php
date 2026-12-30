<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Motorcycle;
use Carbon\CarbonInterface;
use InvalidArgumentException;

class BookingService
{
    public const MAX_DURATION_DAYS = 365;

    private function validateDuration(int $durationDays): void
    {
        if ($durationDays < 1 || $durationDays > self::MAX_DURATION_DAYS) {
            throw new InvalidArgumentException(
                'Durasi rental harus antara 1 sampai 365 hari.'
            );
        }
    }

    public function calculateEndAt(
        CarbonInterface $startAt,
        int $durationDays
    ): CarbonInterface {
        $this->validateDuration($durationDays);

        return $startAt->copy()->addDays($durationDays);
    }

    public function calculatePrice(
        Motorcycle $motorcycle,
        int $durationDays
    ): array {
        $this->validateDuration($durationDays);

        $priceInCents = (int) round(
            (float) $motorcycle->price_per_day * 100
        );

        $subtotalInCents = $priceInCents * $durationDays;
        $discountInCents = 0;
        $totalInCents = $subtotalInCents - $discountInCents;

        if ($subtotalInCents > 999999999999) {
            throw new InvalidArgumentException(
                'Total harga melebihi batas penyimpanan.'
            );
        }

        return [
            'price_per_day' => $this->formatMoney($priceInCents),
            'subtotal' => $this->formatMoney($subtotalInCents),
            'discount' => $this->formatMoney($discountInCents),
            'total_price' => $this->formatMoney($totalInCents),
        ];
    }

    private function formatMoney(int $amount): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($amount, 100),
            $amount % 100
        );
    }

    // Memeriksa ketersediaan motor
    public function isAvailable(
        Motorcycle $motorcycle,
        CarbonInterface $startAt,
        CarbonInterface $endAt
    ): bool {
        if ($endAt->lessThanOrEqualTo($startAt)) {
            throw new InvalidArgumentException(
                'Tanggal pengembalian harus setelah tanggal pengambilan.'
            );
        }

        if ($motorcycle->status !== 'active') {
            return false;
        }

        $now = now();

        // Memeriksa motor yang terlambat dikembalikan
        $hasOverdueBooking = Booking::query()
            ->where('motorcycle_id', $motorcycle->id)
            ->where('status', 'ongoing')
            ->where('end_at', '<=', $now)
            ->exists();

        if ($hasOverdueBooking) {
            return false;
        }

        // Memeriksa jadwal yang bertabrakan
        $hasConflict = Booking::query()
            ->where('motorcycle_id', $motorcycle->id)
            ->where('start_at', '<', $endAt)
            ->where('end_at', '>', $startAt)
            ->where(function ($query) use ($now) {
                $query
                    ->whereIn('status', [
                        'awaiting_pickup',
                        'ongoing'
                    ])
                    ->orWhere(function ($query) use ($now) {
                        $query
                            ->where('status', 'pending_payment')
                            ->where('reserved_until', '>', $now);
                    });
            })
            ->exists();

        return !$hasConflict;
    }
}