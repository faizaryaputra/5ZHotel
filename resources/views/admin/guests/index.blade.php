@extends('layouts.app')

@section('content')
<h2>Guest List</h2>
<a href="{{ route('admin.guests.create') }}" class="btn btn-primary mb-2">Add Guest</a>
<table class="table table-bordered">
    <thead>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($guests as $guest)
        <tr>
            <td>{{ $guest->name }}</td>
            <td>{{ $guest->email }}</td>
            <td>{{ $guest->phone }}</td>
            <td>
                <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.guests.destroy', $guest) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
