@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-950 p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Dashboard Admin</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang kembali! 👋</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.mobil.index') }}"
               class="bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-bold text-sm px-4 py-2 rounded-xl transition">
                🚗 Kelola Mobil
            </a>
            <span class="text-white font-black text-lg">• Book<span class="text-yellow-400">Car</span></span>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        @foreach ([
            ['label' => 'Total Booking', 'value' => $stats['total_bookings'], 'icon' => '📋'],
            ['label' => 'Pending',       'value' => $stats['pending'],        'icon' => '⏳'],
            ['label' => 'Aktif',         'value' => $stats['active'],         'icon' => '✅'],
            ['label' => 'Total Mobil',   'value' => $stats['total_cars'],     'icon' => '🚗'],
            ['label' => 'Total User',    'value' => $stats['total_users'],    'icon' => '👤'],
            ['label' => 'Revenue',       'value' => 'Rp ' . number_format($stats['revenue']), 'icon' => '💰'],
        ] as $card)
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
            <div class="text-2xl mb-2">{{ $card['icon'] }}</div>
            <div class="text-xl font-black text-yellow-400">{{ $card['value'] }}</div>
            <div class="text-gray-500 text-xs mt-1">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- ═══════════════════════════════════════ --}}
    {{-- GRAFIK PEMASUKAN (fitur baru)           --}}
    {{-- ═══════════════════════════════════════ --}}
    <div class="bg-gray-900 rounded-2xl border border-gray-800 p-6 mb-8">

        {{-- Header grafik --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <h2 class="text-white font-bold text-lg">📊 Grafik Pemasukan</h2>

            {{-- Tab --}}
            <div class="flex gap-2">
                <button onclick="switchTab('hari')" id="rtab-hari"
                    class="rtab px-4 py-1.5 rounded-lg text-xs font-bold border transition
                           bg-yellow-400 text-gray-950 border-yellow-400">
                    Hari Ini
                </button>
                <button onclick="switchTab('bulan')" id="rtab-bulan"
                    class="rtab px-4 py-1.5 rounded-lg text-xs font-bold border transition
                           bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400">
                    Per Bulan
                </button>
                <button onclick="switchTab('tahun')" id="rtab-tahun"
                    class="rtab px-4 py-1.5 rounded-lg text-xs font-bold border transition
                           bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400">
                    Per Tahun
                </button>
            </div>
        </div>

        {{-- Metric ringkas --}}
        <div class="grid grid-cols-3 gap-3 mb-5">
            <div class="bg-gray-800 rounded-xl p-4 text-center" id="metric-hari">
                <div class="text-gray-500 text-xs mb-1">Pemasukan Hari Ini</div>
                <div class="text-yellow-400 font-black text-base">
                    Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-gray-800 rounded-xl p-4 text-center" id="metric-bulan">
                <div class="text-gray-500 text-xs mb-1">Bulan Ini</div>
                <div class="text-blue-400 font-black text-base">
                    Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-gray-800 rounded-xl p-4 text-center" id="metric-tahun">
                <div class="text-gray-500 text-xs mb-1">Tahun Ini</div>
                <div class="text-green-400 font-black text-base">
                    Rp {{ number_format($thisYearRevenue, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- Canvas grafik --}}
        <div style="position:relative; width:100%; height:280px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
    {{-- ═══════════════════════════════════════ --}}

    {{-- Recent Bookings (tidak diubah) --}}
    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
            <h2 class="text-white font-bold">Booking Terbaru</h2>
            <a href="{{ route('admin.bookings') }}"
               class="text-yellow-400 text-sm font-semibold hover:text-yellow-300 transition">
                Lihat Semua →
            </a>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="px-6 py-4 border-b border-gray-800 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 pointer-events-none">🔍</span>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari nama, no. booking, atau mobil..."
                    class="w-full bg-gray-800 border border-gray-700 text-gray-300 text-sm rounded-xl pl-9 pr-4 py-2 focus:outline-none focus:border-yellow-400 placeholder-gray-600 transition"
                />
            </div>
            <div class="flex gap-2 flex-wrap">
                @foreach (['all' => 'Semua', 'pending' => 'Pending', 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Batal'] as $val => $label)
                <button
                    onclick="filterStatus('{{ $val }}')"
                    data-filter="{{ $val }}"
                    class="filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold border transition
                        {{ $val === 'all'
                            ? 'bg-yellow-400 text-gray-950 border-yellow-400'
                            : 'bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="bookingTable">
                <thead>
                    <tr class="text-gray-500 text-xs uppercase tracking-wider border-b border-gray-800">
                        <th class="px-6 py-3 text-left">No. Booking</th>
                        <th class="px-6 py-3 text-left">Pemesan</th>
                        <th class="px-6 py-3 text-left">Mobil</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800" id="bookingBody">
                    @forelse ($recent_bookings as $booking)
                    <tr class="hover:bg-gray-800/50 transition booking-row"
                        data-status="{{ $booking->status }}"
                        data-search="{{ strtolower($booking->booking_number . ' ' . ($booking->guest_name ?? $booking->user?->name ?? '') . ' ' . ($booking->mobil?->nama ?? '')) }}">

                        <td class="px-6 py-4 text-yellow-400 font-mono font-bold">
                            {{ $booking->booking_number }}
                        </td>
                        <td class="px-6 py-4 text-white">
                            {{ $booking->guest_name ?? $booking->user?->name ?? '-' }}
                            @if($booking->guest_phone)
                                <div class="text-gray-500 text-xs">{{ $booking->guest_phone }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-300">
                            {{ $booking->mobil?->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-300">
                            {{ $booking->start_date->format('d M Y') }}
                            <span class="text-gray-600">→</span>
                            {{ $booking->end_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($booking->status) {
                                    'active'    => 'bg-green-900/50 text-green-400 border-green-800',
                                    'pending'   => 'bg-yellow-900/50 text-yellow-400 border-yellow-800',
                                    'completed' => 'bg-blue-900/50 text-blue-400 border-blue-800',
                                    'cancelled' => 'bg-red-900/50 text-red-400 border-red-800',
                                    default     => 'bg-gray-800 text-gray-400 border-gray-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-lg text-xs font-semibold border {{ $statusColor }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf @method('PATCH')
                                <select
                                    name="status"
                                    onchange="this.form.submit()"
                                    class="bg-gray-800 border border-gray-700 text-gray-300 text-xs rounded-lg px-2 py-1.5 focus:outline-none focus:border-yellow-400">
                                    @foreach (['pending','active','completed','cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($booking->status === $s)>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-600">
                            Belum ada booking masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div id="noResult" class="hidden px-6 py-12 text-center text-gray-600">
                😕 Tidak ada booking yang cocok.
            </div>
        </div>
    </div>

</div>

{{-- ─── Script grafik ─────────────────────────────────────────── --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
// Data dari Laravel
const chartData = {
    hari: {
        labels : @json($dailyLabels),
        values : @json($dailyData),
        color  : '#EAB308',
        type   : 'line',
    },
    bulan: {
        labels : @json($monthlyLabels),
        values : @json($monthlyData),
        color  : '#3B82F6',
        type   : 'bar',
    },
    tahun: {
        labels : @json($yearlyLabels),
        values : @json($yearlyData),
        color  : '#10B981',
        type   : 'bar',
    },
};

let activeTab    = 'hari';
let chartInstance = null;

function fmtRupiah(v) {
    if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1) + ' jt';
    if (v >= 1000)    return 'Rp ' + (v / 1000).toFixed(0) + ' rb';
    return 'Rp ' + v;
}

function renderChart(tab) {
    if (chartInstance) chartInstance.destroy();

    const d   = chartData[tab];
    const ctx = document.getElementById('revenueChart');

    chartInstance = new Chart(ctx, {
        type: d.type,
        data: {
            labels: d.labels,
            datasets: [{
                label          : 'Pemasukan',
                data           : d.values,
                backgroundColor: d.type === 'line' ? d.color + '22' : d.color + 'CC',
                borderColor    : d.color,
                borderWidth    : d.type === 'line' ? 2 : 0,
                fill           : d.type === 'line',
                tension        : 0.4,
                pointRadius    : d.type === 'line' ? 4 : 0,
                pointBackgroundColor: d.color,
            }]
        },
        options: {
            responsive           : true,
            maintainAspectRatio  : false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => 'Rp ' + Math.round(ctx.parsed.y).toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color       : '#6B7280',
                        font        : { size: 11 },
                        autoSkip    : false,
                        maxRotation : 45,
                    },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                },
                y: {
                    ticks: {
                        color   : '#6B7280',
                        font    : { size: 11 },
                        callback: (v) => fmtRupiah(v),
                    },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                }
            }
        }
    });
}

function switchTab(tab) {
    activeTab = tab;

    // Update tombol
    document.querySelectorAll('.rtab').forEach(btn => {
        const t = btn.id.replace('rtab-', '');
        if (t === tab) {
            btn.className = 'rtab px-4 py-1.5 rounded-lg text-xs font-bold border transition bg-yellow-400 text-gray-950 border-yellow-400';
        } else {
            btn.className = 'rtab px-4 py-1.5 rounded-lg text-xs font-bold border transition bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400';
        }
    });

    renderChart(tab);
}

// ─── Script booking lama (tidak diubah) ────────────────────────
let activeFilter = 'all';

function applyFilters() {
    const keyword = document.getElementById('searchInput').value.toLowerCase().trim();
    const rows    = document.querySelectorAll('.booking-row');
    let visible   = 0;

    rows.forEach(row => {
        const matchStatus = activeFilter === 'all' || row.dataset.status === activeFilter;
        const matchSearch = !keyword || row.dataset.search.includes(keyword);

        if (matchStatus && matchSearch) {
            row.classList.remove('hidden');
            visible++;
        } else {
            row.classList.add('hidden');
        }
    });

    document.getElementById('noResult').classList.toggle('hidden', visible > 0);
}

function filterStatus(val) {
    activeFilter = val;
    document.querySelectorAll('.filter-btn').forEach(btn => {
        const isActive = btn.dataset.filter === val;
        btn.className = `filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold border transition ${
            isActive
                ? 'bg-yellow-400 text-gray-950 border-yellow-400'
                : 'bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400'
        }`;
    });
    applyFilters();
}

document.getElementById('searchInput').addEventListener('input', applyFilters);

// Init grafik
renderChart('hari');
</script>
@endsection