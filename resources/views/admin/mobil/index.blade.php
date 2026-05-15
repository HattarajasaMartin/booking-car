@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-950 p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-white">Kelola Mobil</h1>
            <p class="text-gray-500 text-sm mt-1">Tambah, edit, dan hapus armada</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 text-sm hover:text-white transition">← Dashboard</a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="bg-green-900/30 border border-green-500/50 rounded-2xl px-5 py-3 mb-6 text-green-400 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-900/30 border border-red-500/50 rounded-2xl px-5 py-3 mb-6 text-red-400 text-sm">
        @foreach($errors->all() as $e) <div>⚠️ {{ $e }}</div> @endforeach
    </div>
    @endif

    {{-- Form Tambah Mobil --}}
    <div class="bg-gray-900 rounded-2xl border border-gray-800 p-6 mb-8">
        <h2 class="text-white font-bold mb-5">Tambah Mobil Baru</h2>
        <form action="{{ route('admin.mobil.store') }}" method="POST" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Nama Mobil</label>
                <input type="text" name="nama" placeholder="Honda CR-V"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400"
                    required>
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Tipe</label>
                <input type="text" name="tipe" placeholder="SUV"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400"
                    required>
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Icon (Emoji)</label>
                <input type="text" name="icon" placeholder="🚗"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Kursi</label>
                <input type="number" name="kursi" placeholder="5" min="1"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400"
                    required>
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Transmisi</label>
                <select name="transmisi"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400">
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Harga/Hari (Rp)</label>
                <input type="number" name="harga" placeholder="500000" min="0"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400"
                    required>
            </div>
            {{-- BARU: Kota --}}
            <div>
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Kota Asal</label>
                <select name="kota"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400">
                    <option value="">-- Pilih Kota --</option>
                    <option value="Jakarta">Jakarta</option>
                    <option value="Bandung">Bandung</option>
                    <option value="Surabaya">Surabaya</option>
                    <option value="Bali">Bali</option>
                    <option value="Yogyakarta">Yogyakarta</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1">Foto Mobil</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-yellow-400">
                <p class="text-gray-600 text-xs mt-1">JPG, PNG, WEBP. Maks 2MB. (Opsional)</p>
            </div>
            <div class="md:col-span-3">
                <button type="submit"
                    class="bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-bold px-6 py-2.5 rounded-xl text-sm transition">
                    + Tambah Mobil
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Mobil --}}
    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800">
            <h2 class="text-white font-bold">Daftar Armada ({{ $mobils->count() }})</h2>
        </div>
        <div class="divide-y divide-gray-800">
            @forelse($mobils as $mobil)
            <div class="p-5 flex items-center gap-5">

                {{-- Foto / Icon --}}
                <div class="w-20 h-16 rounded-xl overflow-hidden bg-gray-800 flex items-center justify-center flex-shrink-0">
                    @if($mobil->foto)
                        <img src="{{ asset('storage/' . $mobil->foto) }}"
                             alt="{{ $mobil->nama }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl">{{ $mobil->icon ?? '🚗' }}</span>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1">
                    <p class="text-white font-bold">{{ $mobil->nama }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">
                        {{ $mobil->tipe }} • {{ $mobil->kursi }} kursi • {{ $mobil->transmisi }}
                        @if($mobil->kota)
                            • 📍 {{ $mobil->kota }}
                        @endif
                    </p>
                    <p class="text-yellow-400 text-sm font-bold mt-1">
                        Rp {{ number_format($mobil->harga, 0, ',', '.') }}/hari
                    </p>
                </div>

                {{-- Aksi --}}
                <div class="flex items-center gap-2">
                    <button onclick="toggleFotoForm({{ $mobil->id }})"
                        class="bg-blue-900/40 hover:bg-blue-800/60 text-blue-400 border border-blue-800 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                        📷 Ganti Foto
                    </button>
                    <button onclick="toggleEditForm({{ $mobil->id }})"
                        class="bg-gray-800 hover:bg-gray-700 text-gray-300 border border-gray-700 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                        ✏️ Edit
                    </button>
                    <form action="{{ route('admin.mobil.destroy', $mobil->id) }}" method="POST"
                          onsubmit="return confirm('Hapus {{ $mobil->nama }}?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="bg-red-900/40 hover:bg-red-800/60 text-red-400 border border-red-800 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- Form Ganti Foto (hidden) --}}
            <div id="foto-form-{{ $mobil->id }}" class="hidden px-5 pb-5">
                <form action="{{ route('admin.mobil.update', $mobil->id) }}" method="POST"
                      enctype="multipart/form-data"
                      class="flex items-center gap-3 bg-gray-800 rounded-xl p-4">
                    @csrf @method('PATCH')
                    <input type="hidden" name="nama" value="{{ $mobil->nama }}">
                    <input type="hidden" name="tipe" value="{{ $mobil->tipe }}">
                    <input type="hidden" name="icon" value="{{ $mobil->icon }}">
                    <input type="hidden" name="kursi" value="{{ $mobil->kursi }}">
                    <input type="hidden" name="transmisi" value="{{ $mobil->transmisi }}">
                    <input type="hidden" name="harga" value="{{ $mobil->harga }}">
                    <input type="hidden" name="kota" value="{{ $mobil->kota }}">

                    <input type="file" name="foto" accept="image/*" required
                        class="flex-1 bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400">
                    <button type="submit"
                        class="bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-bold px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                        Upload Foto
                    </button>
                    <button type="button" onclick="toggleFotoForm({{ $mobil->id }})"
                        class="text-gray-500 hover:text-white text-sm transition">
                        Batal
                    </button>
                </form>
            </div>

            {{-- Form Edit (hidden) --}}
            <div id="edit-form-{{ $mobil->id }}" class="hidden px-5 pb-5">
                <form action="{{ route('admin.mobil.update', $mobil->id) }}" method="POST"
                      enctype="multipart/form-data"
                      class="grid grid-cols-2 md:grid-cols-3 gap-3 bg-gray-800 rounded-xl p-4">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Nama</label>
                        <input type="text" name="nama" value="{{ $mobil->nama }}"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Tipe</label>
                        <input type="text" name="tipe" value="{{ $mobil->tipe }}"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Icon</label>
                        <input type="text" name="icon" value="{{ $mobil->icon }}"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Kursi</label>
                        <input type="number" name="kursi" value="{{ $mobil->kursi }}"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Transmisi</label>
                        <select name="transmisi"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400">
                            <option value="Automatic" @selected($mobil->transmisi === 'Automatic')>Automatic</option>
                            <option value="Manual" @selected($mobil->transmisi === 'Manual')>Manual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Harga/Hari</label>
                        <input type="number" name="harga" value="{{ $mobil->harga }}"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400"
                            required>
                    </div>
                    {{-- BARU: Kota --}}
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Kota Asal</label>
                        <select name="kota"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400">
                            <option value="">-- Pilih Kota --</option>
                            <option value="Jakarta"     @selected($mobil->kota === 'Jakarta')>Jakarta</option>
                            <option value="Bandung"     @selected($mobil->kota === 'Bandung')>Bandung</option>
                            <option value="Surabaya"    @selected($mobil->kota === 'Surabaya')>Surabaya</option>
                            <option value="Bali"        @selected($mobil->kota === 'Bali')>Bali</option>
                            <option value="Yogyakarta"  @selected($mobil->kota === 'Yogyakarta')>Yogyakarta</option>
                        </select>
                    </div>
                    <div class="col-span-2 md:col-span-3 flex gap-3">
                        <button type="submit"
                            class="bg-yellow-400 hover:bg-yellow-300 text-gray-950 font-bold px-5 py-2 rounded-lg text-sm transition">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="toggleEditForm({{ $mobil->id }})"
                            class="text-gray-500 hover:text-white text-sm transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            @empty
            <div class="px-6 py-12 text-center text-gray-600">
                Belum ada mobil. Tambahkan mobil pertama kamu!
            </div>
            @endforelse
        </div>
    </div>

</div>

<script>
    function toggleFotoForm(id) {
        const el = document.getElementById('foto-form-' + id);
        el.classList.toggle('hidden');
    }
    function toggleEditForm(id) {
        const el = document.getElementById('edit-form-' + id);
        el.classList.toggle('hidden');
    }
</script>
@endsection