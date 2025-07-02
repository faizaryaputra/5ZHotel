@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Kamar</h2>

    <form action="{{ route('admin.rooms.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="room_number" class="form-label">Nomor Kamar</label>
            <input type="text" name="room_number" class="form-control" id="room_number" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Tipe</label>
            <input type="text" name="type" class="form-control" id="type" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" name="price" class="form-control" id="price" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Kapasitas</label>
            <input type="number" name="capacity" class="form-control" id="capacity" min="1" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
