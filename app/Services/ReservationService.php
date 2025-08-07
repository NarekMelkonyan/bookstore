<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ReservationStatusEnum;
use App\Events\ReservationCancelled;
use App\Models\Book;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class ReservationService
{
    public function createReservation(User $user, int $bookId, int $quantity): Reservation
    {
        return DB::transaction(function () use ($user, $bookId, $quantity) {
            // Lock the book row to prevent race conditions
            $book = Book::lockForUpdate()->findOrFail($bookId);

            // Check if user already has an active reservation for this book
            if ($user->hasActiveReservationForBook($bookId)) {
                throw new Exception('You already have an active reservation for this book.');
            }

            // Calculate available stock (considering pending reservations)
            $reservedQuantity = Reservation::where('book_id', $bookId)
                ->where('status', ReservationStatusEnum::PENDING->value)
                ->sum('quantity');

            $availableStock = $book->stock_quantity - $reservedQuantity;

            if ($availableStock < $quantity) {
                throw new Exception("Insufficient stock. Available: {$availableStock}");
            }

            // Create the reservation
            $reservation = Reservation::create([
                'user_id' => $user->id,
                'book_id' => $bookId,
                'quantity' => $quantity,
                'status' => ReservationStatusEnum::PENDING->value,
                'expires_at' => Carbon::now()->addMinutes(30),
            ]);

            // Dispatch the event
            event(new ReservationCancelled($reservation));

            return $reservation;
        });
    }

    public function confirmReservation(int $reservationId): bool
    {
        $reservation = Reservation::find($reservationId);

        if (! $reservation) {
            return false;
        }
        if ($reservation->status !== ReservationStatusEnum::PENDING->value) {
            throw new Exception('Only pending reservations can be confirmed.');
        }
        if ($reservation->isExpired()) {
            throw new Exception('This reservation has expired.');
        }

        return DB::transaction(function () use ($reservation) {
            $book = Book::lockForUpdate()->findOrFail($reservation->book_id);

            // Reduce actual stock
            if ($book->stock_quantity < $reservation->quantity) {
                throw new Exception('Insufficient stock to confirm reservation.');
            }

            $book->decrement('stock_quantity', $reservation->quantity);
            $reservation->update(['status' => ReservationStatusEnum::CONFIRMED->value]);

            return true;
        });
    }

    public function cancelReservation(int $reservationId): bool
    {
        $reservation = Reservation::find($reservationId);

        if (! $reservation) {
            return false;
        }

        if ($reservation->status !== ReservationStatusEnum::PENDING->value) {
            throw new Exception('Only pending reservations can be cancelled.');
        }

        $reservation->update(['status' => ReservationStatusEnum::CANCELLED->value]);

        return true;
    }

    /**
     * Cancel reservations that have been pending for more than 30 minutes
     */
    public function cancelExpiredReservations(): int
    {
        $expirationTime = Carbon::now()->subMinutes(30);

        // Find all pending reservations older than 30 minutes
        $expiredReservations = Reservation::query()
            ->where('status', ReservationStatusEnum::PENDING->value)
            ->where('created_at', '<=', $expirationTime)
            ->get();

        $cancelledCount = 0;

        DB::transaction(function () use ($expiredReservations, &$cancelledCount) {
            foreach ($expiredReservations as $reservation) {
                try {
                    // Update reservation status
                    $reservation->update([
                        'status' => ReservationStatusEnum::CANCELLED->value,
                        'cancelled_at' => Carbon::now(),
                        'cancellation_reason' => 'Automatically cancelled - expired after 30 minutes',
                    ]);

                    // Restore book availability if you're tracking inventory
                    if ($reservation->book) {
                        $reservation->book->increment('stock_quantity');
                    }

                    // Fire event for notifications
                    event(new ReservationCancelled($reservation));

                    $cancelledCount++;

                    Log::info('Automatically cancelled expired reservation', [
                        'reservation_id' => $reservation->id,
                        'user_id' => $reservation->user_id,
                        'book_id' => $reservation->book_id,
                        'created_at' => $reservation->created_at,
                        'expired_at' => Carbon::now(),
                    ]);

                } catch (Exception $e) {
                    Log::error("Failed to cancel expired reservation {$reservation->id}: ".$e->getMessage());
                }
            }
        });

        return $cancelledCount;
    }

    /**
     * Cancel a specific expired reservation
     */
    public function cancelSpecificExpiredReservation(Reservation $reservation): bool
    {
        if (! $this->isReservationExpired($reservation)) {
            return false;
        }

        try {
            DB::transaction(function () use ($reservation) {
                $reservation->update([
                    'status' => ReservationStatusEnum::CANCELLED,
                    'cancelled_at' => Carbon::now(),
                    'cancellation_reason' => 'Automatically cancelled - expired after 30 minutes',
                ]);

                // Restore book availability
                if ($reservation->book) {
                    $reservation->book->increment('stock_quantity');
                }

                event(new ReservationCancelled($reservation, 'expired'));
            });

            return true;
        } catch (Exception $e) {
            Log::error("Failed to cancel specific expired reservation {$reservation->id}: ".$e->getMessage());

            return false;
        }
    }

    private function isReservationExpired(Reservation $reservation): bool
    {
        if ($reservation->status !== ReservationStatusEnum::PENDING->value) {
            return false;
        }

        return $reservation->created_at->addMinutes(30)->isPast();
    }
}
