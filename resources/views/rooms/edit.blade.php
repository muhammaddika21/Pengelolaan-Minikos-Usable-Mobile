@extends('layouts.app')

@section('title', 'Ubah Kamar ' . $room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $room) }}"
           class="inline-flex items-center gap-1.5 text-base font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Detail Kamar {{ $room->room_number }}
        </a>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Ubah Kamar {{ $room->room_number }}</h1>
            <p class="text-base text-slate-600 mb-5">Perbarui harga sewa, status, atau catatan kamar.</p>

            <form method="POST" action="{{ route('rooms.update', $room) }}" novalidate>
                @csrf
                @method('PUT')
                @include('rooms._form', ['room' => $room, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
