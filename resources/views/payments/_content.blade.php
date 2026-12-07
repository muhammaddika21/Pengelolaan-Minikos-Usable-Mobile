@php
    $periodLabel = $periodStart->locale('id')->translatedFormat('F Y');
@endphp

{{-- shadcn Month Selector & Summary Card --}}
<div class="sc-card p-5 space-y-4">
    <div class="flex items-center justify-between gap-2">
        <a href="{{ route('payments.index', ['tahun' => $prevPeriod->year, 'bulan' => $prevPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan sebelumnya"
           class="sc-btn-outline h-8 w-8 text-sm">
            &larr;
        </a>
        <div class="text-center">
            <h1 class="text-lg font-semibold tracking-tight text-zinc-950">{{ $periodLabel }}</h1>
            <div class="text-xs text-zinc-500">Rekap Pembayaran Sewa</div>
        </div>
        <a href="{{ route('payments.index', ['tahun' => $nextPeriod->year, 'bulan' => $nextPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan berikutnya"
           class="sc-btn-outline h-8 w-8 text-sm">
            &rarr;
        </a>
    </div>

    <div class="pt-3 border-t border-zinc-100 flex items-end justify-between gap-3">
        <div>
            <div class="text-xs font-medium text-zinc-500">Pemasukan {{ $periodLabel }}</div>
            <div class="text-2xl font-bold tracking-tight text-zinc-950 mt-0.5 tabular-nums">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="sc-badge">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                {{ $paidItems->count() }} Lunas
            </span>
            <span class="sc-badge">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                {{ $unpaidItems->count() }} Belum
            </span>
        </div>
    </div>
</div>

{{-- shadcn TabsList --}}
<div class="p-1 rounded-lg bg-zinc-100 grid grid-cols-2 gap-1">
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'unpaid']) }}"
       data-ajax-nav
       class="py-1.5 px-3 rounded-md text-center text-sm transition {{ $tab === 'unpaid' ? 'bg-white text-zinc-950 shadow-2xs font-medium' : 'text-zinc-500 hover:text-zinc-900' }}">
        Belum Bayar ({{ $unpaidItems->count() }})
    </a>
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'paid']) }}"
       data-ajax-nav
       class="py-1.5 px-3 rounded-md text-center text-sm transition {{ $tab === 'paid' ? 'bg-white text-zinc-950 shadow-2xs font-medium' : 'text-zinc-500 hover:text-zinc-900' }}">
        Sudah Lunas ({{ $paidItems->count() }})
    </a>
</div>

{{-- Konten Tab: Belum Bayar --}}
@if ($tab === 'unpaid')
    @if ($unpaidItems->isEmpty())
        <div class="sc-card p-6 text-center">
            <div class="text-sm font-semibold text-zinc-950">Semua sudah lunas!</div>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">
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

                    $dotStyle = match ($status) {
                        'overdue' => 'bg-red-600',
                        'due_soon' => 'bg-amber-500',
                        default => 'bg-zinc-400',
                    };
                    $badgeLabel = match ($status) {
                        'overdue' => 'Telat Bayar',
                        'due_soon' => 'Jatuh Tempo Dekat',
                        default => 'Belum Jatuh Tempo',
                    };

                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} untuk bulan {$periodLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . ". Terima kasih.");
                @endphp

                <div class="sc-card p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base font-semibold tracking-tight text-zinc-950">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Jatuh tempo: <strong class="text-zinc-800">{{ $dueDate->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-base font-bold text-zinc-950 mt-1.5 tabular-nums">
                                Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="sc-badge shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="sc-btn flex-1 h-9 px-4">
                            Catat Sudah Bayar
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
        </div>
    @endif
@else
    {{-- Konten Tab: Sudah Lunas --}}
    @if ($paidItems->isEmpty())
        <div class="sc-card p-8 text-center">
            <p class="text-sm text-zinc-500">Belum ada pembayaran yang tercatat untuk {{ $periodLabel }}.</p>
        </div>
    @else
        <div class="space-y-2.5">
            @foreach ($paidItems as $item)
                @php
                    $rental = $item['rental'];
                    $payment = $item['payment'];
                @endphp

                <div class="sc-card p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base font-semibold tracking-tight text-zinc-950">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs text-zinc-500 mt-0.5">
                                Dibayar: <strong class="text-zinc-800">{{ $payment->paid_at->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-base font-bold text-zinc-950 mt-1.5 tabular-nums">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                            @if ($payment->notes)
                                <div class="text-xs text-zinc-500 mt-1">Catatan: {{ $payment->notes }}</div>
                            @endif
                        </div>
                        <span class="sc-badge shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Lunas ✓
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-zinc-100">
                        @if ($payment->proof_path)
                            <a href="{{ route('payments.proof', $payment) }}"
                               target="_blank"
                               class="sc-btn-outline h-8 px-3 text-xs">
                                Lihat Bukti TF
                            </a>
                        @else
                            <span class="text-xs text-zinc-400">Tanpa foto bukti TF</span>
                        @endif

                        <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                              onsubmit="return confirm('Batalkan status lunas Kamar {{ $rental->room->room_number }} untuk {{ $periodLabel }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sc-btn-destructive h-8 px-3 text-xs">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
