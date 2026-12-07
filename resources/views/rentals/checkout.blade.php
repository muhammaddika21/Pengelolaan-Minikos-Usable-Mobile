@extends('layouts.app')

@section('title', 'Keluar Kos - Kamar ' . $rental->room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="ta-card p-5 sm:p-6 space-y-5">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Keluar Kos (Akhiri Sewa)</h1>
                <p class="text-sm text-gray-600 mt-1">
                    <strong class="text-gray-900">{{ $rental->tenant->name }}</strong> &bull; Kamar {{ $rental->room->room_number }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                    Masuk sejak {{ $rental->start_date->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-error-50 border border-error-100 text-error-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.checkout', $rental) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="end_date" class="ta-label">
                        Tanggal Keluar <span class="text-error-600">*</span>
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', now()->toDateString()) }}"
                        min="{{ $rental->start_date->toDateString() }}"
                        required
                        class="ta-input"
                    >
                </div>

                {{-- Kotak Centang Status Kunci --}}
                <label for="key_returned" class="flex items-start gap-3 p-4 rounded-xl bg-warning-50 border border-warning-100 cursor-pointer select-none">
                    <input
                        id="key_returned"
                        name="key_returned"
                        type="checkbox"
                        value="1"
                        @checked(old('key_returned'))
                        class="mt-0.5 w-4.5 h-4.5 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                    >
                    <div>
                        <div class="text-sm font-semibold text-gray-900">Kunci kamar sudah dikembalikan</div>
                        <div class="text-xs text-gray-600 mt-0.5">
                            Biarkan kosong jika penghuni belum mengembalikan kunci. MiniKos akan menampilkan pengingat di Beranda.
                        </div>
                    </div>
                </label>

                <div>
                    <label for="notes" class="ta-label">
                        Catatan Keluar <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="contoh: Keluar karena pindah kerja"
                        class="ta-input"
                    >{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        onclick="return confirm('Yakin akhiri sewa {{ $rental->tenant->name }} di Kamar {{ $rental->room->room_number }}? Status kamar akan kembali Kosong.');"
                        class="w-full py-3 rounded-lg bg-error-600 hover:bg-error-700 text-white text-sm font-semibold shadow-xs transition">
                        Simpan &amp; Kosongkan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
