@extends('layouts.app')

@section('title', 'Keluar Kos - Kamar ' . $rental->room->room_number)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.show', $rental->room) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Kamar {{ $rental->room->room_number }}
        </a>

        <div class="mk-card p-5 space-y-5">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Keluar Kos (Akhiri Sewa)</h1>
                <p class="text-sm text-slate-600 mt-1">
                    <strong class="text-slate-900">{{ $rental->tenant->name }}</strong> &bull; Kamar {{ $rental->room->room_number }}
                </p>
                <p class="text-xs text-slate-500 mt-0.5">
                    Masuk sejak {{ $rental->start_date->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.checkout', $rental) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="end_date" class="mk-label">
                        Tanggal Keluar <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', now()->toDateString()) }}"
                        min="{{ $rental->start_date->toDateString() }}"
                        required
                        class="mk-input"
                    >
                </div>

                {{-- Kotak Centang Status Kunci (Border 1px Amber) --}}
                <label for="key_returned" class="flex items-start gap-3 p-4 rounded-xl bg-amber-50/70 border border-amber-200 cursor-pointer select-none">
                    <input
                        id="key_returned"
                        name="key_returned"
                        type="checkbox"
                        value="1"
                        @checked(old('key_returned'))
                        class="mt-0.5 w-5 h-5 rounded border-amber-400 text-emerald-700 focus:ring-emerald-600"
                    >
                    <div>
                        <div class="text-sm font-bold text-slate-900">Kunci kamar sudah dikembalikan</div>
                        <div class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                            Biarkan kosong jika penghuni belum mengembalikan kunci. MiniKos akan menampilkan pengingat di Beranda.
                        </div>
                    </div>
                </label>

                <div>
                    <label for="notes" class="mk-label">
                        Catatan Keluar <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="contoh: Keluar karena pindah kerja"
                        class="mk-input"
                    >{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <div class="pt-1">
                    <button
                        type="submit"
                        onclick="return confirm('Yakin akhiri sewa {{ $rental->tenant->name }} di Kamar {{ $rental->room->room_number }}? Status kamar akan kembali Kosong.');"
                        class="w-full py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white text-base font-bold transition">
                        Simpan &amp; Kosongkan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
