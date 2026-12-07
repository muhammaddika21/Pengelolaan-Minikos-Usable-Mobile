@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="room_number" class="ta-label">
            Nomor Kamar <span class="text-error-600">*</span>
        </label>
        <input
            id="room_number"
            name="room_number"
            type="text"
            inputmode="numeric"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            placeholder="contoh: 1, 2, atau 15"
            class="ta-input"
        >
        <p class="mt-1.5 text-xs text-gray-500">Isi angka 1 sampai 99 saja (tanpa angka 0 di depan dan bukan minus).</p>
    </div>

    <div>
        <label for="monthly_price" class="ta-label">
            Harga Sewa per Bulan (Rupiah) <span class="text-error-600">*</span>
        </label>
        <input
            id="monthly_price"
            name="monthly_price"
            type="number"
            inputmode="numeric"
            min="300000"
            step="1000"
            value="{{ old('monthly_price', $room->monthly_price ?? '') }}"
            placeholder="contoh: 800000"
            class="ta-input"
        >
        <p class="mt-1.5 text-xs text-gray-500">Tulis angka saja tanpa titik, minimal Rp 300.000 (contoh: 800000).</p>
    </div>

    @if (isset($room))
        @if ($room->activeRental)
            <label for="apply_to_active_rental"
                   class="flex items-start gap-3 p-4 rounded-xl bg-warning-50 border border-warning-100 cursor-pointer select-none">
                <input
                    id="apply_to_active_rental"
                    name="apply_to_active_rental"
                    type="checkbox"
                    value="1"
                    @checked(old('apply_to_active_rental'))
                    class="mt-0.5 w-4.5 h-4.5 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                >
                <div>
                    <div class="text-sm font-semibold text-gray-900">
                        Terapkan harga baru ini juga untuk penghuni saat ini ({{ $room->activeRental->tenant->name }})
                    </div>
                    <div class="text-xs text-gray-600 mt-0.5">
                        Biarkan kosong jika tarif {{ $room->activeRental->tenant->name }} tetap Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan. Riwayat pembayaran bulan lalu tidak berubah.
                    </div>
                </div>
            </label>

            <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-600">
                Status kamar ini sedang <strong class="text-gray-900">Terisi</strong>. Untuk mengosongkannya, gunakan menu <strong class="text-gray-900">Keluar Kos</strong> pada detail kamar.
            </div>
        @else
            <div>
                <label for="status" class="ta-label">
                    Status Kamar
                </label>
                <select id="status" name="status" class="ta-input">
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
        <label for="notes" class="ta-label">
            Catatan Kamar <span class="font-normal text-gray-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Kamar mandi dalam, ada kipas angin"
            class="ta-input"
        >{{ old('notes', $room->notes ?? '') }}</textarea>
    </div>

    <div class="pt-2">
        <button type="submit" class="ta-btn-primary w-full py-3 text-sm">
            {{ $submitLabel }}
        </button>
    </div>
</div>
