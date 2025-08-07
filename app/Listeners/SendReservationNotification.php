<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\ReservationCancelled;
use App\Jobs\CancelExpiredReservationJob;
use Carbon\Carbon;

final class SendReservationNotification
{
    public function handle(ReservationCancelled $event): void
    {
        $reservation = $event->reservation;

        // Set expiration time
        $expirationTime = Carbon::now()->addMinutes(30);
        $reservation->update(['expires_at' => $expirationTime]);

        // Schedule a job to cancel this reservation after 30 minutes
        CancelExpiredReservationJob::dispatch($reservation)
            ->delay($expirationTime);
    }
}
