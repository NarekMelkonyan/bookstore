<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class AdminReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService) {}

    public function confirm(int $reservationId): RedirectResponse
    {
        try {
            $this->reservationService->confirmReservation($reservationId);

            return back()->with('success', 'Reservation confirmed successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function cancel(int $reservationId): RedirectResponse
    {
        try {
            $this->reservationService->cancelReservation($reservationId);

            return back()->with('success', 'Reservation cancelled successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function dashboard(): View
    {
        $recentReservations = Reservation::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('recentReservations'));
    }
}
