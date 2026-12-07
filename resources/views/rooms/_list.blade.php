{{-- shadcn TabsList --}}
<div class="p-1 rounded-lg bg-zinc-100 grid grid-cols-3 gap-1">
    <a href="{{ route('rooms.index') }}"
       data-ajax-nav
       class="py-1.5 px-3 rounded-md text-center text-xs sm:text-sm transition {{ $statusFilter === null ? 'bg-white text-zinc-950 shadow-2xs font-medium' : 'text-zinc-500 hover:text-zinc-900' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="py-1.5 px-3 rounded-md text-center text-xs sm:text-sm transition {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-white text-zinc-950 shadow-2xs font-medium' : 'text-zinc-500 hover:text-zinc-900' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="py-1.5 px-3 rounded-md text-center text-xs sm:text-sm transition {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-white text-zinc-950 shadow-2xs font-medium' : 'text-zinc-500 hover:text-zinc-900' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
    <div>
        <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium border transition {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-zinc-900 border-zinc-900 text-zinc-50' : 'bg-white border-zinc-200 text-zinc-600' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar --}}
@if ($rooms->isEmpty())
    <div class="sc-card p-8 text-center">
        <p class="text-sm text-zinc-500">Belum ada kamar pada kategori ini.</p>
        <a href="{{ route('rooms.create') }}"
           class="sc-btn mt-4 h-9 px-4">
            + Tambah Kamar Baru
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @foreach ($rooms as $room)
            @php
                $dotColor = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-500',
                    \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-500',
                    \App\Models\Room::STATUS_MAINTENANCE => 'bg-zinc-400',
                    default => 'bg-zinc-400',
                };
            @endphp

            <a href="{{ route('rooms.show', $room) }}"
               class="sc-card p-4 hover:border-zinc-400 transition flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-base font-semibold tracking-tight text-zinc-950">
                            Kamar {{ $room->room_number }}
                        </div>
                        @if ($room->activeRental)
                            <div class="text-sm text-zinc-700 font-medium mt-0.5">
                                {{ $room->activeRental->tenant->name }}
                            </div>
                            <div class="text-xs text-zinc-500">
                                Jatuh tempo tgl {{ $room->activeRental->due_day }}
                            </div>
                        @elseif ($room->status === \App\Models\Room::STATUS_MAINTENANCE)
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Sedang dalam perbaikan
                            </div>
                        @else
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Siap ditempati
                            </div>
                        @endif
                    </div>

                    <span class="sc-badge shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                        {{ $room->statusLabel() }}
                    </span>
                </div>

                <div class="pt-3 border-t border-zinc-100 flex items-center justify-between">
                    <div class="text-sm font-semibold text-zinc-950 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-zinc-500">/ bln</span>
                    </div>
                    <span class="text-xs font-medium text-zinc-500">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
