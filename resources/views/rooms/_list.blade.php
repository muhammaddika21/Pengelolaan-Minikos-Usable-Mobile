{{-- TailAdmin Segmented Filter Tabs --}}
<div class="p-1 rounded-xl bg-gray-100 grid grid-cols-3 gap-1">
    <a href="{{ route('rooms.index') }}"
       data-ajax-nav
       class="py-2 px-3 rounded-lg text-center text-xs sm:text-sm font-medium transition {{ $statusFilter === null ? 'bg-white text-gray-900 shadow-xs font-semibold' : 'text-gray-500 hover:text-gray-800' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="py-2 px-3 rounded-lg text-center text-xs sm:text-sm font-medium transition {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-white text-gray-900 shadow-xs font-semibold' : 'text-gray-500 hover:text-gray-800' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="py-2 px-3 rounded-lg text-center text-xs sm:text-sm font-medium transition {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-white text-gray-900 shadow-xs font-semibold' : 'text-gray-500 hover:text-gray-800' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
    <div>
        <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border transition {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar --}}
@if ($rooms->isEmpty())
    <div class="ta-card p-8 text-center">
        <p class="text-sm text-gray-500">Belum ada kamar pada kategori ini.</p>
        <a href="{{ route('rooms.create') }}"
           class="ta-btn-primary mt-4 px-4 py-2.5 text-sm">
            + Tambah Kamar Baru
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @foreach ($rooms as $room)
            @php
                $badgeClasses = match ($room->status) {
                    \App\Models\Room::STATUS_OCCUPIED => 'bg-success-50 text-success-700',
                    \App\Models\Room::STATUS_AVAILABLE => 'bg-warning-50 text-warning-700',
                    \App\Models\Room::STATUS_MAINTENANCE => 'bg-gray-100 text-gray-700',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp

            <a href="{{ route('rooms.show', $room) }}"
               class="ta-card p-4 hover:border-brand-200 transition flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 font-bold text-sm flex items-center justify-center shrink-0 tabular-nums">
                            {{ $room->room_number }}
                        </div>
                        <div>
                            <div class="text-base font-semibold text-gray-900">
                                Kamar {{ $room->room_number }}
                            </div>
                            @if ($room->activeRental)
                                <div class="text-sm text-gray-700 font-medium mt-0.5">
                                    {{ $room->activeRental->tenant->name }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    Jatuh tempo tgl {{ $room->activeRental->due_day }}
                                </div>
                            @elseif ($room->status === \App\Models\Room::STATUS_MAINTENANCE)
                                <div class="text-xs text-gray-500 mt-0.5">
                                    Sedang dalam perbaikan
                                </div>
                            @else
                                <div class="text-xs text-gray-500 mt-0.5">
                                    Siap ditempati
                                </div>
                            @endif
                        </div>
                    </div>

                    <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClasses }}">
                        {{ $room->statusLabel() }}
                    </span>
                </div>

                <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                    <div class="text-base font-bold text-gray-900 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-gray-500">/ bln</span>
                    </div>
                    <span class="text-xs font-semibold text-brand-500">Detail &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
