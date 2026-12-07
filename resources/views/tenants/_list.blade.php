@if ($search !== '')
    <div class="flex items-center justify-between text-xs sm:text-sm text-zinc-500">
        <span>Hasil pencarian untuk: <strong class="text-zinc-950">"{{ $search }}"</strong> ({{ $tenants->count() }})</span>
        <a href="{{ route('tenants.index') }}" data-ajax-reset-search class="font-medium text-zinc-950 underline underline-offset-4">
            Tampilkan Semua
        </a>
    </div>
@endif

{{-- Daftar Kartu Penghuni --}}
@if ($tenants->isEmpty())
    <div class="sc-card p-8 text-center">
        <p class="text-sm text-zinc-500">
            {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
        </p>
        @if ($search === '')
            <a href="{{ route('tenants.create') }}"
               class="sc-btn mt-4 h-9 px-4">
                + Tambah Penghuni Baru
            </a>
        @endif
    </div>
@else
    <div class="space-y-2.5">
        @foreach ($tenants as $tenant)
            <a href="{{ route('tenants.show', $tenant) }}"
               class="sc-card p-4 block hover:border-zinc-400 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-800 font-semibold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($tenant->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-base font-semibold tracking-tight text-zinc-950">{{ $tenant->name }}</div>
                            @if ($tenant->isMarried() && $tenant->spouse_name)
                                <div class="text-xs text-zinc-500">Pasangan: {{ $tenant->spouse_name }}</div>
                            @endif
                            <div class="text-xs text-zinc-500 mt-0.5">
                                {{ $tenant->phone ?: 'Nomor HP belum diisi' }}
                                &bull; {{ $tenant->maritalStatusLabel() }}
                            </div>
                        </div>
                    </div>

                    @if ($tenant->activeRental)
                        <span class="sc-badge shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Kamar {{ $tenant->activeRental->room->room_number }}
                        </span>
                    @else
                        <span class="sc-badge shrink-0 text-zinc-500">
                            Belum di kamar
                        </span>
                    @endif
                </div>

                <div class="mt-3 pt-2.5 border-t border-zinc-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 font-medium">KTP ✓</span>
                        @if ($tenant->isMarried())
                            <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 font-medium">KK ✓</span>
                            <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 font-medium">Buku Nikah ✓</span>
                        @endif
                    </div>
                    <span class="text-xs font-medium text-zinc-500">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
