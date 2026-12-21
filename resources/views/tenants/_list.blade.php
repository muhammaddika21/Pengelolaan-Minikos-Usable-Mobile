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
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-7 text-center space-y-2.5">
        <span class="mx-auto w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center" aria-hidden="true">
            <i class="ph-bold ph-users text-2xl leading-none"></i>
        </span>
        <div class="text-lg font-extrabold text-slate-900">
            {{ $search !== '' ? 'Penghuni tidak ditemukan' : 'Belum ada penghuni' }}
        </div>
        <p class="text-sm text-slate-500 leading-relaxed max-w-xs mx-auto">
            {{ $search !== '' ? 'Coba kata kunci nama lain atau tampilkan semua penghuni.' : 'Data penghuni yang Anda tambahkan akan muncul di daftar ini.' }}
        </p>
        @if ($search === '')
            <div class="pt-1.5">
                <a href="{{ route('tenants.create') }}"
                   class="mk-tap inline-block px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
                    Tambah Penghuni Baru
                </a>
            </div>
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
