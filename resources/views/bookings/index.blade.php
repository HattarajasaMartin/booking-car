<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Booking - BookCar</title>
    @vite('resources/css/app.css')
    <style>
        .glass-card {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen bg-gray-950 py-10 px-4 font-sans antialiased text-gray-200">

    {{-- Header --}}
    <div class="max-w-xl mx-auto mb-8 flex items-center justify-between">
        <a href="/" class="text-white font-black text-2xl tracking-tighter">• Book<span class="text-yellow-400">Car</span></a>
        <a href="/" class="text-gray-500 text-xs font-bold uppercase tracking-widest hover:text-white transition">← Kembali</a>
    </div>

    <div class="max-w-xl mx-auto space-y-6">

        {{-- Cek Status Form --}}
        <div class="bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-2xl">
            <div class="mb-6">
                <h2 class="text-white font-black text-2xl mb-1 italic">Cek Status Booking</h2>
                <p class="text-gray-500 text-sm">Pantau status pesanan car rental kamu secara real-time.</p>
            </div>

            <form method="GET" action="{{ route('bookings.index') }}" class="relative group">
                <input
                    type="text" name="booking_number"
                    value="{{ request('booking_number') }}"
                    placeholder="Masukkan No. Booking (BK-2026...)"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-2xl pl-5 pr-28 py-4 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 placeholder-gray-600 transition-all shadow-inner"
                >
                <button type="submit"
                    class="absolute right-2 top-2 bottom-2 bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-black px-6 rounded-xl transition-all active:scale-95 text-xs uppercase tracking-widest">
                    Cek →
                </button>
            </form>
        </div>

        {{-- Hasil --}}
        @if(request('booking_number'))
            @if($booking)
            <div class="bg-gray-900 border border-gray-800 rounded-3xl overflow-hidden shadow-2xl animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="px-8 py-6 border-b border-gray-800 flex items-center justify-between bg-gray-800/30">
                    <div>
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Status Pesanan</p>
                        <h3 class="text-white font-black">Informasi Booking</h3>
                    </div>
                    @php
                        $statusColor = match($booking->status) {
                            'active','confirmed' => 'bg-green-500/10 text-green-400 border-green-500/20',
                            'pending'            => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                            'completed'          => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                            'cancelled'          => 'bg-red-500/10 text-red-400 border-red-500/20',
                            default              => 'bg-gray-800 text-gray-400 border-gray-700',
                        };
                    @endphp
                    <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase border {{ $statusColor }} shadow-sm">
                        {{ $booking->status }}
                    </span>
                </div>

                <div class="p-8 space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        @foreach([
                            ['label' => 'No. Booking',     'value' => $booking->booking_number, 'isTitle' => true],
                            ['label' => 'Penyewa',          'value' => $booking->guest_name, 'isTitle' => false],
                            ['label' => 'Unit Kendaraan',   'value' => $booking->mobil?->nama ?? '-', 'isTitle' => false],
                            ['label' => 'Periode Sewa',     'value' => $booking->start_date->format('d M Y') . ' — ' . $booking->end_date->format('d M Y'), 'isTitle' => false],
                        ] as $row)
                        <div class="flex flex-col">
                            <span class="text-gray-500 text-[10px] font-bold uppercase tracking-tighter mb-1">{{ $row['label'] }}</span>
                            <span class="{{ $row['isTitle'] ? 'text-yellow-400 font-black text-lg' : 'text-white font-medium text-sm' }}">
                                {{ $row['value'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-gray-800 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-[10px] font-bold uppercase">Total Biaya</p>
                            <p class="text-white font-black text-xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="bg-gray-800 hover:bg-gray-700 text-white font-bold px-5 py-3 rounded-xl transition-all text-xs border border-gray-700 shadow-lg">
                            Detail Lengkap
                        </a>
                    </div>
                </div>
            </div>

            @else
            <div class="bg-gray-900 border border-gray-800 rounded-3xl p-12 text-center shadow-2xl animate-in zoom-in duration-300">
                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <span class="text-3xl">🔍</span>
                </div>
                <h3 class="text-white font-black text-lg mb-1 italic">Data Kosong</h3>
                <p class="text-gray-500 text-sm max-w-xs mx-auto">Nomor booking <span class="text-white">"{{ request('booking_number') }}"</span> tidak ditemukan dalam database kami.</p>
            </div>
            @endif
        @endif

    </div>

    {{-- Footer Info --}}
    <div class="max-w-xl mx-auto mt-12 text-center">
        <p class="text-gray-600 text-[10px] uppercase font-bold tracking-[0.2em]">Butuh bantuan? Hubungi CS via WhatsApp</p>
    </div>
</body>
</html>