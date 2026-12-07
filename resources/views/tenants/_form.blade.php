@php
    $selectedStatus = old('marital_status', $tenant->marital_status ?? \App\Models\Tenant::MARITAL_SINGLE);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
        <div class="font-bold mb-1">Data belum lengkap, mohon periksa kembali:</div>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="name" class="mk-label">
            Nama Lengkap Penghuni <span class="text-rose-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $tenant->name ?? '') }}"
            placeholder="contoh: Budi Santoso"
            class="mk-input"
        >
    </div>

    <div>
        <label for="phone" class="mk-label">
            Nomor HP / WhatsApp <span class="font-normal text-slate-400">(Opsional)</span>
        </label>
        <input
            id="phone"
            name="phone"
            type="tel"
            inputmode="tel"
            value="{{ old('phone', $tenant->phone ?? '') }}"
            placeholder="contoh: 081234567890"
            class="mk-input"
        >
    </div>

    {{-- Pilihan Status Pernikahan --}}
    <div>
        <span class="mk-label">
            Status Pernikahan <span class="text-rose-600">*</span>
        </span>
        <div class="grid grid-cols-2 gap-2.5">
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="marital_status"
                    value="{{ \App\Models\Tenant::MARITAL_SINGLE }}"
                    class="peer sr-only marital-radio"
                    @checked($selectedStatus === \App\Models\Tenant::MARITAL_SINGLE)
                >
                <div class="py-3 px-3 rounded-xl border border-slate-300 text-center text-sm font-bold text-slate-700 peer-checked:border-emerald-700 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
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
                <div class="py-3 px-3 rounded-xl border border-slate-300 text-center text-sm font-bold text-slate-700 peer-checked:border-emerald-700 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
                    Menikah
                </div>
            </label>
        </div>
        <p class="mt-1.5 text-xs text-slate-500">
            Belum menikah wajib KTP. Jika menikah, wajib Nama Pasangan, KTP, KK, dan Buku Nikah.
        </p>
    </div>

    {{-- Foto KTP (Selalu Wajib) --}}
    <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('ktp_file') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }} space-y-2">
        <label for="ktp_file" class="block text-sm font-bold text-slate-800">
            Foto KTP <span class="text-rose-600">*</span>
            @if (isset($tenant) && $tenant->ktp_path)
                <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah ada</span>
            @endif
        </label>
        <input
            id="ktp_file"
            name="ktp_file"
            type="file"
            accept="image/*,.pdf"
            class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
        >
        @error('ktp_file')
            <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
        @else
            <p class="text-xs text-slate-500">Bisa langsung foto dari kamera HP atau pilih dari galeri (maks 5 MB). Disimpan aman secara privat.</p>
        @enderror
    </div>

    {{-- Bagian Khusus Jika Menikah (Semua Wajib) --}}
    <div id="married-fields" class="space-y-4 {{ $selectedStatus === \App\Models\Tenant::MARITAL_MARRIED ? '' : 'hidden' }}">
        <div>
            <label for="spouse_name" class="mk-label">
                Nama Pasangan <span class="text-rose-600">*</span>
            </label>
            <input
                id="spouse_name"
                name="spouse_name"
                type="text"
                value="{{ old('spouse_name', $tenant->spouse_name ?? '') }}"
                placeholder="contoh: Siti Aminah"
                class="mk-input {{ $errors->has('spouse_name') ? 'border-rose-400' : '' }}"
            >
            @error('spouse_name')
                <p class="mt-1 text-xs font-semibold text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('kk_file') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }} space-y-2">
            <label for="kk_file" class="block text-sm font-bold text-slate-800">
                Foto Kartu Keluarga (KK) <span class="text-rose-600">*</span>
                @if (isset($tenant) && $tenant->kk_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="kk_file"
                name="kk_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
            >
            @error('kk_file')
                <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('marriage_book_file') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }} space-y-2">
            <label for="marriage_book_file" class="block text-sm font-bold text-slate-800">
                Foto Buku Nikah <span class="text-rose-600">*</span>
                @if (isset($tenant) && $tenant->marriage_book_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="marriage_book_file"
                name="marriage_book_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
            >
            @error('marriage_book_file')
                <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="mk-label">
            Catatan Tambahan <span class="font-normal text-slate-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Bekerja di pabrik, kontak keluarga 081xxx"
            class="mk-input"
        >{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    <div class="pt-1">
        <button type="submit" class="mk-btn-primary w-full py-3.5 text-base">
            {{ $submitLabel }}
        </button>
    </div>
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
