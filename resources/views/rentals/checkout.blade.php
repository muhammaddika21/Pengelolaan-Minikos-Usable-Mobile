@extends('layouts.app')

@section('title', 'Keluar Kos - Kamar ' . $rental->room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-5">
            <div class="p-4 rounded-xl bg-red-50/70 border border-red-200 space-y-1">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Keluar Kos (Akhiri Sewa)</h1>
                <p class="text-base text-slate-700">
                    <strong>{{ $rental->tenant->name }}</strong> &bull; Kamar {{ $rental->room->room_number }}
                </p>
                <p class="text-xs text-slate-500">
                    Masuk sejak {{ $rental->start_date->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-red-50 border border-red-200 shadow-xs text-red-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('rentals.checkout', $rental) }}"
                  data-confirm-title="Akhiri Sewa Kamar {{ $rental->room->room_number }}?"
                  data-confirm-message="Yakin akhiri sewa {{ $rental->tenant->name }} di Kamar {{ $rental->room->room_number }}? Status kamar akan kembali Kosong."
                  data-confirm-label="Ya, Kosongkan"
                  data-confirm-variant="danger"
                  class="space-y-5">
                @csrf

                <div>
                    <label for="end_date" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Tanggal Keluar
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', now()->toDateString()) }}"
                        min="{{ $rental->start_date->toDateString() }}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                </div>

                {{-- Kotak Centang Besar: Status Kunci --}}
                <label for="key_returned" class="flex items-start gap-3.5 p-4 rounded-xl bg-amber-50/80 border border-amber-200 cursor-pointer select-none">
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
                        <div class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                            Biarkan kosong jika penghuni belum mengembalikan kunci. MiniKos akan menampilkan pengingat di Beranda.
                        </div>
                    </div>
                </label>

                <div>
                    <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Catatan Keluar <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="contoh: Keluar karena pindah kerja"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full py-4 rounded-xl bg-red-600 hover:bg-red-700 active:bg-red-800 text-white text-lg font-bold shadow-md shadow-red-900/15 transition">
                    Simpan &amp; Kosongkan Kamar
                </button>
            </form>
        </div>
    </div>
@endsection
