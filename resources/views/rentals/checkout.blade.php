@extends('layouts.app')

@section('title', 'Keluar Kos - Kamar ' . $rental->room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="sc-card p-5 sm:p-6 space-y-5">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Keluar Kos (Akhiri Sewa)</h1>
                <p class="text-sm text-zinc-600 mt-1">
                    <strong class="text-zinc-950">{{ $rental->tenant->name }}</strong> &bull; Kamar {{ $rental->room->room_number }}
                </p>
                <p class="text-xs text-zinc-500 mt-0.5">
                    Masuk sejak {{ $rental->start_date->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-3.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.checkout', $rental) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="end_date" class="sc-label">
                        Tanggal Keluar <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', now()->toDateString()) }}"
                        min="{{ $rental->start_date->toDateString() }}"
                        required
                        class="sc-input"
                    >
                </div>

                <label for="key_returned" class="flex items-start gap-3 p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 cursor-pointer select-none">
                    <input
                        id="key_returned"
                        name="key_returned"
                        type="checkbox"
                        value="1"
                        @checked(old('key_returned'))
                        class="mt-0.5 w-4 h-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900"
                    >
                    <div>
                        <div class="text-sm font-medium text-zinc-950">Kunci kamar sudah dikembalikan</div>
                        <div class="text-xs text-zinc-500 mt-0.5">
                            Biarkan kosong jika penghuni belum mengembalikan kunci. MiniKos akan menampilkan pengingat di Beranda.
                        </div>
                    </div>
                </label>

                <div>
                    <label for="notes" class="sc-label">
                        Catatan Keluar <span class="font-normal text-zinc-400">(Opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Keluar karena pindah kerja"
                        class="sc-input"
                    >{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        onclick="return confirm('Yakin akhiri sewa {{ $rental->tenant->name }} di Kamar {{ $rental->room->room_number }}? Status kamar akan kembali Kosong.');"
                        class="w-full h-10 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-medium shadow-xs transition">
                        Simpan &amp; Kosongkan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
