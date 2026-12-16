@extends('layouts.app')

@section('title', 'Isi Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ $selectedRoomId ? route('rooms.show', $selectedRoomId) : route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali
        </a>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-1">Masukkan Penghuni ke Kamar</h1>
            <p class="text-sm text-slate-500 mb-5">Tanggal masuk akan otomatis menjadi tanggal jatuh tempo tiap bulan.</p>

            @if ($errors->any())
                <div role="alert" class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 text-sm">
                    Semua kamar saat ini sedang terisi atau dalam perbaikan. Tidak ada kamar kosong yang bisa dipilih.
                </div>
            @elseif ($availableTenants->isEmpty())
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 text-sm space-y-3">
                    <p>Belum ada data penghuni yang kosong (belum menempati kamar). Tambah data penghuni baru dulu ya.</p>
                    <a href="{{ route('tenants.create') }}"
                       class="inline-block px-5 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
                        + Tambah Penghuni Baru
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('rentals.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="room_id" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Pilih Kamar Kosong
                        </label>
                        <select
                            id="room_id"
                            name="room_id"
                            required
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                            <option value="">-- Pilih Kamar --</option>
                            @foreach ($availableRooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    data-price="{{ $room->monthly_price }}"
                                    @selected((int) old('room_id', $selectedRoomId) === $room->id)
                                >
                                    Kamar {{ $room->room_number }} &mdash; Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bln
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="tenant_id" class="block text-sm font-bold text-slate-800">
                                Pilih Penghuni
                            </label>
                            <a href="{{ route('tenants.create') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                                + Penghuni Baru
                            </a>
                        </div>
                        <select
                            id="tenant_id"
                            name="tenant_id"
                            required
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                            <option value="">-- Pilih Penghuni --</option>
                            @foreach ($availableTenants as $tenant)
                                <option
                                    value="{{ $tenant->id }}"
                                    @selected((int) old('tenant_id', $selectedTenantId) === $tenant->id)
                                >
                                    {{ $tenant->name }}{{ $tenant->isMarried() ? ' (Menikah)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Tanggal Mulai Masuk
                        </label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ old('start_date', now()->toDateString()) }}"
                            required
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">Contoh: masuk tanggal 12 berarti jatuh tempo tiap tanggal 12 setiap bulan.</p>
                    </div>

                    <div>
                        <label for="monthly_price" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Harga Sewa per Bulan (Rupiah)
                        </label>
                        <input
                            id="monthly_price"
                            name="monthly_price"
                            type="number"
                            inputmode="numeric"
                            min="300000"
                            step="1000"
                            data-rupiah-preview="#rental-price-preview"
                            value="{{ old('monthly_price') }}"
                            placeholder="Otomatis mengikuti harga kamar"
                            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                        <div id="rental-price-preview" class="hidden mt-2 inline-flex items-center px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-extrabold text-emerald-800"></div>
                        <p class="mt-1.5 text-xs text-slate-500">Terisi otomatis saat memilih kamar. Bisa diubah jika ada harga kesepakatan khusus.</p>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Catatan <span class="font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            placeholder="contoh: Bawa motor 1"
                            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
                        Simpan &amp; Mulai Sewa
                    </button>
                </form>
            @endif
        </div>
    </div>

    <script>
        const roomSelect = document.getElementById('room_id');
        const priceInput = document.getElementById('monthly_price');

        function syncRoomPrice(force) {
            if (!roomSelect || !priceInput) return;
            const selected = roomSelect.options[roomSelect.selectedIndex];
            const price = selected ? selected.getAttribute('data-price') : '';
            if (price && (force || !priceInput.value)) {
                priceInput.value = price;
                priceInput.dispatchEvent(new Event('input'));
            }
        }

        if (roomSelect) {
            syncRoomPrice(false);
            roomSelect.addEventListener('change', () => syncRoomPrice(true));
        }
    </script>
@endsection
