@php
    $periodLabel = $periodStart->locale('id')->translatedFormat('F Y');
@endphp

{{-- TailAdmin Month Selector & Revenue Card --}}
<div class="ta-card p-5 space-y-4">
    <div class="flex items-center justify-between gap-2">
        <a href="{{ route('payments.index', ['tahun' => $prevPeriod->year, 'bulan' => $prevPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan sebelumnya"
           class="ta-btn-secondary px-3.5 py-2 text-sm">
            &larr;
        </a>
        <div class="text-center">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">{{ $periodLabel }}</h1>
            <div class="text-xs text-gray-500">Rekap Pembayaran Sewa</div>
        </div>
        <a href="{{ route('payments.index', ['tahun' => $nextPeriod->year, 'bulan' => $nextPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan berikutnya"
           class="ta-btn-secondary px-3.5 py-2 text-sm">
            &rarr;
        </a>
    </div>

    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between gap-3">
        <div>
            <div class="text-xs font-medium text-gray-500">Pemasukan {{ $periodLabel }}</div>
            <div class="text-2xl font-bold text-gray-900 mt-0.5 tabular-nums">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
        </div>
        <div class="flex items-center gap-2 text-xs font-semibold">
            <span class="px-2.5 py-1 rounded-full bg-success-50 text-success-700">{{ $paidItems->count() }} Lunas</span>
            <span class="px-2.5 py-1 rounded-full bg-warning-50 text-warning-700">{{ $unpaidItems->count() }} Belum</span>
        </div>
    </div>
</div>

{{-- TailAdmin Segmented Control Tabs --}}
<div class="p-1 rounded-xl bg-gray-100 grid grid-cols-2 gap-1">
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'unpaid']) }}"
       data-ajax-nav
       class="py-2.5 px-3 rounded-lg text-center text-sm font-medium transition {{ $tab === 'unpaid' ? 'bg-white text-gray-900 shadow-xs font-semibold' : 'text-gray-500 hover:text-gray-800' }}">
        Belum Bayar ({{ $unpaidItems->count() }})
    </a>
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'paid']) }}"
       data-ajax-nav
       class="py-2.5 px-3 rounded-lg text-center text-sm font-medium transition {{ $tab === 'paid' ? 'bg-white text-gray-900 shadow-xs font-semibold' : 'text-gray-500 hover:text-gray-800' }}">
        Sudah Lunas ({{ $paidItems->count() }})
    </a>
</div>

{{-- Konten Tab: Belum Bayar --}}
@if ($tab === 'unpaid')
    @if ($unpaidItems->isEmpty())
        <div class="ta-card p-6 text-center">
            <div class="w-10 h-10 mx-auto rounded-full bg-success-50 text-success-600 flex items-center justify-center font-bold mb-2">&#10003;</div>
            <div class="text-base font-semibold text-gray-900">Semua sudah lunas!</div>
            <p class="text-sm text-gray-500 mt-0.5">
                Tidak ada tagihan yang belum dibayar untuk {{ $periodLabel }}.
            </p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($unpaidItems as $item)
                @php
                    $rental = $item['rental'];
                    $status = $item['billing_status'];
                    $dueDate = $item['due_date'];

                    $badgeStyle = match ($status) {
                        'overdue' => 'bg-error-50 text-error-700',
                        'due_soon' => 'bg-warning-50 text-warning-700',
                        default => 'bg-gray-100 text-gray-600',
                    };
                    $badgeLabel = match ($status) {
                        'overdue' => 'Telat Bayar',
                        'due_soon' => 'Jatuh Tempo Dekat',
                        default => 'Belum Jatuh Tempo',
                    };

                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} untuk bulan {$periodLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . ". Terima kasih.");
                @endphp

                <div class="ta-card p-4 sm:p-5 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base font-semibold text-gray-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                Jatuh tempo: <strong class="text-gray-700">{{ $dueDate->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-lg font-bold text-gray-900 mt-1.5 tabular-nums">
                                Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="ta-btn-primary flex-1 py-2.5 px-4 text-sm">
                            Catat Sudah Bayar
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
        </div>
    @endif
@else
    {{-- Konten Tab: Sudah Lunas --}}
    @if ($paidItems->isEmpty())
        <div class="ta-card p-8 text-center">
            <p class="text-sm text-gray-500">Belum ada pembayaran yang tercatat untuk {{ $periodLabel }}.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($paidItems as $item)
                @php
                    $rental = $item['rental'];
                    $payment = $item['payment'];
                @endphp

                <div class="ta-card p-4 sm:p-5 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-base font-semibold text-gray-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                Dibayar: <strong class="text-gray-700">{{ $payment->paid_at->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-lg font-bold text-gray-900 mt-1.5 tabular-nums">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                            @if ($payment->notes)
                                <div class="text-xs text-gray-500 mt-1">Catatan: {{ $payment->notes }}</div>
                            @endif
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-success-50 text-success-700 text-xs font-semibold">
                            Lunas ✓
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-100">
                        @if ($payment->proof_path)
                            <a href="{{ route('payments.proof', $payment) }}"
                               target="_blank"
                               class="ta-btn-secondary px-3.5 py-1.5 text-xs">
                                Lihat Bukti TF
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Tanpa foto bukti TF</span>
                        @endif

                        <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                              onsubmit="return confirm('Batalkan status lunas Kamar {{ $rental->room->room_number }} untuk {{ $periodLabel }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ta-btn-danger px-3 py-1.5 text-xs">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
