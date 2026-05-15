@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-950 p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Daftar Booking</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola semua booking masuk</p>
        </div>
        <span class="text-white font-black text-lg">• Book<span class="text-yellow-400">Car</span></span>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="mb-6 bg-green-900/40 border border-green-800 text-green-400 text-sm font-semibold px-5 py-3 rounded-xl">
         {{ session('success') }}
    </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">

        {{-- Filter & Search (server-side) --}}
        <form method="GET" action="{{ route('admin.bookings') }}"
              class="px-6 py-4 border-b border-gray-800 flex flex-col sm:flex-row gap-3">

            {{-- Search --}}
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 pointer-events-none">🔍</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari no. booking, nama, atau mobil..."
                    class="w-full bg-gray-800 border border-gray-700 text-gray-300 text-sm rounded-xl pl-9 pr-4 py-2 focus:outline-none focus:border-yellow-400 placeholder-gray-600 transition"
                />
            </div>

            {{-- Filter Status --}}
            <div class="flex gap-2 flex-wrap items-center">
                @foreach(['all' => 'Semua', 'pending' => 'Pending', 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Batal'] as $val => $label)
                <button
                    type="submit"
                    name="status"
                    value="{{ $val }}"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition
                        {{ request('status', 'all') === $val
                            ? 'bg-yellow-400 text-gray-950 border-yellow-400'
                            : 'bg-gray-800 text-gray-400 border-gray-700 hover:border-yellow-400 hover:text-yellow-400' }}">
                    {{ $label }}
                </button>
                @endforeach

                {{-- Tombol Cari --}}
                <button type="submit"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-700 bg-gray-800 text-gray-400 hover:border-yellow-400 hover:text-yellow-400 transition">
                    Cari
                </button>

                {{-- Reset --}}
                @if(request('search') || request('status'))
                <a href="{{ route('admin.bookings') }}"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-700 bg-gray-800 text-gray-400 hover:border-red-400 hover:text-red-400 transition">
                    ✕ Reset
                </a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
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
                <tbody class="divide-y divide-gray-800">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-800/50 transition">

                        {{-- No. Booking --}}
                        <td class="px-6 py-4 text-yellow-400 font-mono font-bold">
                            {{ $booking->booking_number ?? '#' . $booking->id }}
                        </td>

                        {{-- Pemesan --}}
                        <td class="px-6 py-4 text-white">
                            {{ $booking->guest_name ?? $booking->user?->name ?? '-' }}
                            @if($booking->guest_phone ?? null)
                                <div class="text-gray-500 text-xs">{{ $booking->guest_phone }}</div>
                            @endif
                        </td>

                        {{-- Mobil --}}
                        <td class="px-6 py-4 text-gray-300">
                            {{ $booking->mobil?->nama ?? '-' }}
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-6 py-4 text-gray-300">
                            @if($booking->start_date && $booking->end_date)
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                <span class="text-gray-600">→</span>
                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                            @else
                                <span class="text-gray-600">-</span>
                            @endif
                        </td>

                        {{-- Badge Status --}}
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

                        {{-- Aksi --}}
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <select
                                    name="status"
                                    onchange="this.form.submit()"
                                    class="bg-gray-800 border border-gray-700 text-gray-300 text-xs rounded-lg px-2 py-1.5 focus:outline-none focus:border-yellow-400">
                                    @foreach(['pending', 'active', 'completed', 'cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($booking->status === $s)>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-600">
                            😕 Tidak ada booking yang cocok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($bookings->hasPages())
        <div class="px-6 py-4 border-t border-gray-800 flex items-center justify-between">
            <span class="text-gray-500 text-sm">
                Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} results
            </span>
            {{ $bookings->links() }}
        </div>
        @endif

    </div>
</div>

<style>
    .pagination {
        display: flex;
        align-items: center;
        gap: 4px;
        justify-content: flex-end;
    }
    .pagination > * {
        display: flex;
    }
    .pagination span[aria-current="page"] span,
    .pagination a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #374151;
        background-color: #1f2937;
        color: #9ca3af;
        text-decoration: none;
        transition: all 0.15s;
    }
    .pagination a:hover {
        border-color: #facc15;
        color: #facc15;
        background-color: #1f2937;
    }
    .pagination span[aria-current="page"] span {
        background-color: #facc15;
        border-color: #facc15;
        color: #030712;
    }
    .pagination span:not([aria-current]) span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #1f2937;
        background-color: #111827;
        color: #374151;
        cursor: not-allowed;
    }
</style>

@endsection