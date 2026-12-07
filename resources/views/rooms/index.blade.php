@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Daftar Kamar</h1>
                <p class="text-sm text-slate-500 mt-0.5">Ketuk kamar untuk melihat detail atau ubah harga</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="mk-btn-primary shrink-0 px-4 py-2.5 text-sm whitespace-nowrap">
                <span>+ Tambah</span>
            </a>
        </div>

        <div id="rooms-list-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('rooms._list')
        </div>
    </div>
@endsection
