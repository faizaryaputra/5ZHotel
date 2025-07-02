@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Pembayaran</h2>

    <form action="{{ route('admin.payments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="booking_id" class="form-label">Booking</label>
            <select name="booking_id" class="form-select" required>
                <option value="">Pilih Booking</option>
                @foreach($bookings as $booking)
                    <option value="{{ $booking->id }}">{{ $booking->booking_code }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="method" class="form-label">Metode Pembayaran</label>
            <select name="method" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="credit_card">Credit Card</option>
                <option value="debit">Debit</option>
                <option value="voucher">Voucher</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Jumlah</label>
            <input type="number" name="amount" class="form-control" required min="0">
        </div>

        <div class="mb-3">
            <label for="payment_date" class="form-label">Tanggal Pembayaran</label>
            <input type="date" name="payment_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
