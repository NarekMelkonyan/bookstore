<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\ReservationStatusEnum;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

final class CancelExpiredReservationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        // Set job to fail if it can't be processed within 5 minutes
        $this->delay(now()->addMinutes(30));
    }

    /**
     * Execute the job.
     */
    public function handle(ReservationService $reservationService): void
    {
        // Refresh the reservation from database to get latest status
        $this->reservation->refresh();

        // Only cancel if still pending
        if ($this->reservation->status === ReservationStatusEnum::PENDING->value) {
            $cancelled = $reservationService->cancelSpecificExpiredReservation($this->reservation);

            if ($cancelled) {
                Log::info("Job successfully cancelled expired reservation {$this->reservation->id}");
            } else {
                Log::warning("Job failed to cancel reservation {$this->reservation->id}");
            }
        } else {
            Log::info("Reservation {$this->reservation->id} already processed, skipping cancellation");
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        Log::error("Failed to process reservation expiration job for reservation {$this->reservation->id}: ".$exception->getMessage());
    }
}
