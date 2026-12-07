@extends('layouts.app')

@section('title', 'Isi Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ $selectedRoomId ? route('rooms.show', $selectedRoomId) : route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali
        </a>

        <div class="mk-card p-5">
            <h1 class="text-xl font-extrabold tracking-tight text-slate-900 mb-1">Masukkan Penghuni ke Kamar</h1>
            <p class="text-sm text-slate-500 mb-5">Tanggal masuk akan otomatis menjadi tanggal jatuh tempo tiap bulan.</p>

            @if ($errors->any())
                <div role="alert" class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-950 text-sm">
                    Semua kamar saat ini sedang terisi atau dalam perbaikan. Tidak ada kamar kosong yang bisa dipilih.
                </div>
            @elseif ($availableTenants->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-950 text-sm space-y-3">
                    <p>Belum ada data penghuni yang kosong (belum menempati kamar). Tambah data penghuni baru dulu ya.</p>
                    <a href="{{ route('tenants.create') }}"
                       class="mk-btn-primary px-4 py-2.5 text-sm">
                        + Tambah Penghuni Baru
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('rentals.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="room_id" class="mk-label">
                            Pilih Kamar Kosong <span class="text-rose-600">*</span>
                        </label>
                        <select id="room_id" name="room_id" required class="mk-input">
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
                            <label for="tenant_id" class="text-sm font-semibold text-slate-800">
                                Pilih Penghuni <span class="text-rose-600">*</span>
                            </label>
                            <a href="{{ route('tenants.create') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                                + Penghuni Baru
                            </a>
                        </div>
                        <select id="tenant_id" name="tenant_id" required class="mk-input">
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
                        <label for="start_date" class="mk-label">
                            Tanggal Mulai Masuk <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ old('start_date', now()->toDateString()) }}"
                            required
                            class="mk-input"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">Contoh: masuk tanggal 12 berarti jatuh tempo tiap tanggal 12 setiap bulan.</p>
                    </div>

                    <div>
                        <label for="monthly_price" class="mk-label">
                            Harga Sewa per Bulan (Rupiah)
                        </label>
                        <input
                            id="monthly_price"
                            name="monthly_price"
                            type="number"
                            inputmode="numeric"
                            min="300000"
                            step="1000"
                            value="{{ old('monthly_price') }}"
                            placeholder="Otomatis mengikuti harga kamar"
                            class="mk-input"
                        >
                        <p class="mt-1.5 text-xs text-slate-500">Terisi otomatis saat memilih kamar. Bisa diubah jika ada harga kesepakatan khusus.</p>
                    </div>

                    <div>
                        <label for="notes" class="mk-label">
                            Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            placeholder="contoh: Bawa motor 1"
                            class="mk-input"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="mk-btn-primary w-full py-3.5 text-base">
                            Simpan &amp; Mulai Sewa
                        </button>
                    </div>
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
            }
        }

        if (roomSelect) {
            syncRoomPrice(false);
            roomSelect.addEventListener('change', () => syncRoomPrice(true));
        }
    </script>
@endsection
