@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $hasAlerts = $overdueItems->isNotEmpty() || $dueSoonItems->isNotEmpty() || $unreturnedKeys->isNotEmpty();
    @endphp

    <div class="space-y-5">
        {{-- Tanggal Hari Ini --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Ringkasan Kos</h1>
            <p class="text-base text-slate-600 mt-0.5">
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- 3 Kartu Ringkasan Kamar (Bisa Diketuk Langsung) --}}
        <div class="grid grid-cols-3 gap-3">
            <a href="{{ route('rooms.index') }}"
               class="bg-white rounded-2xl border-2 border-slate-200 hover:border-emerald-500 p-4 text-center shadow-xs transition">
                <div class="text-3xl font-extrabold text-slate-900">{{ $totalRooms }}</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">Total Kamar</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
               class="bg-emerald-50 rounded-2xl border-2 border-emerald-200 hover:border-emerald-500 p-4 text-center shadow-xs transition">
                <div class="text-3xl font-extrabold text-emerald-800">{{ $occupiedRooms }}</div>
                <div class="text-sm font-semibold text-emerald-800 mt-1">Terisi</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
               class="bg-amber-50 rounded-2xl border-2 border-amber-200 hover:border-amber-500 p-4 text-center shadow-xs transition">
                <div class="text-3xl font-extrabold text-amber-800">{{ $availableRooms }}</div>
                <div class="text-sm font-semibold text-amber-800 mt-1">Kosong</div>
            </a>
        </div>

        {{-- Kartu Pemasukan Bulan Berjalan --}}
        <a href="{{ route('payments.index') }}"
           class="block bg-white rounded-3xl border-2 border-emerald-200 hover:border-emerald-500 p-5 shadow-xs transition">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <div class="text-sm font-bold text-emerald-800">Pemasukan {{ $monthLabel }}</div>
                    <div class="text-3xl font-extrabold text-slate-900 mt-1">
                        Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                    </div>
                    <div class="text-base text-slate-600 mt-1">
                        <strong>{{ $paidActiveCount }}</strong> dari <strong>{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar
                    </div>
                </div>
                <span class="shrink-0 text-sm font-bold text-emerald-700">Lihat &rarr;</span>
            </div>
        </a>

        {{-- Bagian Perlu Perhatian Hari Ini --}}
        <section id="dashboard-alerts-section" class="space-y-3">
            <h2 class="text-lg font-bold text-slate-900">Perlu Perhatian Hari Ini</h2>

            <div id="dashboard-all-clear" class="bg-emerald-50 rounded-3xl border-2 border-emerald-200 p-5 {{ $hasAlerts ? 'hidden' : '' }}">
                <div class="text-lg font-bold text-emerald-900">Semua Aman ✓</div>
                <p class="text-base text-emerald-800 mt-1">
                    Tidak ada penghuni yang terlambat bayar, mendekati jatuh tempo, atau belum mengembalikan kunci hari ini.
                </p>
            </div>

            {{-- 1. Telat Bayar (Merah) --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="bg-red-50 rounded-2xl border-2 border-red-300 p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-lg bg-red-600 text-white text-xs font-bold mb-1.5">
                                Telat {{ $item['days_late'] }} Hari
                            </span>
                            <div class="text-lg font-bold text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-slate-700">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }} &bull;
                                <strong>Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="flex-1 py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="shrink-0 py-3 px-4 rounded-xl bg-white border-2 border-emerald-700 text-emerald-800 text-base font-bold">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 2. Mendekati Jatuh Tempo H-3 s/d Hari H (Kuning) --}}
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
                <div data-alert-card class="bg-amber-50 rounded-2xl border-2 border-amber-300 p-4 space-y-3">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-amber-600 text-white text-xs font-bold mb-1.5">
                            {{ $dueNote }}
                        </span>
                        <div class="text-lg font-bold text-slate-900">
                            Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                        </div>
                        <div class="text-sm text-slate-700">
                            Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }} &bull;
                            <strong>Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="flex-1 py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="shrink-0 py-3 px-4 rounded-xl bg-white border-2 border-emerald-700 text-emerald-800 text-base font-bold">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Pengingat Kunci Belum Kembali (Merah) --}}
            @foreach ($unreturnedKeys as $rental)
                <div data-alert-card class="bg-red-50 rounded-2xl border-2 border-red-300 p-4 space-y-3">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-red-700 text-white text-xs font-bold mb-1.5">
                            Kunci Belum Kembali
                        </span>
                        <div class="text-lg font-bold text-slate-900">
                            {{ $rental->tenant->name }} (eks Kamar {{ $rental->room->room_number }})
                        </div>
                        <div class="text-sm text-slate-700">
                            Keluar pada {{ $rental->end_date ? $rental->end_date->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold">
                                Kunci Sudah Kembali
                            </button>
                        </form>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="shrink-0 py-3 px-4 rounded-xl bg-white border-2 border-emerald-700 text-emerald-800 text-base font-bold">
                                Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
