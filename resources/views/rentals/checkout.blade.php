@extends('layouts.app')

@section('title', 'Keluar Kos - Kamar ' . $rental->room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-base font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Keluar Kos (Akhiri Sewa)</h1>
                <p class="text-base text-slate-600 mt-1">
                    <strong>{{ $rental->tenant->name }}</strong> &bull; Kamar {{ $rental->room->room_number }}
                </p>
                <p class="text-sm text-slate-500 mt-0.5">
                    Masuk sejak {{ $rental->start_date->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-base font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.checkout', $rental) }}" class="space-y-5">
                @csrf

                <div>
                    <label for="end_date" class="block text-base font-bold text-slate-800 mb-2">
                        Tanggal Keluar
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', now()->toDateString()) }}"
                        min="{{ $rental->start_date->toDateString() }}"
                        required
                        class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
                    >
                </div>

                {{-- Kotak Centang Besar: Status Kunci --}}
                <label for="key_returned" class="flex items-start gap-3.5 p-4 rounded-2xl bg-amber-50 border-2 border-amber-300 cursor-pointer select-none">
                    <input
                        id="key_returned"
                        name="key_returned"
                        type="checkbox"
                        value="1"
                        @checked(old('key_returned'))
                        class="mt-0.5 w-6 h-6 rounded border-amber-500 text-emerald-700 focus:ring-emerald-600"
                    >
                    <div>
                        <div class="text-base font-bold text-slate-900">Kunci kamar sudah dikembalikan</div>
                        <div class="text-sm text-slate-600 mt-0.5">
                            Biarkan kosong jika penghuni belum mengembalikan kunci. MiniKos akan menampilkan pengingat di Beranda.
                        </div>
                    </div>
                </label>

                <div>
                    <label for="notes" class="block text-base font-bold text-slate-800 mb-2">
                        Catatan Keluar <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="contoh: Keluar karena pindah kerja"
                        class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
                    >{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <button
                    type="submit"
                    onclick="return confirm('Yakin akhiri sewa {{ $rental->tenant->name }} di Kamar {{ $rental->room->room_number }}? Status kamar akan kembali Kosong.');"
                    class="w-full py-4 rounded-2xl bg-red-600 hover:bg-red-700 active:bg-red-800 text-white text-lg font-bold shadow-sm transition">
                    Simpan &amp; Kosongkan Kamar
                </button>
            </form>
        </div>
    </div>
@endsection
