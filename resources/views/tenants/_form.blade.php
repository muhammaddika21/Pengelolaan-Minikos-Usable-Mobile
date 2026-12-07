@php
    $selectedStatus = old('marital_status', $tenant->marital_status ?? \App\Models\Tenant::MARITAL_SINGLE);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-5 p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
        <div class="font-semibold mb-1">Data belum lengkap, mohon periksa kembali:</div>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label for="name" class="ta-label">
            Nama Lengkap Penghuni <span class="text-error-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $tenant->name ?? '') }}"
            placeholder="contoh: Budi Santoso"
            class="ta-input"
        >
    </div>

    <div>
        <label for="phone" class="ta-label">
            Nomor HP / WhatsApp <span class="font-normal text-gray-400">(Opsional)</span>
        </label>
        <input
            id="phone"
            name="phone"
            type="tel"
            inputmode="tel"
            value="{{ old('phone', $tenant->phone ?? '') }}"
            placeholder="contoh: 081234567890"
            class="ta-input"
        >
    </div>

    {{-- Pilihan Status Pernikahan --}}
    <div>
        <span class="ta-label">
            Status Pernikahan <span class="text-error-600">*</span>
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
                <div class="py-2.5 px-3 rounded-lg border border-gray-300 text-center text-sm font-medium text-gray-700 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-600 peer-checked:font-semibold transition">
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
                <div class="py-2.5 px-3 rounded-lg border border-gray-300 text-center text-sm font-medium text-gray-700 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-600 peer-checked:font-semibold transition">
                    Menikah
                </div>
            </label>
        </div>
        <p class="mt-1.5 text-xs text-gray-500">
            Belum menikah wajib KTP. Jika menikah, wajib Nama Pasangan, KTP, KK, dan Buku Nikah.
        </p>
    </div>

    {{-- Foto KTP --}}
    <div class="p-4 rounded-xl bg-gray-50 border {{ $errors->has('ktp_file') ? 'border-error-600 bg-error-50/40' : 'border-gray-200' }} space-y-2">
        <label for="ktp_file" class="block text-sm font-medium text-gray-800">
            Foto KTP <span class="text-error-600">*</span>
            @if (isset($tenant) && $tenant->ktp_path)
                <span class="ml-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-success-50 text-success-700">Sudah ada</span>
            @endif
        </label>
        <input
            id="ktp_file"
            name="ktp_file"
            type="file"
            accept="image/*,.pdf"
            class="block w-full text-xs sm:text-sm text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-500 file:text-white hover:file:bg-brand-600"
        >
        @error('ktp_file')
            <p class="text-xs font-medium text-error-700">{{ $message }}</p>
        @else
            <p class="text-xs text-gray-500">Maks 5 MB (JPG/PNG/WEBP/PDF). Disimpan secara privat.</p>
        @enderror
    </div>

    {{-- Bagian Khusus Jika Menikah --}}
    <div id="married-fields" class="space-y-4 {{ $selectedStatus === \App\Models\Tenant::MARITAL_MARRIED ? '' : 'hidden' }}">
        <div>
            <label for="spouse_name" class="ta-label">
                Nama Pasangan <span class="text-error-600">*</span>
            </label>
            <input
                id="spouse_name"
                name="spouse_name"
                type="text"
                value="{{ old('spouse_name', $tenant->spouse_name ?? '') }}"
                placeholder="contoh: Siti Aminah"
                class="ta-input {{ $errors->has('spouse_name') ? 'border-error-600' : '' }}"
            >
            @error('spouse_name')
                <p class="mt-1 text-xs font-medium text-error-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-gray-50 border {{ $errors->has('kk_file') ? 'border-error-600 bg-error-50/40' : 'border-gray-200' }} space-y-2">
            <label for="kk_file" class="block text-sm font-medium text-gray-800">
                Foto Kartu Keluarga (KK) <span class="text-error-600">*</span>
                @if (isset($tenant) && $tenant->kk_path)
                    <span class="ml-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-success-50 text-success-700">Sudah ada</span>
                @endif
            </label>
            <input
                id="kk_file"
                name="kk_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-500 file:text-white hover:file:bg-brand-600"
            >
            @error('kk_file')
                <p class="text-xs font-medium text-error-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-4 rounded-xl bg-gray-50 border {{ $errors->has('marriage_book_file') ? 'border-error-600 bg-error-50/40' : 'border-gray-200' }} space-y-2">
            <label for="marriage_book_file" class="block text-sm font-medium text-gray-800">
                Foto Buku Nikah <span class="text-error-600">*</span>
                @if (isset($tenant) && $tenant->marriage_book_path)
                    <span class="ml-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-success-50 text-success-700">Sudah ada</span>
                @endif
            </label>
            <input
                id="marriage_book_file"
                name="marriage_book_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-500 file:text-white hover:file:bg-brand-600"
            >
            @error('marriage_book_file')
                <p class="text-xs font-medium text-error-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="ta-label">
            Catatan Tambahan <span class="font-normal text-gray-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="contoh: Bekerja di pabrik, kontak keluarga 081xxx"
            class="ta-input"
        >{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    <div class="pt-2">
        <button type="submit" class="ta-btn-primary w-full py-3 text-sm">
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
