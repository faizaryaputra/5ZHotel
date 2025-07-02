<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Tampilkan semua data kamar.
     */
    public function index()
    {
        $rooms = Room::all();
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Tampilkan form tambah kamar.
     */
    public function create()
    {
        return view('admin.rooms.create');
    }

    /**
     * Simpan data kamar baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|unique:rooms',
            'type'        => 'required|string',
            'price'       => 'required|numeric',
            'capacity'    => 'required|integer|min:1',
        ]);

        Room::create($validated);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kamar.
     */
    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('admin.rooms.edit', compact('room'));
    }

    /**
     * Update data kamar.
     */
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'room_number' => 'required|string|unique:rooms,room_number,' . $room->id,
            'type'        => 'required|string',
            'price'       => 'required|numeric',
            'capacity'    => 'required|integer|min:1',
        ]);

        $room->update($validated);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    /**
     * Hapus data kamar.
     */
    public function destroy($id)
    {
        Room::destroy($id);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
