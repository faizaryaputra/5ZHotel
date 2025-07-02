<!DOCTYPE html>
<html>
<head>
    <title>Hotel Senang Hati</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Hotel Senang Hati</a>
            <div>
                <a class="btn btn-light me-2" href="{{ route('admin.guests.index') }}">Guests</a>
                <a class="btn btn-light me-2" href="{{ route('admin.rooms.index') }}">Rooms</a>
                <a class="btn btn-light me-2" href="{{ route('admin.bookings.index') }}">Bookings</a>
                <a class="btn btn-light" href="{{ route('admin.payments.index') }}">Payments</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    @push('scripts')
    <script>
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
    @endpush
</body>
</html>
