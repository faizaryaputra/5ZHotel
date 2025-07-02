@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Detail Pembayaran</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Booking:</strong> {{ $payment->booking->booking_code }}</p>
            <p><strong>Metode:</strong> {{ ucfirst($payment->method) }}</p>
            <p><strong>Jumlah:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
            <p><strong>Tanggal:</strong> {{ $payment->payment_date }}</p>
        </div>
    </div>

    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
