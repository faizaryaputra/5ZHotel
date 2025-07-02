<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create($roomId)
    {
        $selectedRoom = Room::findOrFail($roomId);
        return view('user.bookings.create', compact('selectedRoom'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:guests,email',
            'phone'           => 'required|string|max:20',
            'room_id'         => 'required|exists:rooms,id',
            'check_in_date'   => 'required|date',
            'check_out_date'  => 'required|date|after:check_in_date',
        ]);

        $guest = Guest::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        $booking = Booking::create([
            'guest_id'        => $guest->id,
            'room_id'         => $validated['room_id'],
            'check_in_date'   => $validated['check_in_date'],
            'check_out_date'  => $validated['check_out_date'],
            'booking_code'    => strtoupper(Str::random(8)),
            'status'          => 'booked',
        ]);

        // Hitung total harga kamar berdasarkan jumlah malam
        $room = Room::findOrFail($validated['room_id']);
        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = $checkOut->diffInDays($checkIn);
        $totalAmount = $nights * $room->price;

        // Simpan total ke dalam booking
        $booking->total_amount = $totalAmount;
        $booking->save();

        // Simpan data pembayaran otomatis
        Payment::create([
            'booking_id'   => $booking->id,
            'method'       => 'cash', // atau 'manual_transfer' tergantung logika
            'amount'       => $totalAmount,
            'payment_date' => now(),
            'proof'        => null, // default null
        ]);
        session()->put('last_booking_id', $booking->id);
        return redirect()->route('user.bookings.confirm', $booking->id);
    }

    public function confirm($id)
{
    $booking = Booking::findOrFail($id);
    $guest = Guest::findOrFail($booking->guest_id);
    $room = Room::findOrFail($booking->room_id);

    $checkIn = \Carbon\Carbon::parse($booking->check_in_date);
    $checkOut = \Carbon\Carbon::parse($booking->check_out_date);
    $nights = $checkOut->diffInDays($checkIn);

    // Hitung total
    $totalAmount = $nights * $room->price;
    $booking->total_amount = $totalAmount;
    $booking->save();

    return view('user.bookings.confirm', compact('booking', 'guest', 'room', 'totalAmount'));
}
public function last()
{
    $bookingId = session('last_booking_id');

    if (!$bookingId) {
        return redirect()->route('user.home')->with('error', 'Tidak ada data booking yang ditemukan.');
    }

    return redirect()->route('user.bookings.confirm', $bookingId);
}

}
