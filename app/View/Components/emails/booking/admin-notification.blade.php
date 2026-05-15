<x-mail::message>
# Ada Booking Baru!

<x-mail::panel>
- **User:** {{ $booking->user->name }} ({{ $booking->user->email }})
- **Mobil:** {{ $booking->car->name }}
- **Tanggal:** {{ $booking->start_date }} s/d {{ $booking->end_date }}
- **Total:** Rp {{ number_format($booking->total_price) }}
</x-mail::panel>

<x-mail::button :url="url('/admin/bookings')">
Lihat di Dashboard
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>