@php
    $periodLabel = $periodStart->locale('id')->translatedFormat('F Y');
@endphp

{{-- Header & Navigasi Bulan --}}
<div class="mk-card p-5 space-y-4">
    <div class="flex items-center justify-between gap-2">
        <a href="{{ route('payments.index', ['tahun' => $prevPeriod->year, 'bulan' => $prevPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan sebelumnya"
           class="mk-btn-secondary px-3.5 py-2 text-sm">
            &larr;
        </a>
        <div class="text-center">
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">{{ $periodLabel }}</h1>
            <div class="text-xs text-slate-500">Rekap Pembayaran Sewa</div>
        </div>
        <a href="{{ route('payments.index', ['tahun' => $nextPeriod->year, 'bulan' => $nextPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan berikutnya"
           class="mk-btn-secondary px-3.5 py-2 text-sm">
            &rarr;
        </a>
    </div>

    <div class="pt-3.5 border-t border-slate-100 flex items-end justify-between gap-3">
        <div>
            <div class="text-xs font-bold uppercase tracking-wide text-emerald-700">Pemasukan {{ $periodLabel }}</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-0.5 tabular-nums">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
        </div>
        <div class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800">{{ $paidItems->count() }} Lunas</span>
            <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800">{{ $unpaidItems->count() }} Belum</span>
        </div>
    </div>
</div>

{{-- Segmented Control Anti Patah Baris --}}
<div class="p-1 rounded-xl bg-slate-200/75 grid grid-cols-2 gap-1">
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'unpaid']) }}"
       data-ajax-nav
       class="py-2.5 px-3 rounded-lg text-center text-xs sm:text-sm whitespace-nowrap transition {{ $tab === 'unpaid' ? 'bg-white text-amber-800 font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900' }}">
        Belum Bayar ({{ $unpaidItems->count() }})
    </a>
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'paid']) }}"
       data-ajax-nav
       class="py-2.5 px-3 rounded-lg text-center text-xs sm:text-sm whitespace-nowrap transition {{ $tab === 'paid' ? 'bg-white text-emerald-800 font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900' }}">
        Sudah Lunas ({{ $paidItems->count() }})
    </a>
</div>

{{-- Konten Tab: Belum Bayar --}}
@if ($tab === 'unpaid')
    @if ($unpaidItems->isEmpty())
        <div class="mk-card border-l-4 border-l-emerald-600 p-6 text-center">
            <div class="text-base font-bold text-slate-900">Semua sudah lunas!</div>
            <p class="text-sm text-slate-600 mt-1">
                Tidak ada tagihan yang belum dibayar untuk {{ $periodLabel }}.
            </p>
        </div>
    @else
        <div class="space-y-2.5">
            @foreach ($unpaidItems as $item)
                @php
                    $rental = $item['rental'];
                    $status = $item['billing_status'];
                    $dueDate = $item['due_date'];

                    $leftAccent = match ($status) {
                        'overdue' => 'border-l-4 border-l-rose-600',
                        'due_soon' => 'border-l-4 border-l-amber-500',
                        default => '',
                    };
                    $badgeStyle = match ($status) {
                        'overdue' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'due_soon' => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    $badgeLabel = match ($status) {
                        'overdue' => 'Telat Bayar',
                        'due_soon' => 'Jatuh Tempo Dekat',
                        default => 'Belum Jatuh Tempo',
                    };

                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} untuk bulan {$periodLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . ". Terima kasih.");
                @endphp

                <div class="mk-card p-4 space-y-3.5 {{ $leftAccent }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base sm:text-lg font-bold tracking-tight text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                Jatuh tempo: <strong class="text-slate-800">{{ $dueDate->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-base font-extrabold text-emerald-700 mt-1.5 tabular-nums">
                                Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-full border text-xs font-bold whitespace-nowrap {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Sudah Bayar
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
        </div>
    @endif
@else
    {{-- Konten Tab: Sudah Lunas --}}
    @if ($paidItems->isEmpty())
        <div class="mk-card p-8 text-center">
            <p class="text-sm text-slate-500">Belum ada pembayaran yang tercatat untuk {{ $periodLabel }}.</p>
        </div>
    @else
        <div class="space-y-2.5">
            @foreach ($paidItems as $item)
                @php
                    $rental = $item['rental'];
                    $payment = $item['payment'];
                @endphp

                <div class="mk-card border-l-4 border-l-emerald-600 p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base sm:text-lg font-bold tracking-tight text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                Dibayar: <strong class="text-slate-800">{{ $payment->paid_at->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-base font-extrabold text-emerald-700 mt-1.5 tabular-nums">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                            @if ($payment->notes)
                                <div class="text-xs text-slate-500 mt-1">Catatan: {{ $payment->notes }}</div>
                            @endif
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold whitespace-nowrap">
                            Lunas ✓
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                        @if ($payment->proof_path)
                            <a href="{{ route('payments.proof', $payment) }}"
                               target="_blank"
                               class="mk-btn-secondary px-3.5 py-1.5 text-xs">
                                Lihat Bukti TF
                            </a>
                        @else
                            <span class="text-xs text-slate-400">Tanpa foto bukti TF</span>
                        @endif

                        <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                              onsubmit="return confirm('Batalkan status lunas Kamar {{ $rental->room->room_number }} untuk {{ $periodLabel }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mk-btn-danger px-3 py-1.5 text-xs">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
