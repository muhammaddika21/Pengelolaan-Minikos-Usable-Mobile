@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Kamar</h1>
                <p class="text-sm text-slate-600">Ketuk kamar untuk melihat detail atau ubah harga</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold shadow-xs transition">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Filter Status (Tombol Pill Mudah Diketuk) --}}
        <div class="grid grid-cols-3 gap-2">
            <a href="{{ route('rooms.index') }}"
               class="py-2.5 px-3 rounded-xl text-center text-sm font-bold border-2 transition {{ $statusFilter === null ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white border-slate-200 text-slate-700 hover:border-emerald-400' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
               class="py-2.5 px-3 rounded-xl text-center text-sm font-bold border-2 transition {{ $statusFilter === \App\Models\Room::STATUS_OCCUPIED ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white border-slate-200 text-slate-700 hover:border-emerald-400' }}">
                Terisi ({{ $counts[\App\Models\Room::STATUS_OCCUPIED] }})
            </a>
            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
               class="py-2.5 px-3 rounded-xl text-center text-sm font-bold border-2 transition {{ $statusFilter === \App\Models\Room::STATUS_AVAILABLE ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white border-slate-200 text-slate-700 hover:border-emerald-400' }}">
                Kosong ({{ $counts[\App\Models\Room::STATUS_AVAILABLE] }})
            </a>
        </div>

        @if ($counts[\App\Models\Room::STATUS_MAINTENANCE] > 0 || $statusFilter === \App\Models\Room::STATUS_MAINTENANCE)
            <div>
                <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_MAINTENANCE]) }}"
                   class="inline-block py-2 px-4 rounded-xl text-sm font-bold border-2 transition {{ $statusFilter === \App\Models\Room::STATUS_MAINTENANCE ? 'bg-slate-800 border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-700' }}">
                    Perbaikan ({{ $counts[\App\Models\Room::STATUS_MAINTENANCE] }})
                </a>
            </div>
        @endif

        {{-- Daftar Kartu Kamar --}}
        @if ($rooms->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center">
                <p class="text-base text-slate-600">Belum ada kamar pada kategori ini.</p>
                <a href="{{ route('rooms.create') }}"
                   class="mt-4 inline-block px-5 py-3 rounded-2xl bg-emerald-700 text-white text-base font-bold">
                    + Tambah Kamar Baru
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($rooms as $room)
                    @php
                        $badgeClasses = match ($room->status) {
                            \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                            \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-100 text-amber-900 border-amber-300',
                            \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-200 text-slate-800 border-slate-300',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp

                    <a href="{{ route('rooms.show', $room) }}"
                       class="block bg-white rounded-2xl border-2 border-slate-200 hover:border-emerald-500 active:bg-slate-50 p-4 shadow-xs transition">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xl font-bold text-slate-900">
                                    Kamar {{ $room->room_number }}
                                </div>
                                @if ($room->activeRental)
                                    <div class="text-base text-slate-700 font-medium mt-1">
                                        Penghuni: {{ $room->activeRental->tenant->name }}
                                    </div>
                                    <div class="text-sm text-slate-500 mt-0.5">
                                        Jatuh tempo setiap tanggal {{ $room->activeRental->due_day }}
                                    </div>
                                @elseif ($room->status === \App\Models\Room::STATUS_MAINTENANCE)
                                    <div class="text-base text-slate-600 mt-1">
                                        Sedang dalam perbaikan
                                    </div>
                                @else
                                    <div class="text-base text-slate-600 mt-1">
                                        Siap ditempati
                                    </div>
                                @endif
                            </div>

                            <span class="shrink-0 px-3 py-1.5 rounded-xl border text-sm font-bold {{ $badgeClasses }}">
                                {{ $room->statusLabel() }}
                            </span>
                        </div>

                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div class="text-lg font-extrabold text-emerald-800">
                                Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                                <span class="text-sm font-normal text-slate-500">/ bulan</span>
                            </div>
                            <span class="text-sm font-bold text-emerald-700">Detail &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
