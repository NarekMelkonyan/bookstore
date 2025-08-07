@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Admin Dashboard</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Book</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentReservations as $reservation)
                                    <tr>
                                        <td>{{ $reservation->id }}</td>
                                        <td>{{ $reservation->user->name }}</td>
                                        <td>{{ $reservation->book->title }}</td>
                                        <td>{{ $reservation->quantity }}</td>
                                        <td>
                                            {{ $reservation->status }}
                                        </td>
                                        <td>{{ $reservation->created_at }}</td>
                                        <td>
                                            @if($reservation->status === \App\Enums\ReservationStatusEnum::PENDING->value)
                                            <a href="{{ route('admin.reservations.cancel', $reservation->id) }}"
                                               class="btn btn-sm btn-secondary">Cancel</a>

                                            <a href="{{ route('admin.reservations.confirm', $reservation->id) }}"
                                               class="btn btn-sm btn-success">Confirm</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
