<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ReservationService;
use Illuminate\Console\Command;

final class CancelExpiredReservations extends Command
{
    protected $signature = 'reservations:cancel-expired';

    protected $description = 'Cancel expired reservations and restore inventory';

    public function __construct(private ReservationService $reservationService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $cancelledCount = $this->reservationService->cancelExpiredReservations();

        $this->info("Cancelled {$cancelledCount} expired reservations.");

        return 0;
    }
}
