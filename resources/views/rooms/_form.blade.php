@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="room_number" class="block text-sm font-bold text-slate-800 mb-1.5">
            Nomor Kamar <span class="text-red-600">*</span>
        </label>
        <input
            id="room_number"
            name="room_number"
            type="text"
            inputmode="numeric"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            placeholder="contoh: 1, 2, atau 15"
            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >
        <p class="mt-1.5 text-xs text-slate-500">Isi angka 1 sampai 99 saja (tanpa angka 0 di depan dan bukan minus).</p>
    </div>

    <div>
        <label for="monthly_price" class="block text-sm font-bold text-slate-800 mb-1.5">
            Harga Sewa per Bulan (Rupiah) <span class="text-red-600">*</span>
        </label>
        <input
            id="monthly_price"
            name="monthly_price"
            type="number"
            inputmode="numeric"
            min="300000"
            step="1000"
            data-rupiah-preview="#room-price-preview"
            value="{{ old('monthly_price', $room->monthly_price ?? '') }}"
            placeholder="contoh: 800000"
            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >
        <div id="room-price-preview" class="hidden mt-2 inline-flex items-center px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-extrabold text-emerald-800"></div>
        <p class="mt-1.5 text-xs text-slate-500">Tulis angka saja tanpa titik, minimal Rp 300.000 (contoh: 800000).</p>
    </div>

    @if (isset($room))
        @if ($room->activeRental)
            <label for="apply_to_active_rental"
                   class="flex items-start gap-3.5 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 cursor-pointer select-none">
                <input
                    id="apply_to_active_rental"
                    name="apply_to_active_rental"
                    type="checkbox"
                    value="1"
                    @checked(old('apply_to_active_rental'))
                    class="mt-0.5 w-6 h-6 rounded border-amber-500 text-emerald-700 focus:ring-emerald-600"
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

            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                Status kamar ini sedang <strong>Terisi</strong>. Untuk mengosongkannya, gunakan menu <strong>Keluar Kos</strong> pada data penyewaan.
            </div>
        @else
            <div>
                <label for="status" class="block text-sm font-bold text-slate-800 mb-1.5">
                    Status Kamar
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                >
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
        <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
            Catatan Kamar <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Kamar mandi dalam, ada kipas angin"
            class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >{{ old('notes', $room->notes ?? '') }}</textarea>
    </div>

    <button
        type="submit"
        class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
        {{ $submitLabel }}
    </button>
</div>
