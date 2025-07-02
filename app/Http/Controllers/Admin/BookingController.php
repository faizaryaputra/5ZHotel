<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room', 'paymentMethod'])->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        $rooms = Room::all();
        $paymentMethods = PaymentMethod::all();
        return view('admin.bookings.create', compact('guests', 'rooms', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id'          => 'required|exists:guests,id',
            'room_id'           => 'required|exists:rooms,id',
            'check_in_date'     => 'required|date',
            'check_out_date'    => 'required|date|after:check_in_date',
            'booking_code'      => 'required|unique:bookings,booking_code',
            'status'            => 'required|in:booked,checked_in,cancelled',
            'payment_status'    => 'required|in:paid,unpaid,pending',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
        ]);

        Booking::create($validated);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $guests = Guest::all();
        $rooms = Room::all();
        $paymentMethods = PaymentMethod::all();
        return view('admin.bookings.edit', compact('booking', 'guests', 'rooms', 'paymentMethods'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'guest_id'          => 'required|exists:guests,id',
            'room_id'           => 'required|exists:rooms,id',
            'check_in_date'     => 'required|date',
            'check_out_date'    => 'required|date|after:check_in_date',
            'booking_code'      => 'required|unique:bookings,booking_code,' . $id,
            'status'            => 'required|in:booked,checked_in,cancelled',
            'payment_status'    => 'required|in:paid,unpaid,pending',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus.');
    }

    // Khusus update status pembayaran
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:paid,unpaid,pending',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->payment_status = $request->payment_status;
        $booking->save();

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
