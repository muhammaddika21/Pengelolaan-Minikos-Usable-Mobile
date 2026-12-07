@if ($search !== '')
    <div class="flex items-center justify-between text-xs sm:text-sm text-gray-500">
        <span>Hasil pencarian untuk: <strong class="text-gray-800">"{{ $search }}"</strong> ({{ $tenants->count() }})</span>
        <a href="{{ route('tenants.index') }}" data-ajax-reset-search class="font-semibold text-brand-500 hover:underline">
            Tampilkan Semua
        </a>
    </div>
@endif

{{-- Daftar Kartu Penghuni --}}
@if ($tenants->isEmpty())
    <div class="ta-card p-8 text-center">
        <p class="text-sm text-gray-500">
            {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
        </p>
        @if ($search === '')
            <a href="{{ route('tenants.create') }}"
               class="ta-btn-primary mt-4 px-4 py-2.5 text-sm">
                + Tambah Penghuni Baru
            </a>
        @endif
    </div>
@else
    <div class="space-y-3">
        @foreach ($tenants as $tenant)
            <a href="{{ route('tenants.show', $tenant) }}"
               class="ta-card p-4 block hover:border-brand-200 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-semibold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($tenant->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-base font-semibold text-gray-900">{{ $tenant->name }}</div>
                            @if ($tenant->isMarried() && $tenant->spouse_name)
                                <div class="text-xs text-gray-500">Pasangan: {{ $tenant->spouse_name }}</div>
                            @endif
                            <div class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                {{ $tenant->phone ?: 'Nomor HP belum diisi' }}
                                &bull; {{ $tenant->maritalStatusLabel() }}
                            </div>
                        </div>
                    </div>

                    @if ($tenant->activeRental)
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-success-50 text-success-700 text-xs font-semibold">
                            Kamar {{ $tenant->activeRental->room->room_number }}
                        </span>
                    @else
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                            Belum di kamar
                        </span>
                    @endif
                </div>

                {{-- Ringkasan Dokumen --}}
                <div class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-1.5 text-xs font-medium">
                        <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">
                            KTP ✓
                        </span>
                        @if ($tenant->isMarried())
                            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">
                                KK ✓
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">
                                Buku Nikah ✓
                            </span>
                        @endif
                    </div>
                    <span class="text-xs font-semibold text-brand-500">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
