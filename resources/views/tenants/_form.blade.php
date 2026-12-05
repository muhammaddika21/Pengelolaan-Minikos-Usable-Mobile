@php
    $selectedStatus = old('marital_status', $tenant->marital_status ?? \App\Models\Tenant::MARITAL_SINGLE);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-base font-medium">
        {{ $errors->first() }}
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="name" class="block text-base font-bold text-slate-800 mb-2">
            Nama Lengkap Penghuni
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $tenant->name ?? '') }}"
            required
            placeholder="contoh: Budi Santoso"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >
    </div>

    <div>
        <label for="phone" class="block text-base font-bold text-slate-800 mb-2">
            Nomor HP / WhatsApp <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <input
            id="phone"
            name="phone"
            type="tel"
            inputmode="tel"
            value="{{ old('phone', $tenant->phone ?? '') }}"
            placeholder="contoh: 081234567890"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >
    </div>

    {{-- Pilihan Status Pernikahan (2 Tombol Radio Besar) --}}
    <div>
        <span class="block text-base font-bold text-slate-800 mb-2">Status Pernikahan</span>
        <div class="grid grid-cols-2 gap-3">
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="marital_status"
                    value="{{ \App\Models\Tenant::MARITAL_SINGLE }}"
                    class="peer sr-only marital-radio"
                    @checked($selectedStatus === \App\Models\Tenant::MARITAL_SINGLE)
                >
                <div class="py-3.5 px-3 rounded-2xl border-2 border-slate-300 text-center text-base font-bold text-slate-700 peer-checked:border-emerald-700 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
                    Belum Menikah
                </div>
            </label>

            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="marital_status"
                    value="{{ \App\Models\Tenant::MARITAL_MARRIED }}"
                    class="peer sr-only marital-radio"
                    @checked($selectedStatus === \App\Models\Tenant::MARITAL_MARRIED)
                >
                <div class="py-3.5 px-3 rounded-2xl border-2 border-slate-300 text-center text-base font-bold text-slate-700 peer-checked:border-emerald-700 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
                    Menikah
                </div>
            </label>
        </div>
        <p class="mt-1.5 text-sm text-slate-500">
            Belum menikah cukup KTP. Jika menikah, tambah KK dan Buku Nikah.
        </p>
    </div>

    {{-- Foto KTP (Selalu Tampil) --}}
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
        <label for="ktp_file" class="block text-base font-bold text-slate-800">
            Foto KTP
            @if (isset($tenant) && $tenant->ktp_path)
                <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
            @endif
        </label>
        <input
            id="ktp_file"
            name="ktp_file"
            type="file"
            accept="image/*,.pdf"
            class="block w-full text-sm text-slate-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
        >
        <p class="text-xs text-slate-500">Bisa langsung foto dari kamera HP atau pilih dari galeri (maks 5 MB). Disimpan aman secara privat.</p>
    </div>

    {{-- Bagian Khusus Jika Menikah --}}
    <div id="married-fields" class="space-y-4 {{ $selectedStatus === \App\Models\Tenant::MARITAL_MARRIED ? '' : 'hidden' }}">
        <div>
            <label for="spouse_name" class="block text-base font-bold text-slate-800 mb-2">
                Nama Pasangan <span class="font-normal text-slate-500">(Opsional)</span>
            </label>
            <input
                id="spouse_name"
                name="spouse_name"
                type="text"
                value="{{ old('spouse_name', $tenant->spouse_name ?? '') }}"
                placeholder="contoh: Siti Aminah"
                class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
            >
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
            <label for="kk_file" class="block text-base font-bold text-slate-800">
                Foto Kartu Keluarga (KK)
                @if (isset($tenant) && $tenant->kk_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="kk_file"
                name="kk_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-sm text-slate-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
            >
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
            <label for="marriage_book_file" class="block text-base font-bold text-slate-800">
                Foto Buku Nikah
                @if (isset($tenant) && $tenant->marriage_book_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="marriage_book_file"
                name="marriage_book_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-sm text-slate-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
            >
        </div>
    </div>

    <div>
        <label for="notes" class="block text-base font-bold text-slate-800 mb-2">
            Catatan Tambahan <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Bekerja di pabrik, kontak keluarga 081xxx"
            class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
        >{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    <button
        type="submit"
        class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-sm transition">
        {{ $submitLabel }}
    </button>
</div>

<script>
    const radios = document.querySelectorAll('.marital-radio');
    const marriedFields = document.getElementById('married-fields');

    function syncMarriedFields() {
        const checked = document.querySelector('.marital-radio:checked');
        if (!marriedFields || !checked) return;
        marriedFields.classList.toggle('hidden', checked.value !== '{{ \App\Models\Tenant::MARITAL_MARRIED }}');
    }

    radios.forEach((radio) => radio.addEventListener('change', syncMarriedFields));
</script>
