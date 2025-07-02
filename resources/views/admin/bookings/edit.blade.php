@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Booking</h2>

    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        {{-- Tamu --}}
        <div class="mb-3">
            <label for="guest_id" class="form-label">Tamu</label>
            <select name="guest_id" id="guest_id" class="form-select" required>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}" {{ $guest->id == old('guest_id', $booking->guest_id) ? 'selected' : '' }}>
                        {{ $guest->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Kamar --}}
        <div class="mb-3">
            <label for="room_id" class="form-label">Kamar</label>
            <select name="room_id" id="room_id" class="form-select" required>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ $room->id == old('room_id', $booking->room_id) ? 'selected' : '' }}>
                        {{ $room->room_number }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal Check-in --}}
        <div class="mb-3">
            <label for="check_in_date" class="form-label">Check-in</label>
            <input type="date" name="check_in_date" id="check_in_date" class="form-control"
                   value="{{ old('check_in_date', $booking->check_in_date) }}" required>
        </div>

        {{-- Tanggal Check-out --}}
        <div class="mb-3">
            <label for="check_out_date" class="form-label">Check-out</label>
            <input type="date" name="check_out_date" id="check_out_date" class="form-control"
                   value="{{ old('check_out_date', $booking->check_out_date) }}" required>
        </div>

        {{-- Kode Booking --}}
        <div class="mb-3">
            <label for="booking_code" class="form-label">Kode Booking</label>
            <input type="text" name="booking_code" id="booking_code" class="form-control"
                   value="{{ old('booking_code', $booking->booking_code) }}" required>
        </div>

        {{-- Status Booking --}}
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="booked" {{ old('status', $booking->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        {{-- Status Pembayaran --}}
        <div class="mb-3">
            <label for="payment_status" class="form-label">Status Pembayaran</label>
            <select name="payment_status" id="payment_status" class="form-select" required>
                <option value="unpaid" {{ old('payment_status', $booking->payment_status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="pending" {{ old('payment_status', $booking->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ old('payment_status', $booking->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
