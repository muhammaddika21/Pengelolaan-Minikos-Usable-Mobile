@if ($search !== '')
    <div class="flex items-center justify-between text-xs sm:text-sm text-slate-500">
        <span>Hasil pencarian untuk: <strong class="text-slate-900">"{{ $search }}"</strong> ({{ $tenants->count() }})</span>
        <a href="{{ route('tenants.index') }}" data-ajax-reset-search class="font-bold text-emerald-700 hover:underline">
            Tampilkan Semua
        </a>
    </div>
@endif

{{-- Daftar Kartu Penghuni --}}
@if ($tenants->isEmpty())
    <div class="mk-card p-8 text-center">
        <p class="text-sm text-slate-500">
            {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
        </p>
        @if ($search === '')
            <a href="{{ route('tenants.create') }}"
               class="mk-btn-primary mt-4 px-5 py-2.5 text-sm">
                + Tambah Penghuni Baru
            </a>
        @endif
    </div>
@else
    <div class="space-y-2.5">
        @foreach ($tenants as $tenant)
            <a href="{{ route('tenants.show', $tenant) }}"
               class="mk-card block p-4 hover:border-emerald-400 active:bg-slate-50/70 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 font-bold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($tenant->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-lg font-bold tracking-tight text-slate-900">{{ $tenant->name }}</div>
                            @if ($tenant->isMarried() && $tenant->spouse_name)
                                <div class="text-xs text-slate-500">Pasangan: {{ $tenant->spouse_name }}</div>
                            @endif
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                {{ $tenant->phone ?: 'Nomor HP belum diisi' }}
                                &bull; {{ $tenant->maritalStatusLabel() }}
                            </div>
                        </div>
                    </div>

                    @if ($tenant->activeRental)
                        <span class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold whitespace-nowrap">
                            Kamar {{ $tenant->activeRental->room->room_number }}
                        </span>
                    @else
                        <span class="shrink-0 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold whitespace-nowrap">
                            Belum di kamar
                        </span>
                    @endif
                </div>

                {{-- Ringkasan Dokumen --}}
                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                            KTP ✓
                        </span>
                        @if ($tenant->isMarried())
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                                KK ✓
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                                Buku Nikah ✓
                            </span>
                        @endif
                    </div>
                    <span class="text-xs font-bold text-emerald-700">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
