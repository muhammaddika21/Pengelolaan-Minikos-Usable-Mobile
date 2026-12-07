@extends('layouts.app')

@section('title', 'Catat Pembayaran')

@section('content')
    @php
        $periodLabel = $periodDate->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="space-y-4">
        <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month]) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Pembayaran
        </a>

        <div class="sc-card p-5 sm:p-6 space-y-5">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Catat Pembayaran Lunas</h1>
                <div class="mt-3 p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 space-y-1">
                    <div class="text-base font-semibold text-zinc-950">
                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                    </div>
                    <div class="text-sm text-zinc-600">Tagihan bulan: <strong class="text-zinc-950">{{ $periodLabel }}</strong></div>
                    <div class="text-xs text-zinc-500">Jatuh tempo: {{ $dueDate->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-3.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                <input type="hidden" name="billing_year" value="{{ $year }}">
                <input type="hidden" name="billing_month" value="{{ $month }}">

                <div>
                    <label for="amount" class="sc-label">
                        Jumlah Transfer (Rupiah) <span class="text-red-600">*</span>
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
                        class="sc-input"
                    >
                </div>

                <div>
                    <label for="paid_at" class="sc-label">
                        Tanggal Transfer <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="paid_at"
                        name="paid_at"
                        type="date"
                        value="{{ old('paid_at', now()->toDateString()) }}"
                        required
                        class="sc-input"
                    >
                </div>

                <div class="p-3.5 rounded-lg bg-zinc-50/80 border border-zinc-200 space-y-2">
                    <label for="proof_file" class="block text-sm font-medium text-zinc-900">
                        Screenshot Bukti Transfer <span class="font-normal text-zinc-400">(Opsional)</span>
                    </label>
                    <input
                        id="proof_file"
                        name="proof_file"
                        type="file"
                        accept="image/*,.pdf"
                        class="block w-full text-xs sm:text-sm text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-300 file:text-xs file:font-medium file:bg-white file:text-zinc-900 hover:file:bg-zinc-100"
                    >
                </div>

                <div>
                    <label for="notes" class="sc-label">
                        Catatan <span class="font-normal text-zinc-400">(Opsional)</span>
                    </label>
                    <input
                        id="notes"
                        name="notes"
                        type="text"
                        value="{{ old('notes') }}"
                        placeholder="TF BCA / BRI"
                        class="sc-input"
                    >
                </div>

                <div class="pt-2">
                    <button type="submit" class="sc-btn w-full h-10">
                        Simpan &mdash; Tandai Sudah Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
