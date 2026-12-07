@extends('layouts.app')

@section('title', 'Daftar Penghuni')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Penghuni</h1>
                <p class="text-sm text-slate-600">Data identitas, WA, dan dokumen penghuni</p>
            </div>
            <a href="{{ route('tenants.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold shadow-xs transition">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Kotak Pencarian Live (AJAX tanpa refresh) --}}
        <form method="GET"
              action="{{ route('tenants.index') }}"
              data-ajax-search-form
              data-ajax-target="#tenants-list-container"
              class="flex gap-2">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="cari"
                    value="{{ $search }}"
                    autocomplete="off"
                    data-ajax-search-input
                    placeholder="Ketik nama atau nomor HP..."
                    class="w-full rounded-2xl border-2 border-slate-300 bg-white pl-4 pr-11 py-3 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
                >
                <button
                    type="button"
                    data-ajax-search-clear
                    aria-label="Bersihkan pencarian"
                    class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center">
                    &times;
                </button>
            </div>
            <button type="submit"
                    class="px-5 py-3 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white text-base font-bold">
                Cari
            </button>
        </form>

        <div id="tenants-list-container" class="space-y-4 transition-opacity duration-150">
            @include('tenants._list')
        </div>
    </div>
@endsection
