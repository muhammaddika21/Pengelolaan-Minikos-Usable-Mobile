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

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-5">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Catat Pembayaran Lunas</h1>
                <div class="mt-3 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-1">
                    <div class="text-lg font-extrabold text-slate-900">
                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                    </div>
                    <div class="text-sm text-slate-700">Tagihan bulan: <strong class="text-emerald-900">{{ $periodLabel }}</strong></div>
                    <div class="text-xs text-slate-600">Jatuh tempo: {{ $dueDate->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-2xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                <input type="hidden" name="billing_year" value="{{ $year }}">
                <input type="hidden" name="billing_month" value="{{ $month }}">

                <div>
                    <label for="amount" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Jumlah Transfer (Rupiah)
                    </label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        inputmode="numeric"
                        min="300000"
                        step="1000"
                        data-rupiah-preview="#payment-amount-preview"
                        value="{{ old('amount', $rental->monthly_price) }}"
                        required
                        class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                    <div id="payment-amount-preview" class="hidden mt-2 inline-flex items-center px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-extrabold text-emerald-800"></div>
                </div>

                <div>
                    <label for="paid_at" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Tanggal Transfer
                    </label>
                    <input
                        id="paid_at"
                        name="paid_at"
                        type="date"
                        value="{{ old('paid_at', now()->toDateString()) }}"
                        required
                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2.5">
                    <label for="proof_file" class="block text-sm font-bold text-slate-800">
                        Screenshot Bukti Transfer <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <input
                        id="proof_file"
                        name="proof_file"
                        type="file"
                        accept="image/*,.pdf"
                        data-file-preview="#proof-file-preview"
                        class="block w-full text-sm text-slate-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 transition"
                    >
                    <div id="proof-file-preview" class="hidden pt-1"></div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Catatan <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <input
                        id="notes"
                        name="notes"
                        type="text"
                        value="{{ old('notes') }}"
                        placeholder="contoh: TF BCA / BRI"
                        class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
                    Simpan &mdash; Tandai Sudah Bayar
                </button>
            </form>
        </div>
    </div>
@endsection
