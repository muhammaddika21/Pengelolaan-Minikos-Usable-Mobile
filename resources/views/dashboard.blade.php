@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $alertCount = $overdueItems->count() + $dueSoonItems->count() + $unreturnedKeys->count();
        $hasAlerts = $alertCount > 0;
        $paymentPercent = $totalActiveRentals > 0 ? (int) round(($paidActiveCount / $totalActiveRentals) * 100) : 0;
        $circumference = 2 * pi() * 30;
        $strokeOffset = $circumference * (1 - ($paymentPercent / 100));
    @endphp

    <div class="space-y-5">
        {{-- Tanggal Hari Ini --}}
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Ringkasan Kos</h1>
            <p class="text-sm font-medium text-slate-500 mt-0.5">
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- Hero Card Pemasukan Bulan Berjalan + Progress Ring (Adaptasi Figma dalam Emerald) --}}
        <div class="rounded-2xl bg-gradient-to-br from-emerald-700 via-emerald-700 to-emerald-800 p-5 text-white shadow-lg shadow-emerald-900/15">
            <div class="flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-emerald-100">Pemasukan {{ $monthLabel }}</div>
                    <div class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">
                        Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                    </div>
                    <div class="text-sm text-emerald-100/95 mt-1.5">
                        <strong>{{ $paidActiveCount }}</strong> dari <strong>{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar
                    </div>
                    <a href="{{ route('payments.index') }}"
                       class="mk-tap mt-4 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-white text-emerald-800 hover:bg-emerald-50 active:bg-emerald-100 text-sm font-bold shadow-xs">
                        <span>Lihat Tagihan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                {{-- Lingkaran Persentase Pembayaran --}}
                <div class="relative w-20 h-20 shrink-0 flex items-center justify-center" aria-label="Persentase pembayaran lunas {{ $paymentPercent }}%">
                    <svg class="w-20 h-20 -rotate-90" viewBox="0 0 72 72" aria-hidden="true">
                        <circle cx="36" cy="36" r="30" fill="none" stroke="currentColor" stroke-width="6.5" class="text-white/25" />
                        <circle cx="36" cy="36" r="30" fill="none" stroke="currentColor" stroke-width="6.5"
                                stroke-linecap="round"
                                stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($strokeOffset, 2, '.', '') }}"
                                style="--ring-circumference: {{ number_format($circumference, 2, '.', '') }}; --ring-offset: {{ number_format($strokeOffset, 2, '.', '') }};"
                                class="text-white mk-ring-fill" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center leading-none">
                        <span class="text-lg font-extrabold">{{ $paymentPercent }}%</span>
                        <span class="text-[10px] font-semibold text-emerald-100 mt-0.5">Lunas</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aksi Cepat (Pintasan 1-Ketuk ala Aplikasi Mobile) --}}
        <section aria-label="Aksi Cepat" class="space-y-2.5">
            <h2 class="text-base font-extrabold text-slate-900">Aksi Cepat</h2>
            @php
                $quickActions = [
                    [
                        'route' => route('rentals.create'),
                        'label' => 'Isi Kamar',
                        'boxClass' => 'bg-emerald-100 text-emerald-700',
                        'iconPath' => 'M12 4.5v15m7.5-7.5h-15',
                    ],
                    [
                        'route' => route('payments.index'),
                        'label' => 'Catat Bayar',
                        'boxClass' => 'bg-amber-100 text-amber-700',
                        'iconPath' => 'M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5',
                    ],
                    [
                        'route' => route('tenants.create'),
                        'label' => '+ Penghuni',
                        'boxClass' => 'bg-sky-100 text-sky-700',
                        'iconPath' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0',
                    ],
                    [
                        'route' => route('rooms.create'),
                        'label' => '+ Kamar',
                        'boxClass' => 'bg-slate-100 text-slate-700',
                        'iconPath' => 'M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2',
                    ],
                ];
            @endphp
            <div class="grid grid-cols-4 gap-2.5">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['route'] }}"
                       class="mk-tap bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-400 py-3 px-1.5 flex flex-col items-center justify-center text-center gap-2">
                        <span class="w-10 h-10 rounded-lg {{ $action['boxClass'] }} flex items-center justify-center" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['iconPath'] }}" />
                            </svg>
                        </span>
                        <span class="text-xs font-bold text-slate-800 leading-tight">{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 3 Kartu Ringkasan Kamar (Bisa Diketuk Langsung) --}}
        <div class="grid grid-cols-3 gap-3">
            <a href="{{ route('rooms.index') }}"
               class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-400 active:scale-[0.98] p-3.5 flex flex-col items-center text-center transition">
                <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center mb-2" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2" />
                    </svg>
                </span>
                <div class="text-2xl font-extrabold text-slate-900 leading-none">{{ $totalRooms }}</div>
                <div class="text-xs font-bold text-slate-600 mt-1.5">Total Kamar</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_OCCUPIED]) }}"
               class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-emerald-400 active:scale-[0.98] p-3.5 flex flex-col items-center text-center transition">
                <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center mb-2" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                    </svg>
                </span>
                <div class="text-2xl font-extrabold text-emerald-800 leading-none">{{ $occupiedRooms }}</div>
                <div class="text-xs font-bold text-emerald-800 mt-1.5">Terisi</div>
            </a>

            <a href="{{ route('rooms.index', ['status' => \App\Models\Room::STATUS_AVAILABLE]) }}"
               class="bg-white rounded-xl border border-slate-200/80 shadow-xs hover:border-amber-400 active:scale-[0.98] p-3.5 flex flex-col items-center text-center transition">
                <span class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center mb-2" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </span>
                <div class="text-2xl font-extrabold text-amber-800 leading-none">{{ $availableRooms }}</div>
                <div class="text-xs font-bold text-amber-800 mt-1.5">Kosong</div>
            </a>
        </div>

        {{-- Bagian Perlu Perhatian Hari Ini --}}
        <section id="dashboard-alerts-section" class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-extrabold text-slate-900">Perlu Perhatian Hari Ini</h2>
                <span id="dashboard-alerts-count"
                      class="{{ $hasAlerts ? '' : 'hidden' }} px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-extrabold">
                    {{ $alertCount }}
                </span>
            </div>

            <div id="dashboard-all-clear" class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-xs {{ $hasAlerts ? 'hidden' : '' }}">
                <div class="flex items-start gap-3.5">
                    <span class="shrink-0 w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg font-extrabold" aria-hidden="true">&#10003;</span>
                    <div>
                        <div class="text-lg font-bold text-emerald-950">Semua Aman ✓</div>
                        <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                            Tidak ada penghuni yang terlambat bayar, mendekati jatuh tempo, atau belum mengembalikan kunci hari ini.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 1. Telat Bayar (Aksen Merah Kiri) --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-red-500 p-4 shadow-xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-red-100 text-red-800 text-xs font-extrabold mb-1.5">
                                Telat {{ $item['days_late'] }} Hari
                            </span>
                            <div class="text-lg font-bold text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-slate-600 mt-0.5">
                                Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }} &bull;
                                <strong class="text-slate-900">Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-tap flex-1 py-3 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap shrink-0 inline-flex items-center gap-1.5 py-3 px-4 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-base font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 6l-3 1 1-3a9 9 0 113.998 2.998L6 20z" />
                                </svg>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 2. Mendekati Jatuh Tempo H-3 s/d Hari H (Aksen Kuning/Amber Kiri) --}}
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
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-amber-500 p-4 shadow-xs space-y-3">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 text-xs font-extrabold mb-1.5">
                            {{ $dueNote }}
                        </span>
                        <div class="text-lg font-bold text-slate-900">
                            Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                        </div>
                        <div class="text-sm text-slate-600 mt-0.5">
                            Jatuh tempo {{ $item['due_date']->locale('id')->translatedFormat('d F') }} &bull;
                            <strong class="text-slate-900">Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-tap flex-1 py-3 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap shrink-0 inline-flex items-center gap-1.5 py-3 px-4 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-base font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 6l-3 1 1-3a9 9 0 113.998 2.998L6 20z" />
                                </svg>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Pengingat Kunci Belum Kembali (Aksen Merah Kiri) --}}
            @foreach ($unreturnedKeys as $rental)
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-red-500 p-4 shadow-xs space-y-3">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-red-100 text-red-800 text-xs font-extrabold mb-1.5">
                            Kunci Belum Kembali
                        </span>
                        <div class="text-lg font-bold text-slate-900">
                            {{ $rental->tenant->name }} (eks Kamar {{ $rental->room->room_number }})
                        </div>
                        <div class="text-sm text-slate-600 mt-0.5">
                            Keluar pada {{ $rental->end_date ? $rental->end_date->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="flex gap-2.5">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="mk-tap w-full py-3 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold">
                                Kunci Sudah Kembali
                            </button>
                        </form>
                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap shrink-0 inline-flex items-center gap-1.5 py-3 px-4 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-base font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 6l-3 1 1-3a9 9 0 113.998 2.998L6 20z" />
                                </svg>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
