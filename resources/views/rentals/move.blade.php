@extends('layouts.app')

@section('title', 'Pindah Kamar - ' . $rental->tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="ta-card p-5 sm:p-6 space-y-5">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Pindah Kamar</h1>
                <p class="text-sm text-gray-600 mt-1">
                    <strong class="text-gray-900">{{ $rental->tenant->name }}</strong> pindah dari <strong class="text-gray-900">Kamar {{ $rental->room->room_number }}</strong>
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-xl bg-warning-50 border border-warning-100 text-warning-700 text-sm">
                    Tidak ada kamar kosong lain yang tersedia untuk pindah saat ini.
                </div>
            @else
                <form method="POST" action="{{ route('rentals.move', $rental) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="new_room_id" class="ta-label">
                            Pilih Kamar Tujuan <span class="text-error-600">*</span>
                        </label>
                        <select id="new_room_id" name="new_room_id" required class="ta-input">
                            <option value="">-- Pilih Kamar Baru --</option>
                            @foreach ($availableRooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    data-price="{{ $room->monthly_price }}"
                                    @selected((int) old('new_room_id') === $room->id)
                                >
                                    Kamar {{ $room->room_number }} &mdash; Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bln
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="move_date" class="ta-label">
                            Tanggal Pindah <span class="text-error-600">*</span>
                        </label>
                        <input
                            id="move_date"
                            name="move_date"
                            type="date"
                            value="{{ old('move_date', now()->toDateString()) }}"
                            min="{{ $rental->start_date->toDateString() }}"
                            required
                            class="ta-input"
                        >
                    </div>

                    <div>
                        <label for="monthly_price" class="ta-label">
                            Harga Sewa Kamar Baru (Rupiah)
                        </label>
                        <input
                            id="monthly_price"
                            name="monthly_price"
                            type="number"
                            inputmode="numeric"
                            min="300000"
                            step="1000"
                            value="{{ old('monthly_price') }}"
                            placeholder="Otomatis mengikuti harga kamar baru"
                            class="ta-input"
                        >
                    </div>

                    <div class="space-y-2.5">
                        <label for="keep_due_day" class="flex items-start gap-3 p-3.5 rounded-xl bg-gray-50 border border-gray-200 cursor-pointer select-none">
                            <input
                                id="keep_due_day"
                                name="keep_due_day"
                                type="checkbox"
                                value="1"
                                @checked(old('keep_due_day', true))
                                class="mt-0.5 w-4 h-4 rounded border-gray-300 text-brand-500"
                            >
                            <span class="text-sm text-gray-700">
                                Tetap pakai tanggal jatuh tempo lama (<strong class="text-gray-900">tanggal {{ $rental->due_day }}</strong>)
                            </span>
                        </label>

                        <label for="old_key_returned" class="flex items-start gap-3 p-3.5 rounded-xl bg-gray-50 border border-gray-200 cursor-pointer select-none">
                            <input
                                id="old_key_returned"
                                name="old_key_returned"
                                type="checkbox"
                                value="1"
                                @checked(old('old_key_returned', true))
                                class="mt-0.5 w-4 h-4 rounded border-gray-300 text-brand-500"
                            >
                            <span class="text-sm text-gray-700">
                                Kunci Kamar {{ $rental->room->room_number }} (lama) sudah dikembalikan
                            </span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="ta-btn-primary w-full py-3 text-sm">
                            Simpan Pindah Kamar
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        const newRoomSelect = document.getElementById('new_room_id');
        const newPriceInput = document.getElementById('monthly_price');

        if (newRoomSelect && newPriceInput) {
            newRoomSelect.addEventListener('change', function () {
                const selected = newRoomSelect.options[newRoomSelect.selectedIndex];
                const price = selected ? selected.getAttribute('data-price') : '';
                if (price) {
                    newPriceInput.value = price;
                }
            });
        }
    </script>
@endsection
