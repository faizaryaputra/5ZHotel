@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Booking</h2>

    <form action="{{ route('admin.bookings.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="guest_id" class="form-label">Tamu</label>
            <select name="guest_id" id="guest_id" class="form-select" required>
                <option value="">-- Pilih Tamu --</option>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                        {{ $guest->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="room_id" class="form-label">Kamar</label>
            <select name="room_id" id="room_id" class="form-select" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                        {{ $room->room_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="check_in_date" class="form-label">Tanggal Check-In</label>
            <input type="date" name="check_in_date" id="check_in_date" class="form-control" value="{{ old('check_in_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="check_out_date" class="form-label">Tanggal Check-Out</label>
            <input type="date" name="check_out_date" id="check_out_date" class="form-control" value="{{ old('check_out_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="booking_code" class="form-label">Kode Booking</label>
            <input type="text" name="booking_code" id="booking_code" class="form-control" value="{{ old('booking_code') }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="booked" {{ old('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                <option value="checked_in" {{ old('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="payment_status" class="form-label">Status Pembayaran</label>
            <select name="payment_status" id="payment_status" class="form-select" required>
                <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                <option value="pending" {{ old('payment_status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="payment_method_id" class="form-label">Metode Pembayaran</label>
            <select name="payment_method_id" id="payment_method_id" class="form-select">
                <option value="">-- Pilih Metode Pembayaran --</option>
                @foreach($paymentMethods as $method)
                    <option value="{{ $method->id }}" {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                        {{ $method->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
