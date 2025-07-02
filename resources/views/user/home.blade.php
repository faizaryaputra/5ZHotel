@extends('layouts.user')

@section('content')
    <div class="text-center mt-5">
        <!-- Teks sambutan -->
        <h1 class="mb-4">Selamat Datang di</h1>
        <img src="{{ asset('images/logo_hotel.jpg') }}" alt="Logo Hotel Senang Hati" style="height: 200px; margin-bottom: 20px;">
        <p class="lead">Pesan kamar hotel dengan mudah dan nyaman.</p>

        <!-- Tombol -->
        <a href="{{ route('user.rooms.index') }}" class="btn btn-primary btn-lg mt-3">Lihat Kamar</a>
    </div>
@endsection
