{{-- Segmented Control Anti Patah Baris --}}
<div class="p-1 rounded-xl bg-slate-200/75 grid grid-cols-3 gap-1">
    <a href="{{ route('rooms.index') }}"
       data-ajax-nav
       class="py-2 px-2 rounded-lg text-center text-xs sm:text-sm whitespace-nowrap transition {{ $statusFilter === null ? 'bg-white text-emerald-800 font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="py-2 px-2 rounded-lg text-center text-xs sm:text-sm whitespace-nowrap transition {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-white text-emerald-800 font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="py-2 px-2 rounded-lg text-center text-xs sm:text-sm whitespace-nowrap transition {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-white text-emerald-800 font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
    <div>
        <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="inline-flex items-center py-1.5 px-3 rounded-lg text-xs font-semibold border transition whitespace-nowrap {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-slate-800 border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-600' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar --}}
@if ($rooms->isEmpty())
    <div class="mk-card p-8 text-center">
        <p class="text-sm text-slate-500">Belum ada kamar pada kategori ini.</p>
        <a href="{{ route('rooms.create') }}"
           class="mk-btn-primary mt-4 px-5 py-2.5 text-sm">
            + Tambah Kamar Baru
        </a>
    </div>
@else
    <div class="space-y-2.5">
        @foreach ($rooms as $room)
            @php
                $badgeClasses = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-50 text-amber-800 border-amber-200',
                    \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-100 text-slate-700 border-slate-200',
                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                };
            @endphp

            <a href="{{ route('rooms.show', $room) }}"
               class="mk-card block p-4 hover:border-emerald-400 active:bg-slate-50/70 transition">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-lg font-bold tracking-tight text-slate-900">
                            Kamar {{ $room->room_number }}
                        </div>
                        @if ($room->activeRental)
                            <div class="text-sm text-slate-700 font-medium mt-0.5">
                                Penghuni: {{ $room->activeRental->tenant->name }}
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Jatuh tempo setiap tanggal {{ $room->activeRental->due_day }}
                            </div>
                        @elseif ($room->status === \App\Models\Room::STATUS_MAINTENANCE)
                            <div class="text-sm text-slate-500 mt-0.5">
                                Sedang dalam perbaikan
                            </div>
                        @else
                            <div class="text-sm text-slate-500 mt-0.5">
                                Siap ditempati
                            </div>
                        @endif
                    </div>

                    <span class="shrink-0 px-2.5 py-1 rounded-full border text-xs font-bold {{ $badgeClasses }}">
                        {{ $room->statusLabel() }}
                    </span>
                </div>

                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div class="text-base font-extrabold text-emerald-700 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-slate-500">/ bulan</span>
                    </div>
                    <span class="text-xs font-bold text-emerald-700">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
