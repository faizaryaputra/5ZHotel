@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Data Booking</h2>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary mb-3">Tambah Booking</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Kode Booking</th>
                <th>Status</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->guest->name ?? '-' }}</td>
                    <td>{{ $booking->room->room_number ?? '-' }}</td>
                    <td>{{ $booking->check_in_date }}</td>
                    <td>{{ $booking->check_out_date }}</td>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ ucfirst($booking->status) }}</td>
                    <td>
                        {{-- Form ubah status pembayaran --}}
                        <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="payment_status" onchange="this.form.submit()" class="form-select form-select-sm">
                                <option value="unpaid" {{ $booking->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="pending" {{ $booking->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada data booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
