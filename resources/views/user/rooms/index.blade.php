@extends('layouts.user')

@section('content')
    <h2 class="mb-4">Daftar Kamar Tersedia</h2>

    <div class="row">
        @forelse($rooms as $room)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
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
            </div>
        @empty
            <p class="text-muted">Tidak ada kamar tersedia saat ini.</p>
        @endforelse
    </div>
@endsection
