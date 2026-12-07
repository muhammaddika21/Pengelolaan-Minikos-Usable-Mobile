@if ($errors->any())
    <div role="alert" class="mb-5 p-3.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="room_number" class="sc-label">
            Nomor Kamar <span class="text-red-600">*</span>
        </label>
        <input
            id="room_number"
            name="room_number"
            type="text"
            inputmode="numeric"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            placeholder="1, 2, atau 15"
            class="sc-input"
        >
        <p class="mt-1.5 text-xs text-zinc-500">Angka 1 sampai 99 saja (tanpa 0 di depan dan bukan minus).</p>
    </div>

    <div>
        <label for="monthly_price" class="sc-label">
            Harga Sewa per Bulan (Rupiah) <span class="text-red-600">*</span>
        </label>
        <input
            id="monthly_price"
            name="monthly_price"
            type="number"
            inputmode="numeric"
            min="300000"
            step="1000"
            value="{{ old('monthly_price', $room->monthly_price ?? '') }}"
            placeholder="800000"
            class="sc-input"
        >
        <p class="mt-1.5 text-xs text-zinc-500">Angka tanpa titik, minimal Rp 300.000.</p>
    </div>

    @if (isset($room))
        @if ($room->activeRental)
            <label for="apply_to_active_rental"
                   class="flex items-start gap-3 p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 cursor-pointer select-none">
                <input
                    id="apply_to_active_rental"
                    name="apply_to_active_rental"
                    type="checkbox"
                    value="1"
                    @checked(old('apply_to_active_rental'))
                    class="mt-0.5 w-4 h-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900"
                >
                <div>
                    <div class="text-sm font-medium text-zinc-950">
                        Terapkan harga baru ini juga untuk penghuni saat ini ({{ $room->activeRental->tenant->name }})
                    </div>
                    <div class="text-xs text-zinc-500 mt-0.5">
                        Biarkan kosong jika tarif {{ $room->activeRental->tenant->name }} tetap Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan. Riwayat pembayaran bulan lalu tidak berubah.
                    </div>
                </div>
            </label>

            <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-xs text-zinc-600">
                Status kamar ini sedang <strong class="text-zinc-950">Terisi</strong>. Untuk mengosongkannya, gunakan tombol <strong class="text-zinc-950">Keluar Kos</strong> pada detail kamar.
            </div>
        @else
            <div>
                <label for="status" class="sc-label">Status Kamar</label>
                <select id="status" name="status" class="sc-input">
                    <option value="{{ \App\Models\Room::STATUS_AVAILABLE }}" @selected(old('status', $room->status) === \App\Models\Room::STATUS_AVAILABLE)>
                        Kosong (Siap Ditempati)
                    </option>
                    <option value="{{ \App\Models\Room::STATUS_MAINTENANCE }}" @selected(old('status', $room->status) === \App\Models\Room::STATUS_MAINTENANCE)>
                        Perbaikan (Belum Bisa Ditempati)
                    </option>
                </select>
            </div>
        @endif
    @endif

    <div>
        <label for="notes" class="sc-label">
            Catatan Kamar <span class="font-normal text-zinc-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="Kamar mandi dalam, ada kipas angin"
            class="sc-input"
        >{{ old('notes', $room->notes ?? '') }}</textarea>
    </div>

    <div class="pt-2">
        <button type="submit" class="sc-btn w-full h-10">
            {{ $submitLabel }}
        </button>
    </div>
</div>
