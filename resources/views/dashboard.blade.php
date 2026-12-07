@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $hasAlerts = $overdueItems->isNotEmpty() || $dueSoonItems->isNotEmpty() || $unreturnedKeys->isNotEmpty();
        $paidPercent = $totalActiveRentals > 0 ? (int) round(($paidActiveCount / $totalActiveRentals) * 100) : 0;
    @endphp

    <div class="space-y-6">
        {{-- TailAdmin Page Header --}}
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Ringkasan Kos</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- TailAdmin KPI Cards Grid --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <a href="{{ route('rooms.index') }}"
               class="ta-card p-4 hover:border-brand-200 transition">
                <div class="w-9 h-9 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center mb-3">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                    </svg>
                </div>
                <div class="text-xs font-medium text-gray-500">Total Kamar</div>
                <div class="mt-1 text-2xl font-bold text-gray-900 tabular-nums">{{ $totalRooms }}</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
               class="ta-card p-4 hover:border-brand-200 transition">
                <div class="w-9 h-9 rounded-xl bg-success-50 text-success-600 flex items-center justify-center mb-3">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="text-xs font-medium text-gray-500">Terisi</div>
                <div class="mt-1 text-2xl font-bold text-gray-900 tabular-nums">{{ $occupiedRooms }}</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
               class="ta-card p-4 hover:border-brand-200 transition">
                <div class="w-9 h-9 rounded-xl bg-warning-50 text-warning-600 flex items-center justify-center mb-3">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                    </svg>
                </div>
                <div class="text-xs font-medium text-gray-500">Kosong</div>
                <div class="mt-1 text-2xl font-bold text-gray-900 tabular-nums">{{ $availableRooms }}</div>
            </a>
        </div>

        {{-- TailAdmin Monthly Revenue Card --}}
        <a href="{{ route('payments.index') }}"
           class="ta-card p-5 block hover:border-brand-200 transition">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-medium text-gray-500">Pemasukan {{ $monthLabel }}</div>
                    <div class="mt-1.5 text-2xl sm:text-3xl font-bold text-gray-900 tabular-nums">
                        Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-50 text-brand-600 text-xs font-semibold">
                    Rekap &rarr;
                </span>
            </div>

            <div class="mt-4 space-y-2">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span><strong class="text-gray-800">{{ $paidActiveCount }}</strong> dari <strong class="text-gray-800">{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar</span>
                    <span class="font-semibold text-gray-700 tabular-nums">{{ $paidPercent }}%</span>
                </div>
                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                    <div class="h-full rounded-full bg-brand-500 transition-all" style="width: {{ $paidPercent }}%"></div>
                </div>
            </div>
        </a>

        {{-- TailAdmin Action List: Perlu Perhatian Hari Ini --}}
        <section id="dashboard-alerts-section" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Perlu Perhatian Hari Ini</h2>
                @if ($hasAlerts)
                    <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                        {{ $overdueItems->count() + $dueSoonItems->count() + $unreturnedKeys->count() }} item
                    </span>
                @endif
            </div>

            <div id="dashboard-all-clear" class="ta-card p-5 {{ $hasAlerts ? 'hidden' : '' }}">
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-full bg-success-50 text-success-600 flex items-center justify-center shrink-0 font-bold text-sm">&#10003;</span>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">Semua Aman ✓</div>
                        <p class="text-sm text-gray-500 mt-0.5">
                            Tidak ada penghuni yang terlambat bayar, mendekati jatuh tempo, atau belum mengembalikan kunci hari ini.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 1. Telat Bayar --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="ta-card p-4 sm:p-5 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-50 text-error-700 text-xs font-semibold">
                                Telat {{ $item['days_late'] }} Hari
                            </span>
                            <div class="text-base font-semibold text-gray-900 mt-2">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-gray-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-base font-bold text-gray-900 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="ta-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="ta-btn-secondary shrink-0 py-2.5 px-4 text-sm">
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
                <div data-alert-card class="ta-card p-4 sm:p-5 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-50 text-warning-700 text-xs font-semibold">
                                {{ $dueNote }}
                            </span>
                            <div class="text-base font-semibold text-gray-900 mt-2">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-gray-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-base font-bold text-gray-900 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="ta-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="ta-btn-secondary shrink-0 py-2.5 px-4 text-sm">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Kunci Belum Kembali --}}
            @foreach ($unreturnedKeys as $rental)
                <div data-alert-card class="ta-card p-4 sm:p-5 space-y-4">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-error-50 text-error-700 text-xs font-semibold">
                            Kunci Belum Kembali
                        </span>
                        <div class="text-base font-semibold text-gray-900 mt-2">
                            {{ $rental->tenant->name }} (eks Kamar {{ $rental->room->room_number }})
                        </div>
                        <div class="text-sm text-gray-500 mt-0.5">
                            Keluar pada {{ $rental->end_date ? $rental->end_date->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="ta-btn-primary w-full py-2.5 px-4 text-sm">
                                Kunci Sudah Kembali
                            </button>
                        </form>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="ta-btn-secondary shrink-0 py-2.5 px-4 text-sm">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
