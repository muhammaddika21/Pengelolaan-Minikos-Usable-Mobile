@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
    <div class="space-y-5">
        {{-- shadcn Header --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Daftar Kamar</h1>
                <p class="text-sm text-zinc-500 mt-0.5">Kelola kamar, status hunian, dan tarif bulanan.</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="sc-btn shrink-0 h-9 px-3.5">
                <span>+ Tambah</span>
            </a>
        </div>

        <div id="rooms-list-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
            @include('rooms._list')
        </div>
    </div>
@endsection
