<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hotel Senang Hati</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('user.home') }}">
    <img src="{{ asset('images/logo_hotel.jpg') }}" alt="Logo Hotel" style="height: 40px;" class="me-2">
    Hotel Senang Hati
</a>
        <div>
            <a class="btn btn-light me-2" href="{{ route('user.rooms.index') }}">Kamar</a>
            <a class="btn btn-warning" href="{{ route('user.bookings.last') }}">Lihat Booking Saya</a>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

</body>
</html>
