@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $monthLabel = $today->locale('id')->translatedFormat('F Y');
        $alertCount = $overdueItems->count() + $dueSoonItems->count() + $unreturnedKeys->count();
        $hasAlerts = $alertCount > 0;
    @endphp

    <div class="space-y-5">
        {{-- Judul Halaman --}}
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Ringkasan Kos</h1>
        </div>

        {{-- Hero Card Pemasukan & Ringkasan Hunian (2 Tingkat, Sesuai Mockup Figma) --}}
        <div class="rounded-2xl bg-gradient-to-br from-emerald-700 via-emerald-700 to-emerald-800 p-5 text-white shadow-lg shadow-emerald-900/15">
            <div class="text-center">
                <div class="text-sm font-bold text-emerald-100">Total Pemasukan Bulan Ini</div>
                <div class="text-3xl font-extrabold tracking-tight mt-1">
                    Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                </div>
                <div class="text-xs text-emerald-100/90 mt-1.5">
                    <strong>{{ $paidActiveCount }}</strong> dari <strong>{{ $totalActiveRentals }}</strong> penghuni aktif sudah bayar
                </div>
            </div>

            <div class="border-t border-white/20 my-4"></div>

            <div class="grid grid-cols-2 divide-x divide-white/20">
                <a href="{{ route('tenants.index') }}" class="mk-tap block text-center px-2">
                    <div class="text-[13px] font-bold text-emerald-100">Total Penghuni</div>
                    <div class="text-xl font-extrabold text-white mt-0.5 leading-tight">{{ $totalActiveRentals }}</div>
                </a>
                <a href="{{ route('rooms.index') }}" class="mk-tap block text-center px-2">
                    <div class="text-[13px] font-bold text-emerald-100">Kamar Terisi</div>
                    <div class="text-xl font-extrabold text-white mt-0.5 leading-tight">{{ $occupiedRooms }}/{{ $totalRooms }}</div>
                </a>
            </div>
        </div>

        {{-- Aksi Cepat (1 Kontainer Putih, Ikon Seragam Soft Emerald) --}}
        <section aria-label="Aksi Cepat" class="space-y-2.5">
            <h2 class="text-base font-extrabold text-slate-900">Aksi Cepat</h2>
            @php
                $quickActions = [
                    [
                        'route' => route('rentals.create'),
                        'label' => 'Isi Kamar',
                        'icon' => 'ph-plus',
                    ],
                    [
                        'route' => route('payments.index'),
                        'label' => 'Catat Bayar',
                        'icon' => 'ph-wallet',
                    ],
                    [
                        'route' => route('tenants.create'),
                        'label' => 'Tambah Penghuni',
                        'icon' => 'ph-user-plus',
                    ],
                    [
                        'route' => route('rooms.create'),
                        'label' => 'Tambah Kamar',
                        'icon' => 'ph-door-open',
                    ],
                ];
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-2.5 py-3.5 grid grid-cols-4 gap-1">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['route'] }}"
                       class="mk-tap py-1 px-0.5 rounded-xl hover:bg-emerald-50/50 flex flex-col items-center justify-start text-center gap-1.5">
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0" aria-hidden="true">
                            <i class="ph-bold {{ $action['icon'] }} text-xl leading-none"></i>
                        </span>
                        <span class="text-[11px] sm:text-xs font-bold text-slate-800 leading-tight">{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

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

            {{-- 1. Telat Bayar --}}
            @foreach ($overdueItems as $item)
                @php
                    $rental = $item['rental'];
                    $waUrl = $rental->tenant->whatsappUrl();
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " (jatuh tempo tanggal {$rental->due_day}). Terima kasih.");
                @endphp
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs space-y-3">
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

                    <div class="grid {{ $waUrl ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-tap inline-flex items-center justify-center py-3 px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-sm sm:text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($waUrl)
                            <a href="{{ $waUrl }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap inline-flex items-center justify-center gap-1.5 py-3 px-3 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-sm sm:text-base font-bold">
                                <i class="ph-bold ph-whatsapp-logo text-lg leading-none" aria-hidden="true"></i>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 2. Mendekati Jatuh Tempo H-3 s/d Hari H --}}
            @foreach ($dueSoonItems as $item)
                @php
                    $rental = $item['rental'];
                    $waUrl = $rental->tenant->whatsappUrl();
                    $dueNote = match ($item['days_left']) {
                        0 => 'Jatuh Tempo Hari Ini',
                        1 => 'Jatuh Tempo Besok',
                        default => "Jatuh Tempo {$item['days_left']} Hari Lagi",
                    };
                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} bulan {$monthLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . " jatuh tempo tanggal {$rental->due_day}. Terima kasih.");
                @endphp
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs space-y-3">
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

                    <div class="grid {{ $waUrl ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-tap inline-flex items-center justify-center py-3 px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-sm sm:text-base font-bold">
                            Catat Bayar
                        </a>
                        @if ($waUrl)
                            <a href="{{ $waUrl }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap inline-flex items-center justify-center gap-1.5 py-3 px-3 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-sm sm:text-base font-bold">
                                <i class="ph-bold ph-whatsapp-logo text-lg leading-none" aria-hidden="true"></i>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- 3. Pengingat Kunci Belum Kembali --}}
            @foreach ($unreturnedKeys as $rental)
                @php
                    $waUrl = $rental->tenant->whatsappUrl();
                @endphp
                <div data-alert-card class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs space-y-3">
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

                    <div class="grid {{ $waUrl ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="dashboard">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="mk-tap w-full h-full inline-flex items-center justify-center py-3 px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm sm:text-base font-bold">
                                Kunci Kembali
                            </button>
                        </form>
                        @if ($waUrl)
                            <a href="{{ $waUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap inline-flex items-center justify-center gap-1.5 py-3 px-3 rounded-lg bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-sm sm:text-base font-bold">
                                <i class="ph-bold ph-whatsapp-logo text-lg leading-none" aria-hidden="true"></i>
                                <span>Chat WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
