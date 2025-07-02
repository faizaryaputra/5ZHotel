@extends('layouts.user')

@section('content')
    <h2 class="mb-4">Konfirmasi Pemesanan</h2>

    <div class="card">
        <div class="card-body">
            @if(isset($room) && isset($guest) && isset($booking))
                <h5 class="card-title">
                    Kamar No. {{ $room->room_number }} - {{ ucfirst($room->type) }}
                </h5>

                <p class="card-text">
                    <strong>Nama:</strong> {{ $guest->name }}<br>
                    <strong>Email:</strong> {{ $guest->email }}<br>
                    <strong>Telepon:</strong> {{ $guest->phone }}<br>
                    <strong>Check-in:</strong> {{ $booking->check_in_date }}<br>
                    <strong>Check-out:</strong> {{ $booking->check_out_date }}<br>
                    <strong>Total Pembayaran:</strong> Rp{{ number_format($booking->total_amount, 0, ',', '.') }}<br>
                    <strong>Status Booking:</strong> 
                        <span class="badge bg-info text-dark">{{ ucfirst($booking->status) }}</span><br>
                    <strong>Status Pembayaran:</strong> 
                        <span class="badge bg-{{ $booking->payment_status === 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                </p>

                @if($booking->payment_status !== 'paid')
    <h5 class="mt-4">Instruksi Pembayaran</h5>
    <p>Silakan transfer ke rekening berikut:</p>
    <ul>
        <li><strong>Bank:</strong> BCA</li>
        <li><strong>Nama:</strong> Hotel Senang Hati</li>
        <li><strong>No. Rekening:</strong> 1234567890</li>
    </ul>

    <p class="text-danger">
        Setelah transfer, booking Anda akan diproses secara manual oleh admin.
    </p>
@endif
            @else
                <p class="text-danger">Data pemesanan tidak ditemukan.</p>
            @endif

            <a href="{{ route('user.home') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
        </div>
    </div>
@endsection
