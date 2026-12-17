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
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold shadow-sm shadow-emerald-900/15 transition">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Kotak Pencarian Live (AJAX tanpa refresh) --}}
        <form method="GET"
              action="{{ route('tenants.index') }}"
              data-ajax-search-form
              data-ajax-target="#tenants-list-container">
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 inline-flex items-center" aria-hidden="true">
                    <i class="ph-bold ph-magnifying-glass text-lg leading-none"></i>
                </span>
                <input
                    type="text"
                    name="cari"
                    value="{{ $search }}"
                    autocomplete="off"
                    data-ajax-search-input
                    placeholder="Ketik nama atau nomor HP..."
                    class="w-full rounded-xl border border-slate-200/90 bg-white pl-11 pr-11 py-3.5 text-base text-slate-900 shadow-xs focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                >
                <button
                    type="button"
                    data-ajax-search-clear
                    aria-label="Bersihkan pencarian"
                    class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center transition">
                    &times;
                </button>
            </div>
        </form>

        <div id="tenants-list-container" class="space-y-4 transition-opacity duration-150">
            @include('tenants._list')
        </div>
    </div>
@endsection
