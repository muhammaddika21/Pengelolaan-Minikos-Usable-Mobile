@extends('layouts.app')

@section('title', 'Isi Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ $selectedRoomId ? route('rooms.show', $selectedRoomId) : route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali
        </a>

        <div class="ta-card p-5 sm:p-6">
            <h1 class="text-xl font-bold text-gray-900">Masukkan Penghuni ke Kamar</h1>
            <p class="text-sm text-gray-500 mt-0.5 mb-5">Tanggal masuk akan otomatis menjadi tanggal jatuh tempo tiap bulan.</p>

            @if ($errors->any())
                <div role="alert" class="mb-5 p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-xl bg-warning-50 border border-warning-100 text-warning-700 text-sm">
                    Semua kamar saat ini sedang terisi atau dalam perbaikan. Tidak ada kamar kosong yang bisa dipilih.
                </div>
            @elseif ($availableTenants->isEmpty())
                <div class="p-4 rounded-xl bg-warning-50 border border-warning-100 text-warning-700 text-sm space-y-3">
                    <p>Belum ada data penghuni yang kosong (belum menempati kamar). Tambah data penghuni baru dulu ya.</p>
                    <a href="{{ route('tenants.create') }}"
                       class="ta-btn-primary px-4 py-2.5 text-sm">
                        + Tambah Penghuni Baru
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('rentals.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="room_id" class="ta-label">
                            Pilih Kamar Kosong <span class="text-error-600">*</span>
                        </label>
                        <select id="room_id" name="room_id" required class="ta-input">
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
                            <label for="tenant_id" class="text-sm font-medium text-gray-700">
                                Pilih Penghuni <span class="text-error-600">*</span>
                            </label>
                            <a href="{{ route('tenants.create') }}" class="text-xs font-semibold text-brand-500 hover:underline">
                                + Penghuni Baru
                            </a>
                        </div>
                        <select id="tenant_id" name="tenant_id" required class="ta-input">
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
                        <label for="start_date" class="ta-label">
                            Tanggal Mulai Masuk <span class="text-error-600">*</span>
                        </label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ old('start_date', now()->toDateString()) }}"
                            required
                            class="ta-input"
                        >
                        <p class="mt-1.5 text-xs text-gray-500">Contoh: masuk tanggal 12 berarti jatuh tempo tiap tanggal 12 setiap bulan.</p>
                    </div>

                    <div>
                        <label for="monthly_price" class="ta-label">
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
                            class="ta-input"
                        >
                        <p class="mt-1.5 text-xs text-gray-500">Terisi otomatis saat memilih kamar. Bisa diubah jika ada harga kesepakatan khusus.</p>
                    </div>

                    <div>
                        <label for="notes" class="ta-label">
                            Catatan <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            placeholder="contoh: Bawa motor 1"
                            class="ta-input"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="ta-btn-primary w-full py-3 text-sm">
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
