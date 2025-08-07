@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Create New Reservation</h4>
                    </div>

                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('reservations.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="book_id" class="form-label">Select Book</label>
                                <select class="form-select @error('book_id') is-invalid @enderror"
                                        id="book_id" name="book_id" required>
                                    <option value="">Choose a book...</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}"
                                                {{ old('book_id') == $book->id ? 'selected' : '' }}
                                                data-stock="{{ $book->stock_quantity }}"
                                                data-price="{{ $book->price }}">
                                            {{ $book->title }} by {{ $book->author }}
                                            (Available: {{ $book->stock_quantity }}, ${{ $book->price }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('book_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       id="quantity"
                                       name="quantity"
                                       value="{{ old('quantity', 1) }}"
                                       min="1"
                                       max="10"
                                       required>
                                @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Maximum 10 books per reservation</div>
                            </div>

                            <div class="mb-3" id="total-price" style="display: none;">
                                <div class="alert alert-info">
                                    <strong>Total Price: $<span id="price-amount">0.00</span></strong>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create Reservation</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bookSelect = document.getElementById('book_id');
            const quantityInput = document.getElementById('quantity');
            const totalPriceDiv = document.getElementById('total-price');
            const priceAmount = document.getElementById('price-amount');

            function updatePrice() {
                const selectedOption = bookSelect.options[bookSelect.selectedIndex];
                const quantity = parseInt(quantityInput.value) || 0;

                if (selectedOption.value && quantity > 0) {
                    const price = parseFloat(selectedOption.dataset.price) || 0;
                    const total = price * quantity;
                    priceAmount.textContent = total.toFixed(2);
                    totalPriceDiv.style.display = 'block';

                    // Update quantity max based on available stock
                    const stock = parseInt(selectedOption.dataset.stock) || 0;
                    quantityInput.max = Math.min(10, stock);
                } else {
                    totalPriceDiv.style.display = 'none';
                }
            }

            bookSelect.addEventListener('change', updatePrice);
            quantityInput.addEventListener('input', updatePrice);
        });
    </script>
@endsection
