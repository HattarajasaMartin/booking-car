<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Mobil;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stats lama (tidak diubah) ──────────────────────────────
        $stats = [
            'total_bookings' => Booking::count(),
            'pending'        => Booking::where('status', 'pending')->count(),
            'active'         => Booking::where('status', 'active')->count(),
            'total_cars'     => Mobil::count(),
            'total_users'    => User::where('role', 'user')->count(),
            'revenue'        => Booking::where('status', 'completed')->sum('total_price'),
        ];

        $recent_bookings = Booking::with(['user', 'mobil'])
            ->latest()
            ->take(10)
            ->get();

        // ── Data grafik harian (per jam, hari ini) ─────────────────
        $dailyRaw = Booking::where('status', 'completed')
            ->whereDate('updated_at', today())
            ->selectRaw('HOUR(updated_at) as hour, SUM(total_price) as total')
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $dailyLabels = [];
        $dailyData   = [];
        for ($h = 7; $h <= 21; $h++) {
            $dailyLabels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $dailyData[]   = (int) ($dailyRaw[$h] ?? 0);
        }

        $todayRevenue = Booking::where('status', 'completed')
            ->whereDate('updated_at', today())
            ->sum('total_price');

        // ── Data grafik bulanan (per bulan, tahun ini) ─────────────
        $monthlyRaw = Booking::where('status', 'completed')
            ->whereYear('updated_at', now()->year)
            ->selectRaw('MONTH(updated_at) as month, SUM(total_price) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $monthlyData   = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = (int) ($monthlyRaw[$m] ?? 0);
        }

        $thisMonthRevenue = Booking::where('status', 'completed')
            ->whereYear('updated_at', now()->year)
            ->whereMonth('updated_at', now()->month)
            ->sum('total_price');

        // ── Data grafik tahunan (5 tahun terakhir) ─────────────────
        $yearlyRaw = Booking::where('status', 'completed')
            ->selectRaw('YEAR(updated_at) as year, SUM(total_price) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year');

        $yearlyLabels = [];
        $yearlyData   = [];
        for ($y = now()->year - 4; $y <= now()->year; $y++) {
            $yearlyLabels[] = (string) $y;
            $yearlyData[]   = (int) ($yearlyRaw[$y] ?? 0);
        }

        $thisYearRevenue = Booking::where('status', 'completed')
            ->whereYear('updated_at', now()->year)
            ->sum('total_price');

        return view('admin.dashboard', compact(
            'stats',
            'recent_bookings',
            'dailyLabels',   'dailyData',   'todayRevenue',
            'monthlyLabels', 'monthlyData', 'thisMonthRevenue',
            'yearlyLabels',  'yearlyData',  'thisYearRevenue'
        ));
    }

    // ── Tidak diubah ───────────────────────────────────────────────
    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'mobil'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('mobil', fn($q) => $q->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.bookings', compact('bookings'));
    }

    public function updateBookingStatus(Booking $booking, Request $request)
    {
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status booking diperbarui.');
    }
}