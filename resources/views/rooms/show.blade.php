@extends('layouts.app')

@section('title', 'Kamar ' . $room->room_number)

@section('content')
    @php
        $badgeClasses = match ($room->status) {
            \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-100 text-amber-900 border-amber-300',
            \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-200 text-slate-800 border-slate-300',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    @endphp

    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-base font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Kamar
        </a>

        {{-- Kartu Informasi Utama Kamar --}}
        <div class="bg-white rounded-3xl border-2 border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Kamar {{ $room->room_number }}</h1>
                    <div class="text-xl font-extrabold text-emerald-800 mt-1">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-500">/ bulan</span>
                    </div>
                </div>
                <span class="px-3.5 py-1.5 rounded-xl border text-sm font-bold {{ $badgeClasses }}">
                    {{ $room->statusLabel() }}
                </span>
            </div>

            @if ($room->notes)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-base text-slate-700">
                    <span class="font-bold text-slate-900">Catatan:</span> {{ $room->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-3">
                <a href="{{ route('rooms.edit', $room) }}"
                   class="w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold transition">
                    Ubah Harga / Catatan
                </a>

                @if (! $room->activeRental)
                    @php
                        $deleteConfirm = $room->rentals->isNotEmpty()
                            ? "Yakin mau menghapus Kamar {$room->room_number} dari daftar aktif? Riwayat penyewaan dan pembayaran sebelumnya tetap tersimpan aman."
                            : "Yakin mau menghapus Kamar {$room->room_number}? Data yang dihapus tidak bisa dikembalikan.";
                    @endphp
                    <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                          onsubmit="return confirm('{{ $deleteConfirm }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-3.5 rounded-2xl bg-white hover:bg-red-50 border-2 border-red-300 text-red-700 text-base font-bold transition">
                            Hapus Kamar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Bagian Penghuni Aktif --}}
        <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="space-y-1.5 text-base text-slate-700">
                    <a href="{{ route('tenants.show', $room->activeRental->tenant) }}"
                       class="text-xl font-bold text-emerald-800 hover:underline">
                        {{ $room->activeRental->tenant->name }}
                    </a>
                    <div>Masuk sejak: <strong>{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div>Jatuh tempo: <strong>Setiap tanggal {{ $room->activeRental->due_day }}</strong></div>
                    <div>Tarif kontrak: <strong>Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong></div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <a href="{{ route('rentals.move.form', $room->activeRental) }}"
                       class="py-3 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-900 text-center text-sm font-bold transition">
                        Pindah Kamar
                    </a>
                    <a href="{{ route('rentals.checkout.form', $room->activeRental) }}"
                       class="py-3 px-3 rounded-2xl bg-red-50 hover:bg-red-100 border-2 border-red-300 text-red-800 text-center text-sm font-bold transition">
                        Keluar Kos
                    </a>
                </div>
            @elseif ($room->isAvailable())
                <p class="text-base text-slate-600">
                    Kamar ini sedang kosong dan siap ditempati.
                </p>
                <a href="{{ route('rentals.create', ['room_id' => $room->id]) }}"
                   class="block w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold transition">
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
            <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-lg font-bold text-slate-900 mb-3">Riwayat Penghuni</h2>
                <div class="space-y-2.5">
                    @foreach ($room->rentals as $rental)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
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
                                                    class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold">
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
