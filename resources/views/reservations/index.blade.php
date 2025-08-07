@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>My Reservations</h4>
                        <a href="{{ route('reservations.create') }}" class="btn btn-primary">New Reservation</a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Expires At</th>
                                    <th>Created</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($reservations as $reservation)
                                    <tr>
                                        <td>
                                            <strong>{{ $reservation->book->title }}</strong><br>
                                            <small class="text-muted">by {{ $reservation->book->author }}</small>
                                        </td>
                                        <td>{{ $reservation->quantity }}</td>
                                        <td>
                                            {{ $reservation->status }}
                                            @if($reservation->isPending() && $reservation->isExpired())
                                                <br><small class="text-danger">Expired</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reservation->expires_at)
                                                {{ $reservation->expires_at }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $reservation->created_at }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No reservations found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $reservations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
