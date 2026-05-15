<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BookCar - Sewa Mobil Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #060d1f; }
        .gold-line::before {
            content: '';
            position: absolute;
            top: -1px; left: 10%; right: 10%;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e8b84b, transparent);
        }
        .hero-grid {
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        @keyframes pulse-dot {
            0%,100% { opacity:1; transform:scale(1); }
            50% { opacity:0.4; transform:scale(0.7); }
        }
        .pulse-dot { animation: pulse-dot 2s infinite; }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .fade-up-1 { animation: fadeUp 0.6s 0.0s ease both; }
        .fade-up-2 { animation: fadeUp 0.6s 0.1s ease both; }
        .fade-up-3 { animation: fadeUp 0.6s 0.2s ease both; }
        .fade-up-4 { animation: fadeUp 0.6s 0.3s ease both; }
        .card-hover { transition: all 0.3s cubic-bezier(0.34,1.56,0.64,1); }
        .card-hover:hover { transform: translateY(-6px); }
        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(0.6); }
        select option { background: #0d1b35; }
    </style>
</head>
<body class="text-white antialiased">

    <!-- NAV -->
    <nav class="sticky top-0 z-50 border-b border-white/5" style="background:rgba(6,13,31,0.85);backdrop-filter:blur(20px)">
        <div class="max-w-7xl mx-auto px-5 py-4 flex justify-between items-center">
            <a href="/" class="font-extrabold text-2xl tracking-tight flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-yellow-400 inline-block pulse-dot"></span>
                Book<span class="text-yellow-400">Car</span>
            </a>
            <div class="hidden md:flex gap-8 items-center text-sm font-semibold">
                <a href="/" class="text-white/50 hover:text-white transition">Beranda</a>
                <a href="#mobil" class="text-white/50 hover:text-white transition">Armada</a>
            </div>
            <div class="md:hidden text-white/50">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                </svg>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="relative min-h-[92vh] flex flex-col items-center justify-center text-center px-5 py-24 overflow-hidden">
        <div class="absolute inset-0" style="background:radial-gradient(ellipse 80% 60% at 50% -10%, rgba(232,184,75,0.12) 0%, transparent 70%), linear-gradient(180deg,#060d1f 0%,#0d1b35 100%)"></div>
        <div class="absolute inset-0 hero-grid" style="mask-image:radial-gradient(ellipse 80% 70% at 50% 50%, black 30%, transparent 100%)"></div>

        <div class="fade-up-1 relative inline-flex items-center gap-2 px-4 py-1.5 mb-6 rounded-full text-yellow-400 text-xs font-bold tracking-wider border border-yellow-400/25" style="background:rgba(232,184,75,0.1)">
            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 pulse-dot"></span>
            200+ Armada Siap Jalan di Seluruh Indonesia
        </div>

        <h1 class="fade-up-2 relative text-4xl md:text-6xl lg:text-7xl font-extrabold leading-[1.05] tracking-tight mb-4">
            Sewa Mobil<br><span class="text-yellow-400">Mudah & Cepat</span>
        </h1>
        <p class="fade-up-3 relative text-white/50 text-base md:text-lg max-w-md mx-auto leading-relaxed mb-10">
            Temukan kendaraan terbaik untuk setiap perjalanan. Harga transparan, tanpa biaya tersembunyi.
        </p>

        <!-- SEARCH CARD -->
        <div class="fade-up-4 relative gold-line w-full max-w-4xl rounded-3xl p-5 md:p-6 border border-white/10" style="background:rgba(255,255,255,0.05);backdrop-filter:blur(20px)">
            <form action="/#mobil" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="text-left">
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Lokasi Pickup</label>
                    <select name="lokasi" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition cursor-pointer">
                        <option value="">Semua Kota</option>
                        @foreach($kota_list as $kota)
                            <option value="{{ $kota }}" {{ request('lokasi') === $kota ? 'selected' : '' }}>{{ $kota }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-left">
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Jenis Mobil</label>
                    <select name="jenis" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <option value="SUV"     {{ request('jenis') === 'SUV'     ? 'selected' : '' }}>SUV</option>
                        <option value="Sedan"   {{ request('jenis') === 'Sedan'   ? 'selected' : '' }}>Sedan</option>
                        <option value="MPV"     {{ request('jenis') === 'MPV'     ? 'selected' : '' }}>MPV</option>
                        <option value="Minibus" {{ request('jenis') === 'Minibus' ? 'selected' : '' }}>Minibus</option>
                    </select>
                </div>
                <div class="text-left">
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="mulai" value="{{ request('mulai') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div class="text-left">
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="selesai" value="{{ request('selesai') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition">
                </div>
                <button type="submit" class="md:col-span-4 bg-yellow-400 hover:bg-yellow-300 text-slate-900 py-3.5 rounded-xl font-bold transition flex items-center justify-center gap-2 text-sm shadow-lg shadow-yellow-400/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    Cari Sekarang
                </button>
            </form>
        </div>

        <!-- STATS -->
        <div class="fade-up-4 relative flex gap-10 md:gap-16 mt-10">
            <div class="text-center">
                <div class="text-2xl font-extrabold text-yellow-400">200+</div>
                <div class="text-xs text-white/40 mt-1">Unit Armada</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-extrabold text-yellow-400">15K+</div>
                <div class="text-xs text-white/40 mt-1">Pelanggan Puas</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-extrabold text-yellow-400">5+</div>
                <div class="text-xs text-white/40 mt-1">Kota Layanan</div>
            </div>
        </div>
    </section>

    <!-- FLEET -->
    <section id="mobil" class="max-w-7xl mx-auto px-5 py-16">
        <div class="flex justify-between items-end mb-6">
            <div>
                <p class="text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-2">Fleet Kami</p>
                <h2 class="text-2xl md:text-3xl font-extrabold">Armada Tersedia</h2>
            </div>
            <a href="/" class="text-yellow-400 font-bold text-sm hover:text-yellow-300 transition">Lihat Semua</a>
        </div>

        @if(request('jenis') || request('mulai') || request('lokasi'))
        <div class="mb-6 flex items-center justify-between bg-white/5 border border-white/10 rounded-2xl px-5 py-3">
            <p class="text-sm text-white/50">
                Menampilkan <span class="text-yellow-400 font-bold">{{ $mobils->count() }}</span> mobil tersedia
                @if(request('mulai') && request('selesai'))
                    untuk tanggal
                    <span class="text-white font-semibold">{{ \Carbon\Carbon::parse(request('mulai'))->format('d M') }}</span>
                    —
                    <span class="text-white font-semibold">{{ \Carbon\Carbon::parse(request('selesai'))->format('d M Y') }}</span>
                @endif
                @if(request('jenis'))
                    tipe <span class="text-white font-semibold">{{ request('jenis') }}</span>
                @endif
                @if(request('lokasi'))
                    di <span class="text-white font-semibold">{{ request('lokasi') }}</span>
                @endif
            </p>
            <a href="/" class="text-xs text-red-400 hover:text-red-300 border border-red-400/30 px-3 py-1.5 rounded-lg transition">
                ✕ Kembali
            </a>
        </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($mobils as $mobil)
            <div class="card-hover group relative rounded-2xl overflow-hidden border border-white/8 cursor-pointer" style="background:rgba(255,255,255,0.04)">
                <div class="absolute top-0 left-0 right-0 h-0.5 opacity-0 group-hover:opacity-100 transition-opacity" style="background:linear-gradient(90deg,transparent,#e8b84b,transparent)"></div>
                <div class="relative h-40 flex items-center justify-center overflow-hidden group-hover:scale-105 transition-transform duration-500" style="background:linear-gradient(135deg,rgba(22,36,71,0.8),rgba(13,27,53,0.9))">
                    @if($mobil->foto)
                        <img src="{{ asset('storage/' . $mobil->foto) }}" alt="{{ $mobil->nama }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-7xl">{{ $mobil->icon }}</span>
                    @endif
                    <div class="absolute top-3 right-3 text-[10px] font-bold text-yellow-400 border border-yellow-400/30 px-3 py-1 rounded-full" style="background:rgba(232,184,75,0.12)">
                        {{ $mobil->tipe }}
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-base mb-3">{{ $mobil->nama }}</h3>
                    <div class="flex gap-2 flex-wrap mb-4">
                        <span class="text-[11px] text-white/40 bg-white/5 border border-white/8 rounded-full px-3 py-1">👥 {{ $mobil->kursi }} kursi</span>
                        <span class="text-[11px] text-white/40 bg-white/5 border border-white/8 rounded-full px-3 py-1">⚙️ {{ $mobil->transmisi }}</span>
                        <span class="text-[11px] text-white/40 bg-white/5 border border-white/8 rounded-full px-3 py-1">❄️ AC</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                        <div>
                            <div class="text-[10px] text-white/30 mb-0.5">mulai dari</div>
                            <div class="font-bold text-base text-yellow-400">
                                Rp {{ number_format($mobil->harga, 0, ',', '.') }}
                                <span class="text-xs text-white/30 font-normal">/hari</span>
                            </div>
                        </div>
                        <button onclick="bukaPesan('{{ $mobil->nama }}','{{ $mobil->tipe }}','{{ $mobil->icon }}',{{ $mobil->harga }},{{ $mobil->id }})"
                            class="bg-yellow-400 hover:bg-yellow-300 text-slate-900 text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-lg shadow-yellow-400/20">
                            Pesan
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-16">
                <div class="text-5xl mb-4">🚗</div>
                <p class="text-white/40 font-semibold">Tidak ada mobil tersedia untuk filter ini.</p>
                <a href="/" class="inline-block mt-4 text-yellow-400 text-sm font-bold hover:text-yellow-300 transition">Lihat semua mobil →</a>
            </div>
            @endforelse
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-white/5 text-center py-10 px-5">
        <p class="font-extrabold text-lg mb-2">Book<span class="text-yellow-400">Car</span></p>
        <p class="text-xs text-white/30">© 2025 BookCar Indonesia. Semua hak dilindungi.</p>
    </footer>

    <!-- BOOKING MODAL -->
    <div id="modalBooking" class="fixed inset-0 z-[100] hidden items-end md:items-center justify-center p-0 md:p-4" style="background:rgba(0,0,0,0.75);backdrop-filter:blur(8px)">
        <div class="w-full max-w-md rounded-t-[2rem] md:rounded-[2rem] overflow-hidden border border-white/10" style="background:#0d1b35;max-height:90vh;overflow-y:auto">
            <div class="h-px w-1/2 mx-auto" style="background:linear-gradient(90deg,transparent,#e8b84b,transparent)"></div>
            <div class="flex justify-between items-center px-6 py-5 border-b border-white/5">
                <h3 class="font-extrabold text-lg">Form Pemesanan</h3>
                <button onclick="tutupModal()" class="w-9 h-9 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-white/40 hover:text-white transition text-xl">&times;</button>
            </div>
            <div class="mx-6 mt-5 flex items-center gap-4 p-4 rounded-2xl border border-white/8" style="background:rgba(22,36,71,0.8)">
                <div class="text-4xl" id="modalIcon">🚗</div>
                <div>
                    <p class="font-bold" id="modalNama"></p>
                    <p class="text-xs text-white/40 mt-0.5" id="modalTipe"></p>
                </div>
            </div>

            <input type="hidden" id="modalCarId">

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Nama Lengkap</label>
                    <input type="text" id="fNama" placeholder="Sesuai KTP" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div>
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">No. HP (WhatsApp)</label>
                    <input type="tel" id="fHp" placeholder="08xxxxxxxxxx" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Mulai</label>
                        <input type="date" id="fMulai" onchange="hitungTotal()" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Selesai</label>
                        <input type="date" id="fSelesai" onchange="hitungTotal()" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-1.5">Opsi Driver</label>
                    <select id="fDriver" onchange="hitungTotal()" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-yellow-400 transition cursor-pointer">
                        <option value="0">Tanpa Driver</option>
                        <option value="200000">Dengan Driver (+Rp 200.000/hari)</option>
                    </select>
                </div>

                {{-- KALENDER KETERSEDIAAN --}}
                <div class="rounded-2xl p-4 border border-white/10" style="background:rgba(255,255,255,0.03)">
                    <p class="text-[10px] uppercase font-bold text-yellow-400 tracking-widest mb-3">Jadwal Terpesan</p>
                    <div id="calendarGrid" class="space-y-3">
                        <p class="text-white/30 text-xs text-center">Memuat jadwal...</p>
                    </div>
                </div>

                <div class="rounded-2xl p-4 border border-yellow-400/20 space-y-2" style="background:rgba(232,184,75,0.07)">
                    <div class="flex justify-between text-sm text-white/40">
                        <span>Harga sewa</span><span id="sHarga" class="text-white">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm text-white/40">
                        <span>Jumlah hari</span><span id="sHari" class="text-white">0 hari</span>
                    </div>
                    <div class="flex justify-between text-sm text-white/40">
                        <span>Biaya driver</span><span id="sDriver" class="text-white">Rp 0</span>
                    </div>
                    <div class="flex justify-between font-bold pt-2 border-t border-yellow-400/20">
                        <span>Total</span><span id="sTotal" class="text-yellow-400 text-lg">Rp 0</span>
                    </div>
                </div>
                <button id="btnKonfirmasi" onclick="konfirmasi()" class="w-full bg-yellow-400 hover:bg-yellow-300 text-slate-900 py-4 rounded-xl font-bold transition shadow-lg shadow-yellow-400/20 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Konfirmasi Pemesanan
                </button>
            </div>
        </div>
    </div>

    <!-- SUCCESS MODAL -->
    <div id="modalSukses" class="fixed inset-0 z-[110] hidden items-center justify-center p-6" style="background:rgba(0,0,0,0.85);backdrop-filter:blur(12px)">
        <div class="w-full max-w-sm rounded-[2rem] border border-white/10 text-center p-10" style="background:#0d1b35">
            <div class="text-5xl mb-5">🎉</div>
            <h3 class="text-2xl font-extrabold mb-2">Pemesanan Berhasil!</h3>
            <p class="text-white/40 text-sm mb-5">Kode booking kamu:</p>
            <div class="text-yellow-400 text-3xl font-extrabold py-4 px-6 rounded-2xl border border-yellow-400/30 tracking-widest mb-2" style="background:rgba(232,184,75,0.1)" id="kodBooking"></div>
            <p class="text-white/30 text-xs mb-8">Notifikasi WhatsApp sudah dikirim ke nomor kamu. 📱</p>
            <button onclick="tutupSukses()" class="w-full bg-yellow-400 hover:bg-yellow-300 text-slate-900 py-4 rounded-xl font-bold transition">Kembali ke Beranda</button>
        </div>
    </div>

    <script>
        let hargaPerHari = 0;
        let bookedDates = [];

        async function loadBookedDates(carId) {
            document.getElementById('calendarGrid').innerHTML = '<p class="text-white/30 text-xs text-center">Memuat jadwal...</p>';
            try {
                const res = await fetch('/bookings/booked-dates/' + carId);
                const data = await res.json();
                bookedDates = data.booked_dates || [];
                renderCalendar();
            } catch(e) {
                document.getElementById('calendarGrid').innerHTML = '<p class="text-white/30 text-xs text-center">Gagal memuat jadwal.</p>';
            }
        }

        function renderCalendar() {
            const grid = document.getElementById('calendarGrid');
            const today = new Date();
            const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const dayNames = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];

            let html = '';

            for (let m = 0; m < 2; m++) {
                const d = new Date(today.getFullYear(), today.getMonth() + m, 1);
                const year = d.getFullYear();
                const month = d.getMonth();
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const startDay = firstDay === 0 ? 6 : firstDay - 1;

                html += `<div>
                    <p class="text-white/60 text-xs font-bold mb-2 text-center">${monthNames[month]} ${year}</p>
                    <div class="grid grid-cols-7 gap-0.5 text-center">`;

                dayNames.forEach(d => {
                    html += `<div class="text-[9px] text-white/25 pb-1">${d}</div>`;
                });

                for (let i = 0; i < startDay; i++) {
                    html += `<div></div>`;
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                    const todayStr = today.toISOString().split('T')[0];
                    const isBooked = bookedDates.includes(dateStr);
                    const isPast = dateStr < todayStr;

                    let cls = 'text-[10px] py-1 rounded ';
                    if (isBooked) {
                        cls += 'bg-red-500/25 text-red-400 font-bold';
                    } else if (isPast) {
                        cls += 'text-white/15';
                    } else {
                        cls += 'text-green-400/70';
                    }

                    html += `<div class="${cls}" title="${dateStr}">${day}</div>`;
                }

                html += `</div></div>`;

                if (m === 0) {
                    html += `<div class="border-t border-white/5 my-2"></div>`;
                }
            }

            html += `<div class="flex items-center gap-4 pt-2 border-t border-white/5 mt-1">
                <div class="flex items-center gap-1.5">
                    <div class="w-2.5 h-2.5 rounded bg-red-500/40"></div>
                    <span class="text-[10px] text-white/40">Terpesan</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-2.5 h-2.5 rounded bg-green-400/40"></div>
                    <span class="text-[10px] text-white/40">Tersedia</span>
                </div>
            </div>`;

            grid.innerHTML = html;
        }

        function bukaPesan(nama, tipe, icon, harga, carId) {
            hargaPerHari = harga;
            document.getElementById('modalCarId').value = carId;
            document.getElementById('modalNama').textContent = nama;
            document.getElementById('modalTipe').textContent = tipe + ' • Rp ' + harga.toLocaleString('id-ID') + '/hari';
            document.getElementById('modalIcon').textContent = icon;
            const hari = new Date();
            const besok = new Date(); besok.setDate(hari.getDate() + 1);
            document.getElementById('fMulai').value = hari.toISOString().split('T')[0];
            document.getElementById('fSelesai').value = besok.toISOString().split('T')[0];
            hitungTotal();
            loadBookedDates(carId);
            const modal = document.getElementById('modalBooking');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function tutupModal() {
            document.getElementById('modalBooking').classList.add('hidden');
            document.getElementById('modalBooking').classList.remove('flex');
            document.body.style.overflow = '';
        }

        function hitungTotal() {
            const mulai = new Date(document.getElementById('fMulai').value);
            const selesai = new Date(document.getElementById('fSelesai').value);
            const hari = Math.max(1, Math.round((selesai - mulai) / 86400000));
            const driver = parseInt(document.getElementById('fDriver').value) || 0;
            const totalSewa = hargaPerHari * hari;
            const totalDriver = driver * hari;
            document.getElementById('sHarga').textContent = 'Rp ' + hargaPerHari.toLocaleString('id-ID');
            document.getElementById('sHari').textContent = hari + ' hari';
            document.getElementById('sDriver').textContent = 'Rp ' + totalDriver.toLocaleString('id-ID');
            document.getElementById('sTotal').textContent = 'Rp ' + (totalSewa + totalDriver).toLocaleString('id-ID');
        }

        async function konfirmasi() {
            const nama    = document.getElementById('fNama').value.trim();
            const hp      = document.getElementById('fHp').value.trim();
            const mulai   = document.getElementById('fMulai').value;
            const selesai = document.getElementById('fSelesai').value;
            const carId   = document.getElementById('modalCarId').value;

            if (!nama || !hp) { alert('Nama dan No. HP wajib diisi!'); return; }
            if (!mulai || !selesai) { alert('Tanggal wajib diisi!'); return; }

            // Cek apakah tanggal yang dipilih sudah terpesan
            const start = new Date(mulai);
            const end = new Date(selesai);
            for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
                const ds = d.toISOString().split('T')[0];
                if (bookedDates.includes(ds)) {
                    alert('Tanggal ' + ds + ' sudah terpesan! Silakan pilih tanggal lain.');
                    return;
                }
            }

            const btn = document.getElementById('btnKonfirmasi');
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            try {
                const res = await fetch('/bookings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        guest_name:  nama,
                        guest_phone: hp,
                        car_id:      carId,
                        start_date:  mulai,
                        end_date:    selesai,
                        notes:       '',
                    }),
                });

                const data = await res.json();

                if (res.ok) {
                    document.getElementById('kodBooking').textContent = data.booking_number;
                    tutupModal();
                    document.getElementById('modalSukses').classList.remove('hidden');
                    document.getElementById('modalSukses').classList.add('flex');
                    document.body.style.overflow = 'hidden';
                } else {
                    const errors = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Terjadi kesalahan');
                    alert(errors);
                }
            } catch(e) {
                alert('Terjadi kesalahan koneksi, coba lagi.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Konfirmasi Pemesanan';
            }
        }

        function tutupSukses() {
            document.getElementById('modalSukses').classList.add('hidden');
            document.getElementById('modalSukses').classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.getElementById('modalBooking').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });
        document.getElementById('modalSukses').addEventListener('click', function(e) {
            if (e.target === this) tutupSukses();
        });
    </script>

</body>
</html>