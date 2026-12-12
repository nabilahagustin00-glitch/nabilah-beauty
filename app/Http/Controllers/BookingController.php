<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // 1. Tampil semua data
    public function index()
    {
        $bookings = Booking::orderBy('tanggal_booking', 'asc')->get();
        return view('bookings.index', compact('bookings'));
    }

    // 2. Form tambah
    public function create()
    {
        return view('bookings.create');
    }

    // 3. Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_client' => 'required',
            'no_hp' => 'required',
            'jenis_makeup' => 'required',
            'tanggal_booking' => 'required|date',
            'jam' => 'required',
            'lokasi' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
        ]);

        Booking::create($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditambah!');
    }

    // 4. Form edit
    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    // 5. Simpan hasil edit
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'nama_client' => 'required',
            'no_hp' => 'required',
            'jenis_makeup' => 'required',
            'tanggal_booking' => 'required|date',
            'jam' => 'required',
            'lokasi' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
        ]);

        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diupdate!');
    }

    // 6. Hapus
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus!');
    }
}