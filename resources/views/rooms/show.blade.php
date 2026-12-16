@extends('layouts.app')

@section('title', 'Kamar ' . $room->room_number)

@section('content')
    @php
        $badgeClasses = match ($room->status) {
            \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-100 text-emerald-900',
            \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-100 text-amber-900',
            \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-200 text-slate-800',
            default => 'bg-slate-100 text-slate-700',
        };
    @endphp

    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Kamar
        </a>

        {{-- Kartu Informasi Utama Kamar --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <span class="shrink-0 w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center" aria-hidden="true">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2" />
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kamar {{ $room->room_number }}</h1>
                        <div class="text-lg font-extrabold text-emerald-800 mt-0.5">
                            Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                            <span class="text-sm font-normal text-slate-500">/ bulan</span>
                        </div>
                    </div>
                </div>
                <span class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-extrabold {{ $badgeClasses }}">
                    {{ $room->statusLabel() }}
                </span>
            </div>

            @if ($room->notes)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm text-slate-700 leading-relaxed">
                    <span class="font-bold text-slate-900">Catatan:</span> {{ $room->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-2.5">
                <a href="{{ route('rooms.edit', $room) }}"
                   class="w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-center text-base font-bold shadow-xs transition">
                    Ubah Harga / Catatan
                </a>

                @if (! $room->activeRental)
                    @php
                        $deleteConfirm = $room->rentals->isNotEmpty()
                            ? "Yakin mau menghapus Kamar {$room->room_number} dari daftar aktif? Riwayat penyewaan dan pembayaran sebelumnya tetap tersimpan aman."
                            : "Yakin mau menghapus Kamar {$room->room_number}? Data yang dihapus tidak bisa dikembalikan.";
                    @endphp
                    <form method="POST"
                          action="{{ route('rooms.destroy', $room) }}"
                          data-confirm-title="Hapus Kamar {{ $room->room_number }}?"
                          data-confirm-message="{{ $deleteConfirm }}"
                          data-confirm-label="Ya, Hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-3.5 rounded-2xl bg-white hover:bg-red-50 border border-red-200 text-red-700 text-base font-bold transition">
                            Hapus Kamar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Bagian Penghuni Aktif --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="flex items-center gap-3.5">
                    <div class="shrink-0 w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-extrabold text-lg">
                        {{ strtoupper(mb_substr($room->activeRental->tenant->name, 0, 1)) }}
                    </div>
                    <div>
                        <a href="{{ route('tenants.show', $room->activeRental->tenant) }}"
                           class="text-xl font-extrabold text-emerald-800 hover:underline">
                            {{ $room->activeRental->tenant->name }}
                        </a>
                        <div class="text-sm text-slate-500">Ketuk nama untuk lihat identitas &amp; dokumen</div>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5 text-sm text-slate-700">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Masuk sejak</span>
                        <strong class="text-slate-900">{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Jatuh tempo</span>
                        <strong class="text-slate-900">Setiap tanggal {{ $room->activeRental->due_day }}</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Tarif kontrak</span>
                        <strong class="text-emerald-800">Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <a href="{{ route('rentals.move.form', $room->activeRental) }}"
                       class="py-3 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-900 text-center text-sm font-bold transition">
                        Pindah Kamar
                    </a>
                    <a href="{{ route('rentals.checkout.form', $room->activeRental) }}"
                       class="py-3 px-3 rounded-2xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-center text-sm font-bold transition">
                        Keluar Kos
                    </a>
                </div>
            @elseif ($room->isAvailable())
                <p class="text-base text-slate-600">
                    Kamar ini sedang kosong dan siap ditempati.
                </p>
                <a href="{{ route('rentals.create', ['room_id' => $room->id]) }}"
                   class="block w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold shadow-xs transition">
                    + Isi Penghuni ke Kamar Ini
                </a>
            @else
                <p class="text-base text-slate-600">
                    Kamar ini sedang dalam status <strong>Perbaikan</strong>. Ubah status menjadi <strong>Kosong</strong> terlebih dahulu untuk memasukkan penghuni.
                </p>
            @endif
        </section>

        {{-- Riwayat Penyewaan Sebelumnya --}}
        @if ($room->rentals->isNotEmpty())
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
                <h2 class="text-lg font-extrabold text-slate-900 mb-3">Riwayat Penghuni</h2>
                <div class="space-y-2.5">
                    @foreach ($room->rentals as $rental)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('tenants.show', $rental->tenant) }}" class="font-bold text-base text-slate-900 hover:underline">
                                    {{ $rental->tenant->name }}
                                </a>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-lg {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'Aktif' : 'Sudah Keluar' }}
                                </span>
                            </div>
                            <div class="text-sm text-slate-600">
                                {{ $rental->start_date->format('d/m/Y') }}
                                &ndash;
                                {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Sekarang' }}
                            </div>

                            @if ($rental->status === \App\Models\Rental::STATUS_ENDED)
                                @if (! $rental->key_returned)
                                    <div data-key-status-box class="pt-1 flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-red-100 text-red-800">
                                            Kunci belum kembali
                                        </span>
                                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="history">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                                                Tandai Kunci Kembali
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-xs font-semibold text-emerald-700">Kunci sudah dikembalikan ✓</div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
