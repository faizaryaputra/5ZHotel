<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index()
    {
        $payments = Payment::with('booking')->get();
        return view('admin.payments.index', compact('payments'));
    }

    // Form tambah pembayaran
    public function create()
    {
        $bookings = Booking::all();
        return view('admin.payments.create', compact('bookings'));
    }

    // Simpan data pembayaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'method'       => 'required|in:cash,credit_card,debit,voucher',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        Payment::create($validated);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    // Detail pembayaran
    public function show($id)
    {
        $payment = Payment::with('booking')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    // Form edit pembayaran
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $bookings = Booking::all();
        return view('admin.payments.edit', compact('payment', 'bookings'));
    }

    // Update data pembayaran
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'method'       => 'required|in:cash,credit_card,debit,voucher',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $payment->update($validated);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    // Hapus pembayaran
    public function destroy($id)
    {
        Payment::destroy($id);
        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
    // PaymentController
public function showUploadForm($id)
{
    $booking = Booking::findOrFail($id);
    return view('admin.payments.upload', compact('booking'));
}

public function uploadProof(Request $request, $id)
{
    $request->validate([
        'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $booking = Booking::findOrFail($id);
    $filename = time() . '.' . $request->proof->extension();
    $request->proof->move(public_path('bukti-transfer'), $filename);

    // Simpan nama file di kolom tambahan atau di tabel payment
    $booking->update([
        'payment_status' => 'pending',
    ]);

    // Simpan detail payment di tabel `payments`
    Payment::create([
        'booking_id' => $booking->id,
        'method' => 'manual_transfer',
        'amount' => $booking->room->price,
        'payment_date' => now(),
        'proof' => $filename
    ]);

    return redirect()->route('admin.bookings.index')->with('success', 'Bukti pembayaran dikirim. Menunggu verifikasi.');
}

}
