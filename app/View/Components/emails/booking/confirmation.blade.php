<x-mail::message>
# Konfirmasi Booking Anda

Halo **{{ $booking->user->name }}**, terima kasih telah melakukan booking!

<x-mail::panel>
**Detail Booking:**
- **Mobil:** {{ $booking->car->name }}
- **Tanggal Mulai:** {{ $booking->start_date }}
- **Tanggal Selesai:** {{ $booking->end_date }}
- **Total Harga:** Rp {{ number_format($booking->total_price) }}
- **Status:** {{ ucfirst($booking->status) }}
</x-mail::panel>

<x-mail::button :url="url('/bookings/' . $booking->id)">
Lihat Detail Booking
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>