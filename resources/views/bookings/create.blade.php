<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - BookCar</title>
    @vite('resources/css/app.css')
    
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <style>
        /* Custom Styling agar FullCalendar menyatu dengan tema Gray-950 */
        .fc { --fc-border-color: #1f2937; --fc-button-bg-color: #FBBF24; --fc-button-border-color: #FBBF24; --fc-button-text-color: #030712; }
        .fc .fc-toolbar-title { color: white; font-size: 1.1rem; font-weight: 800; }
        .fc-theme-standard td, .fc-theme-standard th { border: 1px solid #1f2937 !important; }
        .fc-day-today { background: rgba(251, 191, 36, 0.1) !important; }
        .fc-daygrid-day-number { color: #9ca3af; padding: 4px; font-size: 0.8rem; }
        .fc-col-header-cell-cushion { color: #9ca3af; font-size: 0.7rem; text-transform: uppercase; padding: 10px 0; }
        .fc-button:disabled { opacity: 0.3; }
    </style>
</head>
<body class="min-h-screen bg-gray-950 py-10 px-4 font-sans text-gray-200">

    {{-- Header --}}
    <div class="max-w-2xl mx-auto mb-6 flex items-center justify-between">
        <a href="/" class="text-white font-black text-xl tracking-tighter">• Book<span class="text-yellow-400">Car</span></a>
        <a href="/" class="text-gray-500 text-sm hover:text-white transition">← Kembali</a>
    </div>

    <div class="max-w-2xl mx-auto space-y-6">
        
        {{-- Info Mobil Terpilih --}}
        <div class="bg-gray-900 border border-yellow-400/20 rounded-2xl p-5 flex items-center gap-4 shadow-xl">
            <div class="text-4xl filter drop-shadow-md">🚗</div>
            <div>
                <h3 class="text-white font-black text-lg leading-tight">{{ $mobil->nama }}</h3>
                <p class="text-yellow-400 font-bold text-sm">
                    Rp {{ number_format($mobil->harga, 0, ',', '.') }} <span class="text-gray-500 font-normal">/ hari</span>
                </p>
            </div>
        </div>

        {{-- Form Pemesanan --}}
        <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-gray-800">
                <h2 class="text-white font-black text-xl">Form Booking</h2>
                <p class="text-gray-500 text-xs mt-1">Lengkapi data perjalanan Anda di bawah ini.</p>
            </div>

            <form action="{{ route('bookings.store') }}" method="POST" class="p-6 space-y-5" id="formBooking">
                @csrf
                <input type="hidden" name="car_id" id="car_id" value="{{ $mobil->id }}">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Nama --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                        <input type="text" name="guest_name" value="{{ old('guest_name') }}" placeholder="Contoh: Budi Santoso"
                            class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition" required>
                    </div>

                    {{-- No HP --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">WhatsApp</label>
                        <input type="text" name="guest_phone" value="{{ old('guest_phone') }}" placeholder="0812xxxx"
                            class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition" required>
                    </div>
                </div>

                {{-- Tanggal --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Mulai</label>
                        <input type="date" name="start_date" id="start_date" min="{{ date('Y-m-d') }}"
                            class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Selesai</label>
                        <input type="date" name="end_date" id="end_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 transition" required>
                    </div>
                </div>

                {{-- Estimasi Harga --}}
                <div id="estimasi" class="hidden bg-yellow-400/5 border border-yellow-400/20 rounded-xl p-4 animate-pulse-once">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-[10px] uppercase font-bold tracking-tighter">Estimasi Total</p>
                            <p class="text-yellow-400 font-black text-2xl" id="total-harga">-</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500 text-[10px] uppercase font-bold tracking-tighter">Durasi</p>
                            <p class="text-white font-bold" id="total-hari">- hari</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-300 active:scale-[0.99] text-gray-950 font-black py-4 rounded-xl transition-all shadow-lg text-sm tracking-wide">
                    Konfirmasi Booking Sekarang →
                </button>
            </form>
        </div>

        {{-- Widget Kalender Ketersediaan --}}
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 shadow-2xl">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                <h2 class="text-white font-black text-lg tracking-tight">Jadwal Ketersediaan</h2>
            </div>
            
            <div id="calendar"></div>
            
            <div class="mt-6 flex flex-wrap gap-4 border-t border-gray-800 pt-4">
                <div class="flex items-center gap-2 text-[10px] text-gray-400 uppercase font-bold">
                    <div class="w-3 h-3 bg-red-500/30 border border-red-500 rounded"></div> 
                    <span>Sudah Dibooking</span>
                </div>
                <div class="flex items-center gap-2 text-[10px] text-gray-400 uppercase font-bold">
                    <div class="w-3 h-3 bg-gray-800 border border-gray-700 rounded"></div> 
                    <span>Tersedia</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- LOGIKA HITUNG HARGA ---
        const pricePerDay = {{ $mobil->harga }};
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');

        function hitungTotal() {
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            
            if (startInput.value && endInput.value && end > start) {
                const diffTime = Math.abs(end - start);
                const days = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                const total = days * pricePerDay;
                
                document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('total-hari').textContent = days + ' hari';
                document.getElementById('estimasi').classList.remove('hidden');
            } else {
                document.getElementById('estimasi').classList.add('hidden');
            }
        }

        startInput.addEventListener('change', hitungTotal);
        endInput.addEventListener('change', hitungTotal);

        // --- LOGIKA FULLCALENDAR ---
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const carId = document.getElementById('car_id').value;

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                height: 'auto',
                headerToolbar: {
                    left: 'prev',
                    center: 'title',
                    right: 'next'
                },
                events: async function(info, successCallback, failureCallback) {
                    try {
                        const response = await fetch(`/bookings/booked-dates/${carId}`);
                        const data = await response.json();
                        
                        // Mapping data ke format background events
                        const events = data.booked_dates.map(date => ({
                            start: date,
                            display: 'background',
                            backgroundColor: 'rgba(239, 68, 68, 0.25)', 
                            borderColor: '#ef4444'
                        }));
                        successCallback(events);
                    } catch (error) {
                        console.error('Gagal memuat jadwal:', error);
                        failureCallback(error);
                    }
                }
            });
            
            calendar.render();
        });
    </script>
</body>
</html>