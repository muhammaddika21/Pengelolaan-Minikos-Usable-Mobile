@php
    $periodLabel = $periodStart->locale('id')->translatedFormat('F Y');
    $prevLabel = $prevPeriod->locale('id')->translatedFormat('M');
    $nextLabel = $nextPeriod->locale('id')->translatedFormat('M');
    $nowPeriod = now();
    $isCurrentMonth = ($year === $nowPeriod->year && $month === $nowPeriod->month);
    $totalBillable = $paidItems->count() + $unpaidItems->count();
    $paidPercent = $totalBillable > 0 ? (int) round(($paidItems->count() / $totalBillable) * 100) : 0;
@endphp

{{-- Header & Navigasi Bulan --}}
<div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs space-y-4">
    <div class="flex items-center justify-between gap-2">
        <a href="{{ route('payments.index', ['tahun' => $prevPeriod->year, 'bulan' => $prevPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan sebelumnya"
           class="mk-tap shrink-0 px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-800 text-sm font-bold">
            &larr; {{ $prevLabel }}
        </a>

        <div class="text-center min-w-0">
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight truncate">{{ $periodLabel }}</h1>
            <div class="text-xs font-medium text-slate-500">Rekap Pembayaran Sewa</div>
            @unless ($isCurrentMonth)
                <a href="{{ route('payments.index', ['tab' => $tab]) }}"
                   data-ajax-nav
                   class="inline-block mt-0.5 text-xs font-bold text-emerald-700 hover:underline">
                    Kembali ke Bulan Ini
                </a>
            @endunless
        </div>

        <a href="{{ route('payments.index', ['tahun' => $nextPeriod->year, 'bulan' => $nextPeriod->month, 'tab' => $tab]) }}"
           data-ajax-nav
           aria-label="Bulan berikutnya"
           class="mk-tap shrink-0 px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-800 text-sm font-bold">
            {{ $nextLabel }} &rarr;
        </a>
    </div>

    <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-800 text-white space-y-2.5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-emerald-100">Pemasukan {{ $periodLabel }}</div>
                <div class="text-2xl font-extrabold tracking-tight mt-0.5">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>
            </div>
            <div class="text-right text-xs font-extrabold space-y-1 shrink-0">
                <div class="px-2.5 py-1 rounded-lg bg-white/15">{{ $paidItems->count() }} Lunas</div>
                <div class="px-2.5 py-1 rounded-lg bg-amber-400/25 text-amber-100">{{ $unpaidItems->count() }} Belum</div>
            </div>
        </div>

        <div class="h-2 rounded-full bg-white/25 overflow-hidden" aria-hidden="true">
            <div class="h-full rounded-full bg-white mk-bar-grow" style="width: {{ $paidPercent }}%"></div>
        </div>
    </div>
</div>

{{-- 2 Tab Besar Segmented: Belum Bayar / Sudah Lunas --}}
<div class="bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-xs grid grid-cols-2 gap-1.5">
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'unpaid']) }}"
       data-ajax-nav
       class="mk-tap py-3 px-3 rounded-xl text-center text-sm sm:text-base font-bold {{ $tab === 'unpaid' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        Belum Bayar ({{ $unpaidItems->count() }})
    </a>
    <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'paid']) }}"
       data-ajax-nav
       class="mk-tap py-3 px-3 rounded-xl text-center text-sm sm:text-base font-bold {{ $tab === 'paid' ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        Sudah Lunas ({{ $paidItems->count() }})
    </a>
</div>

{{-- Konten Tab: Belum Bayar --}}
@if ($tab === 'unpaid')
    @if ($unpaidItems->isEmpty())
        <div class="bg-white rounded-3xl border border-emerald-200 p-6 shadow-xs text-center space-y-2">
            <span class="mx-auto w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-extrabold" aria-hidden="true">&#10003;</span>
            <div class="text-lg font-extrabold text-emerald-950">Semua sudah lunas!</div>
            <p class="text-sm text-slate-600">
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

                    $cardAccent = match ($status) {
                        'overdue' => 'border-l-red-500',
                        'due_soon' => 'border-l-amber-500',
                        default => 'border-l-slate-300',
                    };
                    $badgeStyle = match ($status) {
                        'overdue' => 'bg-red-100 text-red-800',
                        'due_soon' => 'bg-amber-100 text-amber-900',
                        default => 'bg-slate-100 text-slate-700',
                    };
                    $badgeLabel = match ($status) {
                        'overdue' => 'Telat Bayar',
                        'due_soon' => 'Jatuh Tempo Dekat',
                        default => 'Belum Jatuh Tempo',
                    };

                    $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} untuk bulan {$periodLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . ". Terima kasih.");
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 {{ $cardAccent }} p-4 shadow-xs space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-lg font-extrabold text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-slate-600 mt-0.5">
                                Jatuh tempo: <strong class="text-slate-800">{{ $dueDate->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-lg font-extrabold text-emerald-800 mt-1">
                                Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-extrabold {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <div class="flex gap-2.5">
                        <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                           class="mk-tap flex-1 py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-base font-bold">
                            Catat Sudah Bayar
                        </a>

                        @if ($rental->tenant->whatsappUrl())
                            <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mk-tap shrink-0 inline-flex items-center gap-1.5 py-3 px-4 rounded-xl bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-base font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 6l-3 1 1-3a9 9 0 113.998 2.998L6 20z" />
                                </svg>
                                <span>Chat WA</span>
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
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-8 text-center">
            <p class="text-base text-slate-600">Belum ada pembayaran yang tercatat untuk {{ $periodLabel }}.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($paidItems as $item)
                @php
                    $rental = $item['rental'];
                    $payment = $item['payment'];
                    $proofExt = $payment->proof_path
                        ? strtolower(pathinfo($payment->proof_path, PATHINFO_EXTENSION))
                        : '';
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-emerald-600 p-4 shadow-xs space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-lg font-extrabold text-slate-900">
                                Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                            </div>
                            <div class="text-sm text-slate-600 mt-0.5">
                                Dibayar: <strong class="text-slate-800">{{ $payment->paid_at->locale('id')->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="text-lg font-extrabold text-emerald-800 mt-1">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                            @if ($payment->notes)
                                <div class="text-sm text-slate-600 mt-1">Catatan: {{ $payment->notes }}</div>
                            @endif
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-900 text-xs font-extrabold">
                            Lunas ✓
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                        @if ($payment->proof_path)
                            <a href="{{ route('payments.proof', $payment) }}"
                               data-doc-lightbox
                               data-doc-title="Bukti TF Kamar {{ $rental->room->room_number }} ({{ $periodLabel }})"
                               data-doc-ext="{{ $proofExt }}"
                               target="_blank"
                               class="mk-tap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-900 text-sm font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                </svg>
                                <span>Lihat Bukti TF</span>
                            </a>
                        @else
                            <span class="text-sm text-slate-400">Tanpa foto bukti TF</span>
                        @endif

                        <form method="POST"
                              action="{{ route('payments.destroy', $payment) }}"
                              data-confirm-title="Batalkan Status Lunas?"
                              data-confirm-message="Batalkan status lunas Kamar {{ $rental->room->room_number }} untuk {{ $periodLabel }}?"
                              data-confirm-label="Ya, Batalkan">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="mk-tap px-3.5 py-2 rounded-xl bg-white hover:bg-red-50 border border-red-200 text-red-700 text-sm font-bold">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
