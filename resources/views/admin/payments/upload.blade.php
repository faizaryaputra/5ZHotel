@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Upload Bukti Pembayaran</h2>
    <p>Silakan transfer ke rekening: <strong>1234567890 (BCA - A/N Hotel Senang Hati)</strong></p>

    <form action="{{ route('admin.payments.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Bukti Transfer (jpg/png)</label>
            <input type="file" name="proof" class="form-control" required>
        </div>
        <button class="btn btn-success">Kirim Bukti</button>
    </form>
</div>
@endsection
