@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-base font-medium">
        {{ $errors->first() }}
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="room_number" class="block text-base font-bold text-slate-800 mb-2">
            Nomor / Nama Kamar
        </label>
        <input
            id="room_number"
            name="room_number"
            type="text"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            required
            placeholder="contoh: 01, 15, atau A1"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >
    </div>

    <div>
        <label for="monthly_price" class="block text-base font-bold text-slate-800 mb-2">
            Harga Sewa per Bulan (Rupiah)
        </label>
        <input
            id="monthly_price"
            name="monthly_price"
            type="number"
            inputmode="numeric"
            min="10000"
            step="1000"
            value="{{ old('monthly_price', $room->monthly_price ?? '') }}"
            required
            placeholder="contoh: 800000"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >
        <p class="mt-1.5 text-sm text-slate-500">Tulis angka saja tanpa titik, misalnya 800000 untuk Rp 800.000.</p>
    </div>

    @if (isset($room))
        @if ($room->activeRental)
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                Status kamar ini sedang <strong>Terisi</strong>. Untuk mengosongkannya, gunakan menu <strong>Keluar Kos</strong> pada data penyewaan.
            </div>
        @else
            <div>
                <label for="status" class="block text-base font-bold text-slate-800 mb-2">
                    Status Kamar
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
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
        <label for="notes" class="block text-base font-bold text-slate-800 mb-2">
            Catatan Kamar <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Kamar mandi dalam, ada kipas angin"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >{{ old('notes', $room->notes ?? '') }}</textarea>
    </div>

    <button
        type="submit"
        class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-sm transition">
        {{ $submitLabel }}
    </button>
</div>
