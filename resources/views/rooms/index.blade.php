@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Kamar</h1>
            <a href="{{ route('rooms.create') }}"
               class="mk-tap shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-sm font-bold shadow-sm shadow-emerald-900/15 transition">
                <span>+ Tambah</span>
            </a>
        </div>

        <div id="rooms-list-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('rooms._list')
        </div>
    </div>
@endsection
