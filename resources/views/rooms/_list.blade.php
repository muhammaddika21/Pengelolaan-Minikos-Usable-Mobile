{{-- Filter Status (Tombol Pill Mudah Diketuk) --}}
<div class="grid grid-cols-3 gap-2">
    <a href="{{ route('rooms.index') }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-lg text-center text-sm font-bold border {{ $statusFilter === null ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-lg text-center text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-lg text-center text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
    <div>
        <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="mk-tap inline-block py-2 px-4 rounded-lg text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-slate-800 border-slate-800 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 shadow-xs' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar (Grid 2 Kolom agar 14 Kamar Cepat Terlihat di HP) --}}
@if ($rooms->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8 text-center">
        <p class="text-base text-slate-600">Belum ada kamar pada kategori ini.</p>
        <a href="{{ route('rooms.create') }}"
           class="mt-4 inline-block px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold transition">
            + Tambah Kamar Baru
        </a>
    </div>
@else
    <div class="grid grid-cols-2 gap-3">
        @foreach ($rooms as $room)
            @php
                $badgeClasses = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-100 text-emerald-900',
                    \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-100 text-amber-900',
                    \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-200 text-slate-800',
                    default => 'bg-slate-100 text-slate-700',
                };
            @endphp

            <a href="{{ route('rooms.show', $room) }}"
               class="mk-tap bg-white rounded-xl border border-slate-200/80 hover:border-emerald-400 p-4 min-h-[128px] shadow-xs flex flex-col justify-between gap-6">
                <div class="flex items-start justify-between gap-1.5">
                    <div class="text-lg font-extrabold text-slate-900 leading-tight">
                        Kamar {{ $room->room_number }}
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-md text-[11px] font-bold {{ $badgeClasses }}">
                        {{ $room->statusLabel() }}
                    </span>
                </div>

                <div class="pt-2.5 border-t border-slate-100 flex items-baseline justify-between gap-1">
                    <div class="text-sm font-extrabold text-emerald-800">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}<span class="text-[11px] font-normal text-slate-400">/bln</span>
                    </div>
                    <span class="text-xs font-bold text-emerald-700" aria-hidden="true">&rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
