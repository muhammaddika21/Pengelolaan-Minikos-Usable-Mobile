@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    @php
        $periodLabel = $periodStart->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="space-y-4">
        {{-- Header & Navigasi Bulan --}}
        <div class="bg-white rounded-3xl border-2 border-slate-200 p-4 shadow-xs space-y-3">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('payments.index', ['tahun' => $prevPeriod->year, 'bulan' => $prevPeriod->month, 'tab' => $tab]) }}"
                   class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-base font-bold">
                    &larr;
                </a>
                <div class="text-center">
                    <h1 class="text-xl font-bold text-slate-900">{{ $periodLabel }}</h1>
                    <div class="text-sm text-slate-600">Rekap Pembayaran Sewa</div>
                </div>
                <a href="{{ route('payments.index', ['tahun' => $nextPeriod->year, 'bulan' => $nextPeriod->month, 'tab' => $tab]) }}"
                   class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-base font-bold">
                    &rarr;
                </a>
            </div>

            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-emerald-800">Pemasukan {{ $periodLabel }}</div>
                    <div class="text-2xl font-extrabold text-emerald-900">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-right text-sm font-bold text-emerald-800">
                    {{ $paidItems->count() }} Lunas<br>
                    <span class="text-amber-800">{{ $unpaidItems->count() }} Belum</span>
                </div>
            </div>
        </div>

        {{-- 2 Tab Besar: Belum Bayar / Sudah Lunas --}}
        <div class="grid grid-cols-2 gap-2.5">
            <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'unpaid']) }}"
               class="py-3.5 px-3 rounded-2xl text-center text-base font-bold border-2 transition {{ $tab === 'unpaid' ? 'bg-amber-600 border-amber-600 text-white' : 'bg-white border-slate-200 text-slate-700' }}">
                Belum Bayar ({{ $unpaidItems->count() }})
            </a>
            <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month, 'tab' => 'paid']) }}"
               class="py-3.5 px-3 rounded-2xl text-center text-base font-bold border-2 transition {{ $tab === 'paid' ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white border-slate-200 text-slate-700' }}">
                Sudah Lunas ({{ $paidItems->count() }})
            </a>
        </div>

        {{-- Konten Tab: Belum Bayar --}}
        @if ($tab === 'unpaid')
            @if ($unpaidItems->isEmpty())
                <div class="bg-emerald-50 rounded-3xl border-2 border-emerald-200 p-6 text-center">
                    <div class="text-lg font-bold text-emerald-900">Semua sudah lunas!</div>
                    <p class="text-base text-emerald-800 mt-1">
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

                            $cardBorder = match ($status) {
                                'overdue' => 'border-red-300 bg-red-50/40',
                                'due_soon' => 'border-amber-300 bg-amber-50/50',
                                default => 'border-slate-200 bg-white',
                            };
                            $badgeStyle = match ($status) {
                                'overdue' => 'bg-red-100 text-red-900 border-red-300',
                                'due_soon' => 'bg-amber-100 text-amber-900 border-amber-300',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                            $badgeLabel = match ($status) {
                                'overdue' => 'Telat Bayar',
                                'due_soon' => 'Jatuh Tempo Dekat',
                                default => 'Belum Jatuh Tempo',
                            };

                            $waMessage = rawurlencode("Halo {$rental->tenant->name}, izin mengingatkan pembayaran kos Kamar {$rental->room->room_number} untuk bulan {$periodLabel} sebesar Rp " . number_format($rental->monthly_price, 0, ',', '.') . ". Terima kasih.");
                        @endphp

                        <div class="rounded-2xl border-2 p-4 shadow-xs space-y-3 {{ $cardBorder }}">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-xl font-bold text-slate-900">
                                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                                    </div>
                                    <div class="text-base text-slate-700 mt-0.5">
                                        Jatuh tempo: <strong>{{ $dueDate->locale('id')->translatedFormat('d F Y') }}</strong>
                                    </div>
                                    <div class="text-lg font-extrabold text-emerald-800 mt-1">
                                        Rp {{ number_format($rental->monthly_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <span class="shrink-0 px-3 py-1 rounded-xl border text-xs font-bold {{ $badgeStyle }}">
                                    {{ $badgeLabel }}
                                </span>
                            </div>

                            <div class="flex gap-2.5">
                                <a href="{{ route('payments.create', ['rental' => $rental, 'tahun' => $year, 'bulan' => $month]) }}"
                                   class="flex-1 py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold transition">
                                    Catat Sudah Bayar
                                </a>

                                @if ($rental->tenant->whatsappUrl())
                                    <a href="{{ $rental->tenant->whatsappUrl() }}?text={{ $waMessage }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="shrink-0 py-3 px-4 rounded-xl bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-base font-bold transition">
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
                <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center">
                    <p class="text-base text-slate-600">Belum ada pembayaran yang tercatat untuk {{ $periodLabel }}.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($paidItems as $item)
                        @php
                            $rental = $item['rental'];
                            $payment = $item['payment'];
                        @endphp

                        <div class="bg-white rounded-2xl border-2 border-emerald-200 p-4 shadow-xs space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-xl font-bold text-slate-900">
                                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                                    </div>
                                    <div class="text-base text-slate-600 mt-0.5">
                                        Dibayar: <strong>{{ $payment->paid_at->locale('id')->translatedFormat('d F Y') }}</strong>
                                    </div>
                                    <div class="text-lg font-extrabold text-emerald-800 mt-1">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </div>
                                    @if ($payment->notes)
                                        <div class="text-sm text-slate-600 mt-1">Catatan: {{ $payment->notes }}</div>
                                    @endif
                                </div>
                                <span class="shrink-0 px-3 py-1 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-bold">
                                    Lunas ✓
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                @if ($payment->proof_path)
                                    <a href="{{ route('payments.proof', $payment) }}"
                                       target="_blank"
                                       class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 text-emerald-900 text-sm font-bold">
                                        Lihat Bukti TF
                                    </a>
                                @else
                                    <span class="text-sm text-slate-500">Tanpa foto bukti TF</span>
                                @endif

                                <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                      onsubmit="return confirm('Batalkan status lunas Kamar {{ $rental->room->room_number }} untuk {{ $periodLabel }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-white hover:bg-red-50 border border-red-300 text-red-700 text-sm font-bold">
                                        Batalkan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@endsection
