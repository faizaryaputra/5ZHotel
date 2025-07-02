@extends('layouts.user')

@section('content')
    <h2>Detail Kamar</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Kamar No. {{ $room->room_number }}</h5>
            <p class="card-text">
                <strong>Tipe:</strong> {{ ucfirst($room->type) }}<br>
                <strong>Harga:</strong> Rp{{ number_format($room->price, 0, ',', '.') }} / malam<br>
                <strong>Kapasitas:</strong> {{ $room->capacity }} orang
            </p>
            <a href="{{ route('user.bookings.create', ['roomId' => $room->id]) }}" class="btn btn-success">Pesan Sekarang</a>
        </div>
    </div>
@endsection
