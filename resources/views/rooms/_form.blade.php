@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="room_number" class="mk-label">
            Nomor Kamar <span class="text-rose-600">*</span>
        </label>
        <input
            id="room_number"
            name="room_number"
            type="text"
            inputmode="numeric"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            placeholder="contoh: 1, 2, atau 15"
            class="mk-input"
        >
        <p class="mt-1.5 text-xs text-slate-500">Isi angka 1 sampai 99 saja (tanpa angka 0 di depan dan bukan minus).</p>
    </div>

    <div>
        <label for="monthly_price" class="mk-label">
            Harga Sewa per Bulan (Rupiah) <span class="text-rose-600">*</span>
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
            class="mk-input"
        >
        <p class="mt-1.5 text-xs text-slate-500">Tulis angka saja tanpa titik, minimal Rp 300.000 (contoh: 800000).</p>
    </div>

    @if (isset($room))
        @if ($room->activeRental)
            <label for="apply_to_active_rental"
                   class="flex items-start gap-3 p-4 rounded-xl bg-amber-50/70 border border-amber-200 cursor-pointer select-none">
                <input
                    id="apply_to_active_rental"
                    name="apply_to_active_rental"
                    type="checkbox"
                    value="1"
                    @checked(old('apply_to_active_rental'))
                    class="mt-0.5 w-5 h-5 rounded border-amber-400 text-emerald-700 focus:ring-emerald-600"
                >
                <div>
                    <div class="text-sm font-bold text-slate-900">
                        Terapkan harga baru ini juga untuk penghuni saat ini ({{ $room->activeRental->tenant->name }})
                    </div>
                    <div class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                        Biarkan kosong jika tarif {{ $room->activeRental->tenant->name }} tetap Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan. Riwayat pembayaran bulan lalu tidak berubah.
                    </div>
                </div>
            </label>

            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-900">
                Status kamar ini sedang <strong>Terisi</strong>. Untuk mengosongkannya, gunakan menu <strong>Keluar Kos</strong> pada data penyewaan.
            </div>
        @else
            <div>
                <label for="status" class="mk-label">Status Kamar</label>
                <select id="status" name="status" class="mk-input">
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
        <label for="notes" class="mk-label">
            Catatan Kamar <span class="font-normal text-slate-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Kamar mandi dalam, ada kipas angin"
            class="mk-input"
        >{{ old('notes', $room->notes ?? '') }}</textarea>
    </div>

    <div class="pt-1">
        <button type="submit" class="mk-btn-primary w-full py-3.5 text-base">
            {{ $submitLabel }}
        </button>
    </div>
</div>
