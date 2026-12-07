@php
    $selectedStatus = old('marital_status', $tenant->marital_status ?? \App\Models\Tenant::MARITAL_SINGLE);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-5 p-3.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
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
        <label for="name" class="sc-label">
            Nama Lengkap Penghuni <span class="text-red-600">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $tenant->name ?? '') }}"
            placeholder="Budi Santoso"
            class="sc-input"
        >
    </div>

    <div>
        <label for="phone" class="sc-label">
            Nomor HP / WhatsApp <span class="font-normal text-zinc-400">(Opsional)</span>
        </label>
        <input
            id="phone"
            name="phone"
            type="tel"
            inputmode="tel"
            value="{{ old('phone', $tenant->phone ?? '') }}"
            placeholder="081234567890"
            class="sc-input"
        >
    </div>

    {{-- Pilihan Status Pernikahan --}}
    <div>
        <span class="sc-label">
            Status Pernikahan <span class="text-red-600">*</span>
        </span>
        <div class="grid grid-cols-2 gap-2">
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="marital_status"
                    value="{{ \App\Models\Tenant::MARITAL_SINGLE }}"
                    class="peer sr-only marital-radio"
                    @checked($selectedStatus === \App\Models\Tenant::MARITAL_SINGLE)
                >
                <div class="py-2 px-3 rounded-md border border-zinc-200 text-center text-sm font-medium text-zinc-600 peer-checked:border-zinc-900 peer-checked:bg-zinc-900 peer-checked:text-zinc-50 transition">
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
                <div class="py-2 px-3 rounded-md border border-zinc-200 text-center text-sm font-medium text-zinc-600 peer-checked:border-zinc-900 peer-checked:bg-zinc-900 peer-checked:text-zinc-50 transition">
                    Menikah
                </div>
            </label>
        </div>
        <p class="mt-1.5 text-xs text-zinc-500">
            Belum menikah wajib KTP. Jika menikah, wajib Nama Pasangan, KTP, KK, dan Buku Nikah.
        </p>
    </div>

    {{-- Foto KTP --}}
    <div class="p-3.5 rounded-lg bg-zinc-50/80 border {{ $errors->has('ktp_file') ? 'border-red-500 bg-red-50/40' : 'border-zinc-200' }} space-y-2">
        <label for="ktp_file" class="block text-sm font-medium text-zinc-900">
            Foto KTP <span class="text-red-600">*</span>
            @if (isset($tenant) && $tenant->ktp_path)
                <span class="ml-1 text-xs font-medium px-2 py-0.5 rounded bg-zinc-200 text-zinc-800">Sudah ada</span>
            @endif
        </label>
        <input
            id="ktp_file"
            name="ktp_file"
            type="file"
            accept="image/*,.pdf"
            class="block w-full text-xs sm:text-sm text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-300 file:text-xs file:font-medium file:bg-white file:text-zinc-900 hover:file:bg-zinc-100"
        >
        @error('ktp_file')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @else
            <p class="text-xs text-zinc-500">Maks 5 MB (JPG/PNG/WEBP/PDF). Disimpan secara privat.</p>
        @enderror
    </div>

    {{-- Bagian Khusus Jika Menikah --}}
    <div id="married-fields" class="space-y-4 {{ $selectedStatus === \App\Models\Tenant::MARITAL_MARRIED ? '' : 'hidden' }}">
        <div>
            <label for="spouse_name" class="sc-label">
                Nama Pasangan <span class="text-red-600">*</span>
            </label>
            <input
                id="spouse_name"
                name="spouse_name"
                type="text"
                value="{{ old('spouse_name', $tenant->spouse_name ?? '') }}"
                placeholder="Siti Aminah"
                class="sc-input {{ $errors->has('spouse_name') ? 'border-red-500' : '' }}"
            >
            @error('spouse_name')
                <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-3.5 rounded-lg bg-zinc-50/80 border {{ $errors->has('kk_file') ? 'border-red-500 bg-red-50/40' : 'border-zinc-200' }} space-y-2">
            <label for="kk_file" class="block text-sm font-medium text-zinc-900">
                Foto Kartu Keluarga (KK) <span class="text-red-600">*</span>
                @if (isset($tenant) && $tenant->kk_path)
                    <span class="ml-1 text-xs font-medium px-2 py-0.5 rounded bg-zinc-200 text-zinc-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="kk_file"
                name="kk_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-300 file:text-xs file:font-medium file:bg-white file:text-zinc-900 hover:file:bg-zinc-100"
            >
            @error('kk_file')
                <p class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="p-3.5 rounded-lg bg-zinc-50/80 border {{ $errors->has('marriage_book_file') ? 'border-red-500 bg-red-50/40' : 'border-zinc-200' }} space-y-2">
            <label for="marriage_book_file" class="block text-sm font-medium text-zinc-900">
                Foto Buku Nikah <span class="text-red-600">*</span>
                @if (isset($tenant) && $tenant->marriage_book_path)
                    <span class="ml-1 text-xs font-medium px-2 py-0.5 rounded bg-zinc-200 text-zinc-800">Sudah ada</span>
                @endif
            </label>
            <input
                id="marriage_book_file"
                name="marriage_book_file"
                type="file"
                accept="image/*,.pdf"
                class="block w-full text-xs sm:text-sm text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-300 file:text-xs file:font-medium file:bg-white file:text-zinc-900 hover:file:bg-zinc-100"
            >
            @error('marriage_book_file')
                <p class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="sc-label">
            Catatan Tambahan <span class="font-normal text-zinc-400">(Opsional)</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="Bekerja di pabrik, kontak keluarga 081xxx"
            class="sc-input"
        >{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    <div class="pt-2">
        <button type="submit" class="sc-btn w-full h-10">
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
