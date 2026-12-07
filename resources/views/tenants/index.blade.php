@extends('layouts.app')

@section('title', 'Daftar Penghuni')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Daftar Penghuni</h1>
                <p class="text-sm text-slate-500 mt-0.5">Data identitas, WA, dan dokumen penghuni</p>
            </div>
            <a href="{{ route('tenants.create') }}"
               class="mk-btn-primary shrink-0 px-4 py-2.5 text-sm whitespace-nowrap">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Kotak Pencarian Live dengan Ikon Kaca Pembesar (AJAX tanpa tombol Cari) --}}
        <form method="GET"
              action="{{ route('tenants.index') }}"
              data-ajax-search-form
              data-ajax-target="#tenants-list-container">
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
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
                    class="mk-input pl-10 pr-11"
                >
                <button
                    type="button"
                    data-ajax-search-clear
                    aria-label="Bersihkan pencarian"
                    class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center">
                    &times;
                </button>
            </div>
        </form>

        <div id="tenants-list-container" class="space-y-4 transition-opacity duration-150">
            @include('tenants._list')
        </div>
    </div>
@endsection
