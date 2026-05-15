<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $mobils   = Mobil::all();
        $bookings = Booking::latest()->get();
        return view('admin.dashboard', compact('mobils', 'bookings'));
    }

    // Tambah mobil
    public function storeMobil(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string',
            'harga' => 'required|numeric',
            'foto'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only('nama', 'harga');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mobils', 'public');
        }

        Mobil::create($data);

        return back()->with('success', 'Mobil berhasil ditambahkan!');
    }

    // Hapus mobil
    public function destroyMobil($id)
    {
        Mobil::findOrFail($id)->delete();
        return back()->with('success', 'Mobil berhasil dihapus!');
    }

    // Update status booking
    public function updateBooking(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status booking diperbarui!');
    }
}