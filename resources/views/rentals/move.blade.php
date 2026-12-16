@extends('layouts.app')

@section('title', 'Pindah Kamar - ' . $rental->tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-5">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pindah Kamar</h1>
                <p class="text-sm text-slate-600 mt-1">
                    <strong>{{ $rental->tenant->name }}</strong> pindah dari <strong>Kamar {{ $rental->room->room_number }}</strong>
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-2xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($availableRooms->isEmpty())
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 text-sm">
                    Tidak ada kamar kosong lain yang tersedia untuk pindah saat ini.
                </div>
            @else
                <form method="POST" action="{{ route('rentals.move', $rental) }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="new_room_id" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Pilih Kamar Tujuan
                        </label>
                        <select
                            id="new_room_id"
                            name="new_room_id"
                            required
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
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
                        <label for="move_date" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Tanggal Pindah
                        </label>
                        <input
                            id="move_date"
                            name="move_date"
                            type="date"
                            value="{{ old('move_date', now()->toDateString()) }}"
                            min="{{ $rental->start_date->toDateString() }}"
                            required
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="monthly_price" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Harga Sewa Kamar Baru (Rupiah)
                        </label>
                        <input
                            id="monthly_price"
                            name="monthly_price"
                            type="number"
                            inputmode="numeric"
                            min="300000"
                            step="1000"
                            data-rupiah-preview="#move-price-preview"
                            value="{{ old('monthly_price') }}"
                            placeholder="Otomatis mengikuti harga kamar baru"
                            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                        <div id="move-price-preview" class="hidden mt-2 inline-flex items-center px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-extrabold text-emerald-800"></div>
                    </div>

                    <div class="space-y-3">
                        <label for="keep_due_day" class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer select-none">
                            <input
                                id="keep_due_day"
                                name="keep_due_day"
                                type="checkbox"
                                value="1"
                                @checked(old('keep_due_day', true))
                                class="mt-0.5 w-5 h-5 rounded border-slate-400 text-emerald-700"
                            >
                            <span class="text-sm text-slate-800">
                                Tetap pakai tanggal jatuh tempo lama (<strong>tanggal {{ $rental->due_day }}</strong>)
                            </span>
                        </label>

                        <label for="old_key_returned" class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer select-none">
                            <input
                                id="old_key_returned"
                                name="old_key_returned"
                                type="checkbox"
                                value="1"
                                @checked(old('old_key_returned', true))
                                class="mt-0.5 w-5 h-5 rounded border-slate-400 text-emerald-700"
                            >
                            <span class="text-sm text-slate-800">
                                Kunci Kamar {{ $rental->room->room_number }} (lama) sudah dikembalikan
                            </span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
                        Simpan Pindah Kamar
                    </button>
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
                    newPriceInput.dispatchEvent(new Event('input'));
                }
            });
        }
    </script>
@endsection
