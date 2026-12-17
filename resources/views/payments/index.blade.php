@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('reminders.index') }}"
           class="mk-tap flex items-center justify-between gap-3 bg-white rounded-xl border border-slate-200/80 hover:border-emerald-400 px-4 py-3 shadow-xs">
            <div class="flex items-center gap-3 min-w-0">
                <span class="shrink-0 w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center" aria-hidden="true">
                    <i class="ph-bold ph-whatsapp-logo text-lg leading-none"></i>
                </span>
                <div class="min-w-0">
                    <div class="text-sm font-extrabold text-slate-900">Pengingat WA Otomatis</div>
                    <div class="text-xs text-slate-500 truncate">Atur jadwal H-3, Hari H &amp; riwayat kirim</div>
                </div>
            </div>
            <span class="shrink-0 text-xs font-bold text-emerald-700">Atur &rarr;</span>
        </a>

        <div id="payments-content-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('payments._content')
        </div>
    </div>
@endsection
