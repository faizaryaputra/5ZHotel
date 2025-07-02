<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * Menampilkan daftar semua tamu.
     */
    public function index()
    {
        $guests = Guest::all();
        return view('admin.guests.index', compact('guests'));
    }

    /**
     * Menampilkan form tambah tamu.
     */
    public function create()
    {
        return view('admin.guests.create');
    }

    /**
     * Menyimpan data tamu baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email',
            'phone' => 'required|string|max:20',
        ]);

        Guest::create($validated);
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit tamu.
     */
    public function edit($id)
    {
        $guest = Guest::findOrFail($id);
        return view('admin.guests.edit', compact('guest'));
    }

    /**
     * Memperbarui data tamu.
     */
    public function update(Request $request, $id)
    {
        $guest = Guest::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone' => 'required|string|max:20',
        ]);

        $guest->update($validated);
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil diperbarui.');
    }

    /**
     * Menghapus data tamu.
     */
    public function destroy($id)
    {
        Guest::destroy($id);
        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil dihapus.');
    }
}
