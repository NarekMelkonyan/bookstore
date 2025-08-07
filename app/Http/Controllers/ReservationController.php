<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CreateReservationRequest;
use App\Models\Book;
use App\Services\ReservationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService) {}

    public function index(): View
    {
        $reservations = auth()->user()->reservations()
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $books = Book::where('stock_quantity', '>', 0)->get();

        return view('reservations.create', compact('books'));
    }

    public function store(CreateReservationRequest $request): RedirectResponse
    {
        try {
            $this->reservationService->createReservation(
                auth()->user(),
                (int) $request->book_id,
                (int) $request->quantity
            );

            return redirect()->route('reservations.index')
                ->with('success', 'Reservation created successfully! You have 30 minutes to complete payment.');
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}
