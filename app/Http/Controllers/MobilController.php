<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $query = Mobil::query();

        // Filter kota
        if ($request->filled('lokasi')) {
            $query->where('kota', $request->lokasi);
        }

        // Filter jenis/tipe mobil
        if ($request->filled('jenis')) {
            $query->where('tipe', $request->jenis);
        }

        // Filter tanggal tersedia
        if ($request->filled('mulai') && $request->filled('selesai')) {
            $query->whereDoesntHave('bookings', function ($q) use ($request) {
                $q->whereNotIn('status', ['cancelled'])
                  ->where(function ($q2) use ($request) {
                      $q2->whereBetween('start_date', [$request->mulai, $request->selesai])
                         ->orWhereBetween('end_date', [$request->mulai, $request->selesai])
                         ->orWhere(function ($q3) use ($request) {
                             $q3->where('start_date', '<=', $request->mulai)
                                ->where('end_date', '>=', $request->selesai);
                         });
                  });
            });
        }

        $mobils = $query->get();
        $kota_list = Mobil::whereNotNull('kota')->distinct()->pluck('kota')->sort()->values();

        return view('home', compact('mobils', 'kota_list'));
    }
}