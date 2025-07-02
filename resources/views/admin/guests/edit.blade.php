@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Edit Guest</h2>

        <form action="{{ route('admin.guests.update', $guest->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" id="name"
                       value="{{ old('name', $guest->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email"
                       value="{{ old('email', $guest->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">No. Telepon</label>
                <input type="text" name="phone" class="form-control" id="phone"
                       value="{{ old('phone', $guest->phone) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
