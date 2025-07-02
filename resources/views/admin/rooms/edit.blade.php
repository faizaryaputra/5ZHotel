@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Edit Kamar</h2>

        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="room_number" class="form-label">Nomor Kamar</label>
                <input type="text" name="room_number" id="room_number" class="form-control"
                       value="{{ old('room_number', $room->room_number) }}" required>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Tipe</label>
                <input type="text" name="type" id="type" class="form-control"
                       value="{{ old('type', $room->type) }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control"
                       value="{{ old('price', $room->price) }}" required>
            </div>

            <div class="mb-3">
                <label for="capacity" class="form-label">Kapasitas</label>
                <input type="number" name="capacity" id="capacity" class="form-control"
                       value="{{ old('capacity', $room->capacity) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
