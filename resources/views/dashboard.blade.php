@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $hasAlerts = $overdueItems->isNotEmpty() || $dueSoonItems->isNotEmpty() || $unreturnedKeys->isNotEmpty();
        $paidPercent = $totalActiveRentals > 0 ? (int) round(($paidActiveCount / $totalActiveRentals) * 100) : 0;
    @endphp

    <div class="space-y-6">
        {{-- shadcn Header --}}
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Ringkasan Kos</h1>
            <p class="text-sm text-zinc-500 mt-0.5">
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- shadcn Metric Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            {{-- Revenue Card --}}
            <a href="{{ route('payments.index') }}"
               class="sc-card p-5 hover:border-zinc-400 transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-zinc-600">Pemasukan {{ $monthLabel }}</span>
                    <span class="text-xs font-medium text-zinc-500">Rekap &rarr;</span>
                </div>
                <div class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-950 tabular-nums">
                    Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                </div>
                <div class="mt-3 space-y-1.5">
                    <div class="flex items-center justify-between text-xs text-zinc-500">
                        <span><strong class="text-zinc-900">{{ $paidActiveCount }}</strong> dari <strong class="text-zinc-900">{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar</span>
                        <span class="font-medium text-zinc-700 tabular-nums">{{ $paidPercent }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-zinc-100 overflow-hidden">
                        <div class="h-full rounded-full bg-zinc-900 transition-all" style="width: {{ $paidPercent }}%"></div>
                    </div>
                </div>
            </a>

            {{-- Occupancy Grid --}}
            <div class="grid grid-cols-3 gap-2.5">
                <a href="{{ route('rooms.index') }}"
                   class="sc-card p-4 hover:border-zinc-400 transition flex flex-col justify-between">
                    <span class="text-xs font-medium text-zinc-500">Total Kamar</span>
                    <span class="mt-2 text-2xl font-bold tracking-tight text-zinc-950 tabular-nums">{{ $totalRooms }}</span>
                </a>

                <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
                   class="sc-card p-4 hover:border-zinc-400 transition flex flex-col justify-between">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Terisi
                    </span>
                    <span class="mt-2 text-2xl font-bold tracking-tight text-zinc-950 tabular-nums">{{ $occupiedRooms }}</span>
                </a>

                <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
                   class="sc-card p-4 hover:border-zinc-400 transition flex flex-col justify-between">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Kosong
                    </span>
                    <span class="mt-2 text-2xl font-bold tracking-tight text-zinc-950 tabular-nums">{{ $availableRooms }}</span>
                </a>
            </div>
        </div>

        {{-- Perlu Perhatian Hari Ini --}}
        <section id="dashboard-alerts-section" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold tracking-tight text-zinc-950">Perlu Perhatian Hari Ini</h2>
                @if ($hasAlerts)
                    <span class="sc-badge text-zinc-600">
                        {{ $overdueItems->count() + $dueSoonItems->count() + $unreturnedKeys->count() }} item
                    </span>
                @endif
            </div>

            <div id="dashboard-all-clear" class="sc-card p-5 {{ $hasAlerts ? 'hidden' : '' }}">
                <div class="text-sm font-semibold text-zinc-950">Semua Aman ✓</div>
                <p class="text-sm text-zinc-500 mt-1">
                    Tidak ada penghuni yang terlambat bayar, mendekati jatuh tempo, atau belum mengembalikan kunci hari ini.
                </p>
            </div>

            {{-- 1. Telat Bayar --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="sc-card p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-md bg-red-50 border border-red-200 px-2 py-0.5 text-xs font-medium text-red-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                Telat {{ $item['days_late'] }} Hari
                            </span>
                            <div class="text-base font-semibold text-zinc-950 mt-2">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-sm sm:text-base font-semibold text-zinc-950 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="sc-btn flex-1 h-9 px-4">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="sc-btn-outline shrink-0 h-9 px-3.5">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 2. Mendekati Jatuh Tempo --}}
            @foreach ($dueSoonItems as $item)
                @php
                    $rental = $item['rental'];
                    $dueNote = match ($item['days_left']) {
                        0 => 'Jatuh Tempo Hari Ini',
                        1 => 'Jatuh Tempo Besok',
                        default => "Jatuh Tempo {$item['days_left']} Hari Lagi",
                    };
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " jatuh tempo tanggal {$rental->due_day}. Terima kasih.");
                @endphp
                <div data-alert-card class="sc-card p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 border border-amber-200 px-2 py-0.5 text-xs font-medium text-amber-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                {{ $dueNote }}
                            </span>
                            <div class="text-base font-semibold text-zinc-950 mt-2">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-sm sm:text-base font-semibold text-zinc-950 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="sc-btn flex-1 h-9 px-4">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="sc-btn-outline shrink-0 h-9 px-3.5">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Kunci Belum Kembali --}}
            @foreach ($unreturnedKeys as $rental)
                <div data-alert-card class="sc-card p-4 space-y-3.5">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-red-50 border border-red-200 px-2 py-0.5 text-xs font-medium text-red-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                            Kunci Belum Kembali
                        </span>
                        <div class="text-base font-semibold text-zinc-950 mt-2">
                            {{ $rental->tenant->name }} (eks Kamar {{ $rental->room->room_number }})
                        </div>
                        <div class="text-xs text-zinc-500 mt-0.5">
                            Keluar pada {{ $rental->end_date ? $rental->end_date->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="sc-btn w-full h-9 px-4">
                                Kunci Sudah Kembali
                            </button>
                        </form>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="sc-btn-outline shrink-0 h-9 px-3.5">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
