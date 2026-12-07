@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Kamar</h1>
                <p class="text-sm text-slate-600">Ketuk kamar untuk melihat detail atau ubah harga</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold shadow-xs transition">
                <span>+ Tambah</span>
            </a>
        </div>

        <div id="rooms-list-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('rooms._list')
        </div>
    </div>
@endsection
