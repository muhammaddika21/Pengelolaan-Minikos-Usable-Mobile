@extends('layouts.app')

@section('title', 'Kamar ' . $room->room_number)

@section('content')
    @php
        $badgeClasses = match ($room->status) {
            \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-50 text-amber-800 border-amber-200',
            \App\Models\Room::STATUS_MAINTENANCE => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    @endphp

    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Kamar
        </a>

        {{-- Kartu Informasi Utama Kamar --}}
        <div class="mk-card p-5 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Kamar {{ $room->room_number }}</h1>
                    <div class="text-xl font-extrabold text-emerald-700 mt-1 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-500">/ bulan</span>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $badgeClasses }}">
                    {{ $room->statusLabel() }}
                </span>
            </div>

            @if ($room->notes)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700">
                    <span class="font-bold text-slate-900">Catatan:</span> {{ $room->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-2.5">
                <a href="{{ route('rooms.edit', $room) }}"
                   class="mk-btn-primary w-full py-3 text-sm">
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
                        <button type="submit" class="mk-btn-danger w-full py-3 text-sm">
                            Hapus Kamar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Bagian Penghuni Aktif --}}
        <section class="mk-card p-5 space-y-4">
            <h2 class="text-base font-bold text-slate-900">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="space-y-1.5 text-sm text-slate-600">
                    <a href="{{ route('tenants.show', $room->activeRental->tenant) }}"
                       class="text-lg font-bold text-emerald-700 hover:underline">
                        {{ $room->activeRental->tenant->name }}
                    </a>
                    <div>Masuk sejak: <strong class="text-slate-900">{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div>Jatuh tempo: <strong class="text-slate-900">Setiap tanggal {{ $room->activeRental->due_day }}</strong></div>
                    <div>Tarif kontrak: <strong class="text-slate-900 tabular-nums">Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong></div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 pt-1">
                    <a href="{{ route('rentals.move.form', $room->activeRental) }}"
                       class="mk-btn-secondary py-2.5 px-3 text-sm">
                        Pindah Kamar
                    </a>
                    <a href="{{ route('rentals.checkout.form', $room->activeRental) }}"
                       class="mk-btn-danger py-2.5 px-3 text-sm">
                        Keluar Kos
                    </a>
                </div>
            @elseif ($room->isAvailable())
                <p class="text-sm text-slate-600">
                    Kamar ini sedang kosong dan siap ditempati.
                </p>
                <a href="{{ route('rentals.create', ['room_id' => $room->id]) }}"
                   class="mk-btn-primary w-full py-3 text-sm">
                    + Isi Penghuni ke Kamar Ini
                </a>
            @else
                <p class="text-sm text-slate-600">
                    Kamar ini sedang dalam status <strong class="text-slate-900">Perbaikan</strong>. Ubah status menjadi <strong class="text-slate-900">Kosong</strong> terlebih dahulu untuk memasukkan penghuni.
                </p>
            @endif
        </section>

        {{-- Riwayat Penyewaan Sebelumnya --}}
        @if ($room->rentals->isNotEmpty())
            <section class="mk-card p-5">
                <h2 class="text-base font-bold text-slate-900 mb-3">Riwayat Penghuni</h2>
                <div class="divide-y divide-slate-100">
                    @foreach ($room->rentals as $rental)
                        <div class="py-3 first:pt-0 last:pb-0 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('tenants.show', $rental->tenant) }}" class="font-bold text-sm text-slate-900 hover:underline">
                                    {{ $rental->tenant->name }}
                                </a>
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'Aktif' : 'Sudah Keluar' }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $rental->start_date->format('d/m/Y') }}
                                &ndash;
                                {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Sekarang' }}
                            </div>

                            @if ($rental->status === \App\Models\Rental::STATUS_ENDED)
                                @if (! $rental->key_returned)
                                    <div data-key-status-box class="pt-1 flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                            Kunci belum kembali
                                        </span>
                                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="history">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="mk-btn-primary px-3 py-1.5 text-xs">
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
