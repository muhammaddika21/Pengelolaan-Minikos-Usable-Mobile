{{-- Filter Status Segmented: Terisi / Kosong (Ketuk ulang untuk tampilkan semua) --}}
@php
    $isOccupiedActive = $statusFilter === \App\Models\Room::STATUS_OCCUPIED;
    $isAvailableActive = $statusFilter === \App\Models\Room::STATUS_AVAILABLE;
    $isMaintenanceActive = $statusFilter === \App\Models\Room::STATUS_MAINTENANCE;
@endphp

<div class="bg-white p-1.5 rounded-xl border border-slate-200/80 shadow-xs grid grid-cols-2 gap-1.5">
    <a href="{{ $isOccupiedActive ? route('rooms.index') : route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-lg text-center text-sm font-bold {{ $isOccupiedActive ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
    </a>
    <a href="{{ $isAvailableActive ? route('rooms.index') : route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
       data-ajax-nav
       class="mk-tap py-2.5 px-3 rounded-lg text-center text-sm font-bold {{ $isAvailableActive ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
    </a>
</div>

@if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $isMaintenanceActive)
    <div>
        <a href="{{ $isMaintenanceActive ? route('rooms.index') : route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
           data-ajax-nav
           class="mk-tap inline-block py-2 px-4 rounded-lg text-sm font-bold border {{ $isMaintenanceActive ? 'bg-slate-800 border-slate-800 text-white shadow-sm' : 'bg-white border-slate-200/80 text-slate-700 shadow-xs' }}">
            Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
        </a>
    </div>
@endif

{{-- Daftar Kartu Kamar (Grid 2 Kolom agar 14 Kamar Cepat Terlihat di HP) --}}
@if ($rooms->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-7 text-center space-y-2.5">
        <span class="mx-auto w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center" aria-hidden="true">
            <i class="ph-bold ph-door-open text-2xl leading-none"></i>
        </span>
        @if ($isOccupiedActive)
            <div class="text-lg font-extrabold text-slate-900">Belum ada kamar terisi</div>
            <p class="text-sm text-slate-500 leading-relaxed max-w-xs mx-auto">
                Belum ada terisi untuk saat ini.
            </p>
        @else
            <div class="text-lg font-extrabold text-slate-900">Belum ada kamar</div>
            <p class="text-sm text-slate-500 leading-relaxed max-w-xs mx-auto">
                Belum ada kamar pada kategori ini. Tambahkan kamar baru untuk mulai mengelola.
            </p>
            <div class="pt-1.5">
                <a href="{{ route('rooms.create') }}"
                   class="mk-tap inline-block px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
                    Tambah Kamar Baru
                </a>
            </div>
        @endif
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
