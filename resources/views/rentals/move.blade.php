@extends('layouts.app')

@section('title', 'Pindah Kamar - ' . $rental->tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="mk-card p-5 space-y-5">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Pindah Kamar</h1>
                <p class="text-sm text-slate-600 mt-1">
                    <strong class="text-slate-900">{{ $rental->tenant->name }}</strong> pindah dari <strong class="text-slate-900">Kamar {{ $rental->room->room_number }}</strong>
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-950 text-sm">
                    Tidak ada kamar kosong lain yang tersedia untuk pindah saat ini.
                </div>
            @else
                <form method="POST" action="{{ route('rentals.move', $rental) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="new_room_id" class="mk-label">
                            Pilih Kamar Tujuan <span class="text-rose-600">*</span>
                        </label>
                        <select id="new_room_id" name="new_room_id" required class="mk-input">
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
                        <label for="move_date" class="mk-label">
                            Tanggal Pindah <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="move_date"
                            name="move_date"
                            type="date"
                            value="{{ old('move_date', now()->toDateString()) }}"
                            min="{{ $rental->start_date->toDateString() }}"
                            required
                            class="mk-input"
                        >
                    </div>

                    <div>
                        <label for="monthly_price" class="mk-label">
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
                            class="mk-input"
                        >
                    </div>

                    <div class="space-y-2.5">
                        <label for="keep_due_day" class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer select-none">
                            <input
                                id="keep_due_day"
                                name="keep_due_day"
                                type="checkbox"
                                value="1"
                                @checked(old('keep_due_day', true))
                                class="mt-0.5 w-4.5 h-4.5 rounded border-slate-300 text-emerald-700"
                            >
                            <span class="text-sm text-slate-700">
                                Tetap pakai tanggal jatuh tempo lama (<strong class="text-slate-900">tanggal {{ $rental->due_day }}</strong>)
                            </span>
                        </label>

                        <label for="old_key_returned" class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer select-none">
                            <input
                                id="old_key_returned"
                                name="old_key_returned"
                                type="checkbox"
                                value="1"
                                @checked(old('old_key_returned', true))
                                class="mt-0.5 w-4.5 h-4.5 rounded border-slate-300 text-emerald-700"
                            >
                            <span class="text-sm text-slate-700">
                                Kunci Kamar {{ $rental->room->room_number }} (lama) sudah dikembalikan
                            </span>
                        </label>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="mk-btn-primary w-full py-3.5 text-base">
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
