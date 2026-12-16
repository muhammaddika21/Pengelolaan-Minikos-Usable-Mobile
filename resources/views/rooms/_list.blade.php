{{-- Filter Status (Tombol Pill Mudah Diketuk) --}}
<div class="grid grid-cols-3 gap-2">
    <a href="{{ route('rooms.index') }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-xl text-center text-sm font-bold border {{ $statusFilter === null ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-xl text-center text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-xl text-center text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-emerald-700 border-emerald-700 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 hover:border-emerald-400 shadow-xs' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
    <div>
        <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="mk-tap inline-block py-2 px-4 rounded-xl text-sm font-bold border {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-slate-800 border-slate-800 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 shadow-xs' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar (Grid 2 Kolom agar 14 Kamar Cepat Terlihat di HP) --}}
@if ($rooms->isEmpty())
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-8 text-center">
        <p class="text-base text-slate-600">Belum ada kamar pada kategori ini.</p>
        <a href="{{ route('rooms.create') }}"
           class="mt-4 inline-block px-5 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold transition">
            + Tambah Kamar Baru
        </a>
    </div>
@else
    <div class="grid grid-cols-2 gap-3">
        @foreach ($rooms as $room)
            @php
                $topAccent = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'border-t-emerald-600',
                    \App\Models\Room::STATUS_AVAILABLE => 'border-t-amber-400',
                    \App\Models\Room::STATUS_MAINTENANCE => 'border-t-slate-400',
                    default => 'border-t-slate-300',
                };
                $badgeClasses = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-100 text-emerald-900',
                    \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-100 text-amber-900',
                    \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-200 text-slate-800',
                    default => 'bg-slate-100 text-slate-700',
                };
            @endphp

            <a href="{{ route('rooms.show', $room) }}"
               class="bg-white rounded-2xl border border-slate-200/80 border-t-4 {{ $topAccent }} hover:border-emerald-400 active:scale-[0.98] p-3.5 shadow-xs flex flex-col justify-between gap-3 transition">
                <div class="space-y-2">
                    <div class="flex items-start justify-between gap-1.5">
                        <div class="text-lg font-extrabold text-slate-900 leading-tight">
                            Kamar {{ $room->room_number }}
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-lg text-[11px] font-bold {{ $badgeClasses }}">
                            {{ $room->statusLabel() }}
                        </span>
                    </div>

                    @if ($room->activeRental)
                        <div>
                            <div class="text-sm font-bold text-slate-800 truncate">
                                {{ $room->activeRental->tenant->name }}
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Jatuh tempo tgl {{ $room->activeRental->due_day }}
                            </div>
                        </div>
                    @elseif ($room->status === \App\Models\Room::STATUS_MAINTENANCE)
                        <div class="text-sm text-slate-500">
                            Dalam perbaikan
                        </div>
                    @else
                        <div class="text-sm text-amber-800/90 font-medium">
                            Siap ditempati
                        </div>
                    @endif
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
