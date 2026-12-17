@php
    $selectedStatus = old('marital_status', $tenant->marital_status ?? \App\Models\Tenant::MARITAL_SINGLE);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
        <div class="font-bold mb-1">Data belum lengkap, mohon periksa kembali:</div>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-bold text-slate-800 mb-1.5">
            Nama Lengkap Penghuni <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $tenant->name ?? '') }}"
            placeholder="contoh: Budi Santoso"
            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >
    </div>

    <div>
        <label for="phone" class="block text-sm font-bold text-slate-800 mb-1.5">
            Nomor HP / WhatsApp <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <input
            id="phone"
            name="phone"
            type="tel"
            inputmode="tel"
            value="{{ old('phone', $tenant->phone ?? '') }}"
            placeholder="contoh: 081234567890"
            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >
    </div>

    {{-- Pilihan Status Pernikahan (2 Tombol Radio Besar) --}}
    <div>
        <span class="block text-sm font-bold text-slate-800 mb-1.5">
            Status Pernikahan <span class="text-red-600">*</span>
        </span>
        <div class="grid grid-cols-2 gap-3">
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="marital_status"
                    value="{{ \App\Models\Tenant::MARITAL_SINGLE }}"
                    class="peer sr-only marital-radio"
                    @checked($selectedStatus === \App\Models\Tenant::MARITAL_SINGLE)
                >
                <div class="py-3.5 px-3 rounded-xl border-2 border-slate-200 bg-slate-50/40 text-center text-base font-bold text-slate-700 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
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
                <div class="py-3.5 px-3 rounded-xl border-2 border-slate-200 bg-slate-50/40 text-center text-base font-bold text-slate-700 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 peer-checked:text-emerald-900 transition">
                    Menikah
                </div>
            </label>
        </div>
        <p class="mt-1.5 text-xs text-slate-500">
            Belum menikah wajib KTP. Jika menikah, wajib Nama Pasangan, KTP, KK, dan Buku Nikah.
        </p>
    </div>

    {{-- Foto KTP (Selalu Wajib) --}}
    <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('ktp_file') ? 'border-red-300 bg-red-50/40' : 'border-slate-200/90' }} space-y-2.5">
        <label for="ktp_file" class="block text-sm font-bold text-slate-800">
            Foto KTP <span class="text-red-600">*</span>
            @if (isset($tenant) && $tenant->ktp_path)
                <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
            @endif
        </label>
        <div class="flex flex-wrap items-center gap-3">
            <input
                id="ktp_file"
                name="ktp_file"
                type="file"
                accept="image/*,.pdf"
                data-file-preview="#ktp-file-preview"
                data-file-label="#ktp-file-label"
                class="sr-only"
            >
            <label for="ktp_file"
                   class="mk-tap inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold cursor-pointer shadow-xs">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                <span>Unggah File</span>
            </label>
            <span id="ktp-file-label" class="text-sm text-slate-500 truncate max-w-[200px]">Belum ada file dipilih</span>
        </div>
        <div id="ktp-file-preview" class="hidden pt-1"></div>
        @error('ktp_file')
            <p class="text-sm font-semibold text-red-700">{{ $message }}</p>
        @else
            <p class="text-xs text-slate-500">Bisa langsung foto dari kamera HP atau pilih dari galeri (maks 5 MB). Disimpan aman secara privat.</p>
        @enderror
    </div>

    {{-- Bagian Khusus Jika Menikah (Semua Wajib) --}}
    <div id="married-fields" class="mk-swap-in space-y-4 {{ $selectedStatus === \App\Models\Tenant::MARITAL_MARRIED ? '' : 'hidden' }}">
        <div>
            <label for="spouse_name" class="block text-sm font-bold text-slate-800 mb-1.5">
                Nama Pasangan <span class="text-red-600">*</span>
            </label>
            <input
                id="spouse_name"
                name="spouse_name"
                type="text"
                value="{{ old('spouse_name', $tenant->spouse_name ?? '') }}"
                placeholder="contoh: Siti Aminah"
                class="w-full rounded-xl border {{ $errors->has('spouse_name') ? 'border-red-300' : 'border-slate-300' }} bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
            >
            @error('spouse_name')
                <p class="mt-1 text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('kk_file') ? 'border-red-300 bg-red-50/40' : 'border-slate-200/90' }} space-y-2.5">
            <label for="kk_file" class="block text-sm font-bold text-slate-800">
                Foto Kartu Keluarga (KK) <span class="text-red-600">*</span>
                @if (isset($tenant) && $tenant->kk_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <input
                    id="kk_file"
                    name="kk_file"
                    type="file"
                    accept="image/*,.pdf"
                    data-file-preview="#kk-file-preview"
                    data-file-label="#kk-file-label"
                    class="sr-only"
                >
                <label for="kk_file"
                       class="mk-tap inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold cursor-pointer shadow-xs">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Unggah File</span>
                </label>
                <span id="kk-file-label" class="text-sm text-slate-500 truncate max-w-[200px]">Belum ada file dipilih</span>
            </div>
            <div id="kk-file-preview" class="hidden pt-1"></div>
            @error('kk_file')
                <p class="text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border {{ $errors->has('marriage_book_file') ? 'border-red-300 bg-red-50/40' : 'border-slate-200/90' }} space-y-2.5">
            <label for="marriage_book_file" class="block text-sm font-bold text-slate-800">
                Foto Buku Nikah <span class="text-red-600">*</span>
                @if (isset($tenant) && $tenant->marriage_book_path)
                    <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Sudah ada</span>
                @endif
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <input
                    id="marriage_book_file"
                    name="marriage_book_file"
                    type="file"
                    accept="image/*,.pdf"
                    data-file-preview="#marriage-book-file-preview"
                    data-file-label="#marriage-book-file-label"
                    class="sr-only"
                >
                <label for="marriage_book_file"
                       class="mk-tap inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold cursor-pointer shadow-xs">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Unggah File</span>
                </label>
                <span id="marriage-book-file-label" class="text-sm text-slate-500 truncate max-w-[200px]">Belum ada file dipilih</span>
            </div>
            <div id="marriage-book-file-preview" class="hidden pt-1"></div>
            @error('marriage_book_file')
                <p class="text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
            Catatan Tambahan <span class="font-normal text-slate-500">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Bekerja di pabrik, kontak keluarga 081xxx"
            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
        >{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    <button
        type="submit"
        class="w-full py-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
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
