<?php

declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

final class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\CancelExpiredReservations::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Run every thirty minutes to check for expired reservations
        $schedule->command('reservations:cancel-expired')
            ->everyThirtyMinutes()
            ->withoutOverlapping()
            ->runInBackground();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
