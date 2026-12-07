@extends('layouts.app')

@section('title', 'Ubah Kamar ' . $room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Detail Kamar {{ $room->room_number }}
        </a>

        <div class="ta-card p-5 sm:p-6">
            <h1 class="text-xl font-bold text-gray-900">Ubah Kamar {{ $room->room_number }}</h1>
            <p class="text-sm text-gray-500 mt-0.5 mb-5">Perbarui harga sewa, status, atau catatan kamar.</p>

            <form method="POST" action="{{ route('rooms.update', $room) }}" novalidate>
                @csrf
                @method('PUT')
                @include('rooms._form', ['room' => $room, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
