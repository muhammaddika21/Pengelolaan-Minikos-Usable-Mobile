@extends('layouts.app')

@section('title', 'Ubah Kamar ' . $room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Detail Kamar {{ $room->room_number }}
        </a>

        <div class="sc-card p-5 sm:p-6">
            <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Ubah Kamar {{ $room->room_number }}</h1>
            <p class="text-sm text-zinc-500 mt-0.5 mb-5">Perbarui harga sewa, status, atau catatan kamar.</p>

            <form method="POST" action="{{ route('rooms.update', $room) }}" novalidate>
                @csrf
                @method('PUT')
                @include('rooms._form', ['room' => $room, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
