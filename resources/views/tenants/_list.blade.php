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
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8 text-center">
        <p class="text-base text-slate-600">
            {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
        </p>
        @if ($search === '')
            <a href="{{ route('tenants.create') }}"
               class="mt-4 inline-block px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold transition">
                + Tambah Penghuni Baru
            </a>
        @endif
    </div>
@else
    <div class="space-y-3">
        @foreach ($tenants as $tenant)
            <a href="{{ route('tenants.show', $tenant) }}"
               class="mk-tap flex items-center justify-between gap-3 bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-400 p-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="shrink-0 w-11 h-11 rounded-xl {{ $tenant->activeRental ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center font-extrabold text-base">
                        {{ strtoupper(mb_substr($tenant->name, 0, 1)) }}
                    </div>
                    <div class="text-lg font-extrabold text-slate-900 truncate">{{ $tenant->name }}</div>
                </div>

                <span class="shrink-0 text-sm font-bold text-emerald-700">Detail &rarr;</span>
            </a>
        @endforeach
    </div>
@endif
