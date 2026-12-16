@extends('layouts.app')

@section('title', 'Daftar Penghuni')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Penghuni</h1>
                <p class="text-sm text-slate-500 mt-0.5">Data identitas, WA, dan dokumen penghuni</p>
            </div>
            <a href="{{ route('tenants.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold shadow-sm shadow-emerald-900/15 transition">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Kotak Pencarian Live (AJAX tanpa refresh) --}}
        <form method="GET"
              action="{{ route('tenants.index') }}"
              data-ajax-search-form
              data-ajax-target="#tenants-list-container">
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input
                    type="text"
                    name="cari"
                    value="{{ $search }}"
                    autocomplete="off"
                    data-ajax-search-input
                    placeholder="Ketik nama atau nomor HP..."
                    class="w-full rounded-2xl border border-slate-200/90 bg-white pl-11 pr-11 py-3.5 text-base text-slate-900 shadow-xs focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                >
                <button
                    type="button"
                    data-ajax-search-clear
                    aria-label="Bersihkan pencarian"
                    class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center transition">
                    &times;
                </button>
            </div>
        </form>

        <div id="tenants-list-container" class="space-y-4 transition-opacity duration-150">
            @include('tenants._list')
        </div>
    </div>
@endsection
