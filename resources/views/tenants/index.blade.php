@extends('layouts.app')

@section('title', 'Daftar Penghuni')

@section('content')
    <div class="space-y-5">
        {{-- shadcn Header --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Daftar Penghuni</h1>
                <p class="text-sm text-zinc-500 mt-0.5">Identitas, kontak WhatsApp, dan dokumen privat.</p>
            </div>
            <a href="{{ route('tenants.create') }}"
               class="sc-btn shrink-0 h-9 px-3.5">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- shadcn Search Input --}}
        <form method="GET"
              action="{{ route('tenants.index') }}"
              data-ajax-search-form
              data-ajax-target="#tenants-list-container">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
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
                    class="sc-input pl-9 pr-9"
                >
                <button
                    type="button"
                    data-ajax-search-clear
                    aria-label="Bersihkan pencarian"
                    class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded text-zinc-400 hover:bg-zinc-100 hover:text-zinc-900 text-sm flex items-center justify-center">
                    &times;
                </button>
            </div>
        </form>

        <div id="tenants-list-container" class="space-y-4 transition-opacity duration-150">
            @include('tenants._list')
        </div>
    </div>
@endsection
