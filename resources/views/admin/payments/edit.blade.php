@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Pembayaran</h2>

    <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="booking_id" class="form-label">Booking</label>
            <select name="booking_id" class="form-select" required>
                @foreach($bookings as $booking)
                    <option value="{{ $booking->id }}" {{ $booking->id == $payment->booking_id ? 'selected' : '' }}>
                        {{ $booking->booking_code }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="method" class="form-label">Metode</label>
            <select name="method" class="form-select" required>
                <option value="cash" {{ $payment->method == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="credit_card" {{ $payment->method == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                <option value="debit" {{ $payment->method == 'debit' ? 'selected' : '' }}>Debit</option>
                <option value="voucher" {{ $payment->method == 'voucher' ? 'selected' : '' }}>Voucher</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Jumlah</label>
            <input type="number" name="amount" class="form-control" value="{{ $payment->amount }}" required>
        </div>

        <div class="mb-3">
            <label for="payment_date" class="form-label">Tanggal Pembayaran</label>
            <input type="date" name="payment_date" class="form-control" value="{{ $payment->payment_date }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
