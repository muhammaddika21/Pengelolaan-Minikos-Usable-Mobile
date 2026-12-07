@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $hasAlerts = $overdueItems->isNotEmpty() || $dueSoonItems->isNotEmpty() || $unreturnedKeys->isNotEmpty();
        $paidPercent = $totalActiveRentals > 0 ? (int) round(($paidActiveCount / $totalActiveRentals) * 100) : 0;
    @endphp

    <div class="space-y-5">
        {{-- Tanggal Hari Ini --}}
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Ringkasan Kos</h1>
            <p class="text-sm font-medium text-slate-500 mt-0.5">
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- 3 Kartu Ringkasan Kamar (Putih Bersih + Indikator Warna Tegas) --}}
        <div class="grid grid-cols-3 gap-2.5">
            <a href="{{ route('rooms.index') }}"
               class="mk-card p-3.5 text-center hover:border-emerald-400 transition">
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalRooms }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-1 whitespace-nowrap">Total Kamar</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
               class="mk-card p-3.5 text-center hover:border-emerald-400 transition">
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $occupiedRooms }}</div>
                <div class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-slate-600 mt-1 whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    <span>Terisi</span>
                </div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
               class="mk-card p-3.5 text-center hover:border-emerald-400 transition">
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 tabular-nums">{{ $availableRooms }}</div>
                <div class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-slate-600 mt-1 whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Kosong</span>
                </div>
            </a>
        </div>

        {{-- Kartu Pemasukan Bulan Berjalan dengan Progress Bar Tipis --}}
        <a href="{{ route('payments.index') }}"
           class="mk-card block p-5 hover:border-emerald-400 transition">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-emerald-700">Pemasukan {{ $monthLabel }}</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 tabular-nums">
                        Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                    </div>
                </div>
                <span class="shrink-0 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                    Lihat &rarr;
                </span>
            </div>

            <div class="mt-4 space-y-1.5">
                <div class="flex items-center justify-between text-xs text-slate-600">
                    <span><strong class="text-slate-900">{{ $paidActiveCount }}</strong> dari <strong class="text-slate-900">{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar</span>
                    <span class="font-bold text-emerald-700 tabular-nums">{{ $paidPercent }}%</span>
                </div>
                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-600 transition-all" style="width: {{ $paidPercent }}%"></div>
                </div>
            </div>
        </a>

        {{-- Bagian Perlu Perhatian Hari Ini --}}
        <section id="dashboard-alerts-section" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Perlu Perhatian Hari Ini</h2>
                @if ($hasAlerts)
                    <span class="text-xs font-semibold text-slate-500">
                        {{ $overdueItems->count() + $dueSoonItems->count() + $unreturnedKeys->count() }} item
                    </span>
                @endif
            </div>

            <div id="dashboard-all-clear" class="mk-card border-l-4 border-l-emerald-600 p-5 {{ $hasAlerts ? 'hidden' : '' }}">
                <div class="text-base font-bold text-slate-900">Semua Aman ✓</div>
                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                    Tidak ada penghuni yang terlambat bayar, mendekati jatuh tempo, atau belum mengembalikan kunci hari ini.
                </p>
            </div>

            {{-- 1. Telat Bayar (Kartu Putih + Aksen Garis Kiri Merah) --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="mk-card border-l-4 border-l-rose-600 p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                                Telat {{ $item['days_late'] }} Hari
                            </span>
                            <div class="text-base font-bold text-slate-900 mt-1.5">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-base font-extrabold text-slate-900 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-btn-secondary shrink-0 py-2.5 px-4 text-sm">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 2. Mendekati Jatuh Tempo H-3 s/d Hari H (Aksen Garis Kiri Amber) --}}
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
                <div data-alert-card class="mk-card border-l-4 border-l-amber-500 p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                                {{ $dueNote }}
                            </span>
                            <div class="text-base font-bold text-slate-900 mt-1.5">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }}
                            </div>
                        </div>
                        <div class="text-base font-extrabold text-slate-900 tabular-nums shrink-0">
                            Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-btn-secondary shrink-0 py-2.5 px-4 text-sm">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Pengingat Kunci Belum Kembali (Aksen Garis Kiri Merah) --}}
            @foreach ($unreturnedKeys as $rental)
                <div data-alert-card class="mk-card border-l-4 border-l-rose-600 p-4 space-y-3.5">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                            Kunci Belum Kembali
                        </span>
                        <div class="text-base font-bold text-slate-900 mt-1.5">
                            {{ $rental->tenant->name }} <span class="font-semibold text-slate-500">(eks Kamar {{ $rental->room->room_number }})</span>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Keluar pada {{ $rental->end_date ? $rental->end_date->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="mk-btn-primary w-full py-2.5 px-4 text-sm">
                                Kunci Sudah Kembali
                            </button>
                        </form>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-btn-secondary shrink-0 py-2.5 px-4 text-sm">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
