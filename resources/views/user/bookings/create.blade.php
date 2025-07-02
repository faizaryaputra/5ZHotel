@extends('layouts.user')

@section('content')
    <h2 class="mb-4">Formulir Pemesanan Kamar</h2>

    <form action="{{ route('user.bookings.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf

        <input type="hidden" name="room_id" value="{{ $selectedRoom->id }}">

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">No. Telepon</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="check_in_date" class="form-label">Tanggal Check-in</label>
            <input type="date" name="check_in_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="check_out_date" class="form-label">Tanggal Check-out</label>
            <input type="date" name="check_out_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Lanjut ke Konfirmasi</button>
    </form>
@endsection
