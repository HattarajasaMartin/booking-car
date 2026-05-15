<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Mobil;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class BookingController extends Controller
{
    /**
     * Tetap menggunakan logika awal: ambil mobil berdasarkan ID.
     */
    public function create(Request $request)
    {
        $mobil = Mobil::findOrFail($request->car_id);
        return view('bookings.create', compact('mobil'));
    }

    /**
     * Menyimpan data dengan tambahan Database Transaction 
     * untuk mencegah data korup jika pengiriman WA gagal.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Tetap sama)
        $request->validate([
            'guest_name'  => 'required|string|max:255',
            'guest_phone' => 'required|string|max:20',
            'car_id'      => 'required|exists:mobils,id',
            'start_date'  => 'required|date|after_or_equal:today',
            'end_date'    => 'required|date|after:start_date',
            'notes'       => 'nullable|string',
        ]);

        // Menggunakan Transaction agar jika salah satu proses gagal, database di-rollback
        return DB::transaction(function () use ($request) {
            
            // 2. Cek Konflik Jadwal (Logika lama dipertahankan)
            $conflict = Booking::where('car_id', $request->car_id)
                ->whereNotIn('status', ['cancelled'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                          ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('start_date', '<=', $request->start_date)
                                ->where('end_date', '>=', $request->end_date);
                          });
                })
                ->lockForUpdate() // Tambahan keamanan: kunci row agar tidak ada double booking di detik yang sama
                ->exists();

            if ($conflict) {
                return response()->json([
                    'errors' => ['start_date' => ['Mobil sudah dibooking pada tanggal tersebut.']]
                ], 422);
            }

            // 3. Hitung Total Harga (Logika lama diperhalus)
            $mobil = Mobil::findOrFail($request->car_id);
            $start = Carbon::parse($request->start_date);
            $end   = Carbon::parse($request->end_date);
            
            $days = $start->diffInDays($end);
            $days = $days < 1 ? 1 : $days; 
            $totalPrice = $mobil->harga * $days;

            // 4. Create Booking (Tetap sama)
            $booking = Booking::create([
                'user_id'     => auth()->id(),
                'guest_name'  => $request->guest_name,
                'guest_phone' => $request->guest_phone,
                'car_id'      => $request->car_id,
                'start_date'  => $request->start_date,
                'end_date'    => $request->end_date,
                'total_price' => $totalPrice,
                'notes'       => $request->notes,
                'status'      => 'pending',
            ]);

            // 5. Kirim Notifikasi (Logic WA dipisah ke function bawah agar rapi)
            $this->notifyViaWhatsapp($booking, $mobil);

            return response()->json([
                'booking_number' => $booking->booking_number,
                'message'        => 'Booking berhasil!',
            ]);
        });
    }

    /**
     * Mempertahankan template pesan WA kamu yang lama.
     */
    private function notifyViaWhatsapp($booking, $mobil)
    {
        try {
            $wa = new WhatsappService();
            $tglStart = Carbon::parse($booking->start_date)->format('d M Y');
            $tglEnd   = Carbon::parse($booking->end_date)->format('d M Y');
            $harga    = number_format($booking->total_price, 0, ',', '.');

            // Pesan untuk Guest
            $wa->send(
                $booking->guest_phone,
                "Halo *{$booking->guest_name}*! 👋\n\nBooking berhasil!\n🔖 *No:* {$booking->booking_number}\n🚗 *Mobil:* {$mobil->nama}\n📅 *Tgl:* {$tglStart} s/d {$tglEnd}\n💰 *Total:* Rp {$harga}\n\nMohon tunggu konfirmasi admin."
            );

            // Pesan untuk Admin
            $adminPhone = config('services.fonnte.admin_phone');
            if ($adminPhone) {
                $wa->send($adminPhone, "🔔 *Booking Baru!*\n🔖 *ID:* {$booking->booking_number}\n👤 *Nama:* {$booking->guest_name}\n🚗 *Mobil:* {$mobil->nama}");
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Error: " . $e->getMessage());
        }
    }

    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    public function index(Request $request)
    {
        $booking = null;
        if ($request->booking_number) {
            $booking = Booking::with('mobil')
                ->where('booking_number', $request->booking_number)
                ->first();
        }
        return view('bookings.index', compact('booking'));
    }

    /**
     * Menggunakan CarbonPeriod agar pengambilan tanggal lebih efisien.
     */
    public function bookedDates($car_id)
    {
        $bookings = Booking::where('car_id', $car_id)
            ->whereNotIn('status', ['cancelled'])
            ->get(['start_date', 'end_date']);

        $dates = [];
        foreach ($bookings as $booking) {
            // Logika lama (looping tanggal) dibuat lebih ringkas dengan CarbonPeriod
            $period = CarbonPeriod::create($booking->start_date, $booking->end_date);
            foreach ($period as $date) {
                $dates[] = $date->format('Y-m-d');
            }
        }

        return response()->json([
            'booked_dates' => array_values(array_unique($dates))
        ]);
    }
}