@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-5">
        {{-- TailAdmin Page Header --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Daftar Kamar</h1>
                <p class="text-sm text-gray-500 mt-0.5">Kelola kamar, status, dan tarif sewa bulanan</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="ta-btn-primary shrink-0 px-4 py-2.5 text-sm">
                <span>+ Tambah</span>
            </a>
        </div>

        <div id="rooms-list-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('rooms._list')
        </div>
    </div>
@endsection
