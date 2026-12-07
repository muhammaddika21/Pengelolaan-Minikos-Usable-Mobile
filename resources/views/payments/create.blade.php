@extends('layouts.app')

@section('title', 'Catat Pembayaran')

@section('content')
    @php
        $periodLabel = $periodDate->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="space-y-4">
        <a href="{{ route('payments.index', ['tahun' => $year, 'bulan' => $month]) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Pembayaran
        </a>

        <div class="ta-card p-5 sm:p-6 space-y-5">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Catat Pembayaran Lunas</h1>
                <div class="mt-3 p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-1">
                    <div class="text-base font-semibold text-gray-900">
                        Kamar {{ $rental->room->room_number }} &mdash; {{ $rental->tenant->name }}
                    </div>
                    <div class="text-sm text-gray-600">Tagihan bulan: <strong class="text-gray-900">{{ $periodLabel }}</strong></div>
                    <div class="text-xs text-gray-500">Jatuh tempo: {{ $dueDate->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                <input type="hidden" name="billing_year" value="{{ $year }}">
                <input type="hidden" name="billing_month" value="{{ $month }}">

                <div>
                    <label for="amount" class="ta-label">
                        Jumlah Transfer (Rupiah) <span class="text-error-600">*</span>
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
                        class="ta-input"
                    >
                </div>

                <div>
                    <label for="paid_at" class="ta-label">
                        Tanggal Transfer <span class="text-error-600">*</span>
                    </label>
                    <input
                        id="paid_at"
                        name="paid_at"
                        type="date"
                        value="{{ old('paid_at', now()->toDateString()) }}"
                        required
                        class="ta-input"
                    >
                </div>

                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
                    <label for="proof_file" class="block text-sm font-medium text-gray-800">
                        Screenshot Bukti Transfer <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>
                    <input
                        id="proof_file"
                        name="proof_file"
                        type="file"
                        accept="image/*,.pdf"
                        class="block w-full text-xs sm:text-sm text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-500 file:text-white hover:file:bg-brand-600"
                    >
                </div>

                <div>
                    <label for="notes" class="ta-label">
                        Catatan <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>
                    <input
                        id="notes"
                        name="notes"
                        type="text"
                        value="{{ old('notes') }}"
                        placeholder="contoh: TF BCA / BRI"
                        class="ta-input"
                    >
                </div>

                <div class="pt-2">
                    <button type="submit" class="ta-btn-primary w-full py-3 text-sm">
                        Simpan &mdash; Tandai Sudah Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
