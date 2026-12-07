@extends('layouts.app')

@section('title', 'Catat Pembayaran')

@section('content')
    @php
        $periodLabel = $periodDate->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="space-y-4">
        <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month]) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Pembayaran
        </a>

        <div class="mk-card p-5 space-y-5">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Catat Pembayaran Lunas</h1>
                <div class="mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                    <div class="text-base font-bold text-slate-900">
                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                    </div>
                    <div class="text-sm text-slate-700">Tagihan bulan: <strong class="text-slate-900">{{ $periodLabel }}</strong></div>
                    <div class="text-xs text-slate-500">Jatuh tempo: {{ $dueDate->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                <input type="hidden" name="billing_year" value="{{ $year }}">
                <input type="hidden" name="billing_month" value="{{ $month }}">

                <div>
                    <label for="amount" class="mk-label">
                        Jumlah Transfer (Rupiah) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        inputmode="numeric"
                        min="300000"
                        step="1000"
                        value="{{ old('amount', $rental->monthly_price) }}"
                        required
                        class="mk-input"
                    >
                </div>

                <div>
                    <label for="paid_at" class="mk-label">
                        Tanggal Transfer <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="paid_at"
                        name="paid_at"
                        type="date"
                        value="{{ old('paid_at', now()->toDateString()) }}"
                        required
                        class="mk-input"
                    >
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <label for="proof_file" class="block text-sm font-bold text-slate-800">
                        Screenshot Bukti Transfer <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input
                        id="proof_file"
                        name="proof_file"
                        type="file"
                        accept="image/*,.pdf"
                        class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800"
                    >
                </div>

                <div>
                    <label for="notes" class="mk-label">
                        Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input
                        id="notes"
                        name="notes"
                        type="text"
                        value="{{ old('notes') }}"
                        placeholder="contoh: TF BCA / BRI"
                        class="mk-input"
                    >
                </div>

                <div class="pt-1">
                    <button type="submit" class="mk-btn-primary w-full py-3.5 text-base">
                        Simpan &mdash; Tandai Sudah Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
