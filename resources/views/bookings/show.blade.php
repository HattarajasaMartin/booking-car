<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - BookCar</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-950 py-10 px-4">

    {{-- Header --}}
    <div class="max-w-2xl mx-auto mb-6 flex items-center justify-between">
        <a href="/" class="text-white font-black text-xl">• Book<span class="text-yellow-400">Car</span></a>
        <a href="/" class="text-gray-500 text-sm hover:text-white transition">← Kembali</a>
    </div>

    <div class="max-w-2xl mx-auto">

        {{-- Success --}}
        @if(session('success'))
        <div class="bg-green-900/30 border border-green-500/50 rounded-2xl p-4 mb-6 text-green-400 text-sm">
            ✅ {{ session('success') }}
        </div>
        @endif

        {{-- Nomor Booking --}}
        <div class="bg-yellow-400 rounded-2xl p-6 mb-6 text-center">
            <p class="text-gray-900 text-sm font-semibold mb-1">Nomor Booking Kamu</p>
            <h2 class="text-gray-900 font-black text-3xl tracking-wider">{{ $booking->booking_number }}</h2>
            <p class="text-gray-700 text-xs mt-2">Simpan nomor ini untuk keperluan konfirmasi</p>
        </div>

        {{-- Detail --}}
        <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-800">
                <h3 class="text-white font-bold">Detail Booking</h3>
            </div>

            <div class="divide-y divide-gray-800">
                @foreach([
                    ['label' => 'Nama',           'value' => $booking->guest_name],
                    ['label' => 'No. WhatsApp',   'value' => $booking->guest_phone],
                    ['label' => 'Mobil',          'value' => $booking->mobil?->nama ?? '-'],
                    ['label' => 'Tanggal Mulai',  'value' => $booking->start_date->format('d M Y')],
                    ['label' => 'Tanggal Selesai','value' => $booking->end_date->format('d M Y')],
                    ['label' => 'Total Harga',    'value' => 'Rp ' . number_format($booking->total_price, 0, ',', '.')],
                ] as $row)
                <div class="px-6 py-4 flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ $row['label'] }}</span>
                    <span class="text-white text-sm font-semibold">{{ $row['value'] }}</span>
                </div>
                @endforeach

                {{-- Catatan --}}
                @if($booking->notes)
                <div class="px-6 py-4 flex justify-between items-center">
                    <span class="text-gray-500 text-sm">Catatan</span>
                    <span class="text-white text-sm font-semibold">{{ $booking->notes }}</span>
                </div>
                @endif

                {{-- Status --}}
                <div class="px-6 py-4 flex justify-between items-center">
                    <span class="text-gray-500 text-sm">Status</span>
                    @php
                        $statusColor = match($booking->status) {
                            'active','confirmed' => 'bg-green-900/50 text-green-400 border-green-800',
                            'pending'            => 'bg-yellow-900/50 text-yellow-400 border-yellow-800',
                            'completed'          => 'bg-blue-900/50 text-blue-400 border-blue-800',
                            'cancelled'          => 'bg-red-900/50 text-red-400 border-red-800',
                            default              => 'bg-gray-800 text-gray-400 border-gray-700',
                        };
                        $statusLabel = match($booking->status) {
                            'pending'            => 'Menunggu Konfirmasi',
                            'active','confirmed' => 'Dikonfirmasi',
                            'completed'          => 'Selesai',
                            'cancelled'          => 'Dibatalkan',
                            default              => ucfirst($booking->status),
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-lg text-xs font-semibold border {{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3">
            <a href="/"
               class="flex-1 text-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 rounded-xl transition text-sm">
                ← Kembali
            </a>

            @if($booking->status === 'pending')
            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="flex-1"
                  onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="w-full bg-red-900/50 hover:bg-red-900 border border-red-800 text-red-400 font-bold py-3 rounded-xl transition text-sm">
                    Batalkan Booking
                </button>
            </form>
            @endif
        </div>

    </div>
</body>
</html>