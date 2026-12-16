@if ($search !== '')
    <div class="flex items-center justify-between text-sm text-slate-600">
        <span>Hasil pencarian untuk: <strong>"{{ $search }}"</strong> ({{ $tenants->count() }})</span>
        <a href="{{ route('tenants.index') }}" data-ajax-reset-search class="font-bold text-emerald-700 hover:underline">
            Tampilkan Semua
        </a>
    </div>
@endif

{{-- Daftar Kartu Penghuni --}}
@if ($tenants->isEmpty())
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-8 text-center">
        <p class="text-base text-slate-600">
            {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
        </p>
        @if ($search === '')
            <a href="{{ route('tenants.create') }}"
               class="mt-4 inline-block px-5 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold transition">
                + Tambah Penghuni Baru
            </a>
        @endif
    </div>
@else
    <div class="space-y-3">
        @foreach ($tenants as $tenant)
            <a href="{{ route('tenants.show', $tenant) }}"
               class="block bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-400 active:scale-[0.99] p-4 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="shrink-0 w-11 h-11 rounded-2xl {{ $tenant->activeRental ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center font-extrabold text-base">
                            {{ strtoupper(mb_substr($tenant->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-lg font-extrabold text-slate-900 truncate">{{ $tenant->name }}</div>
                            @if ($tenant->isMarried() && $tenant->spouse_name)
                                <div class="text-sm text-slate-600">Pasangan: {{ $tenant->spouse_name }}</div>
                            @endif
                            <div class="text-sm text-slate-500 mt-0.5">
                                {{ $tenant->phone ?: 'Nomor HP belum diisi' }}
                                &bull; {{ $tenant->maritalStatusLabel() }}
                            </div>
                        </div>
                    </div>

                    @if ($tenant->activeRental)
                        <span class="shrink-0 px-3 py-1 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-extrabold">
                            Kamar {{ $tenant->activeRental->room->room_number }}
                        </span>
                    @else
                        <span class="shrink-0 px-3 py-1 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold">
                            Belum di kamar
                        </span>
                    @endif
                </div>

                {{-- Ringkasan Dokumen --}}
                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-1.5 text-xs font-bold">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800">
                            KTP ✓
                        </span>
                        @if ($tenant->isMarried())
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800">
                                KK ✓
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800">
                                Buku Nikah ✓
                            </span>
                        @endif
                    </div>
                    <span class="text-sm font-bold text-emerald-700">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
