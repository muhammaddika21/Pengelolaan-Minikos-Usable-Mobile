@extends('layouts.app')

@section('title', 'Kamar ' . $room->room_number)

@section('content')
    @php
        $dotColor = match ($room->status) {
            \App\Models\Room::STATUS_OCCUPIED => 'bg-emerald-500',
            \App\Models\Room::STATUS_AVAILABLE => 'bg-amber-500',
            default => 'bg-zinc-400',
        };
    @endphp

    <div class="space-y-5">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Daftar Kamar
        </a>

        {{-- Kartu Utama Kamar --}}
        <div class="sc-card p-5 sm:p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Kamar {{ $room->room_number }}</h1>
                    <div class="text-lg font-semibold text-zinc-700 mt-1 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-sm font-normal text-zinc-500">/ bulan</span>
                    </div>
                </div>
                <span class="sc-badge">
                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                    {{ $room->statusLabel() }}
                </span>
            </div>

            @if ($room->notes)
                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-sm text-zinc-700">
                    <span class="font-medium text-zinc-950">Catatan:</span> {{ $room->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col sm:flex-row gap-2">
                <a href="{{ route('rooms.edit', $room) }}"
                   class="sc-btn flex-1 h-9 px-4">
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
                        <button type="submit" class="sc-btn-destructive w-full h-9 px-4">
                            Hapus Kamar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Penghuni Saat Ini --}}
        <section class="sc-card p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-semibold tracking-tight text-zinc-950">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="space-y-1 text-sm text-zinc-600">
                    <a href="{{ route('tenants.show', $room->activeRental->tenant) }}"
                       class="text-base font-semibold text-zinc-950 underline underline-offset-4 hover:text-zinc-700">
                        {{ $room->activeRental->tenant->name }}
                    </a>
                    <div>Masuk sejak: <strong class="text-zinc-900">{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div>Jatuh tempo: <strong class="text-zinc-900">Setiap tanggal {{ $room->activeRental->due_day }}</strong></div>
                    <div>Tarif kontrak: <strong class="text-zinc-900 tabular-nums">Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong></div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ route('rentals.move.form', $room->activeRental) }}"
                       class="sc-btn-outline h-9 px-3">
                        Pindah Kamar
                    </a>
                    <a href="{{ route('rentals.checkout.form', $room->activeRental) }}"
                       class="sc-btn-destructive h-9 px-3">
                        Keluar Kos
                    </a>
                </div>
            @elseif ($room->isAvailable())
                <p class="text-sm text-zinc-500">
                    Kamar ini sedang kosong dan siap ditempati.
                </p>
                <a href="{{ route('rentals.create', ['room_id' => $room->id]) }}"
                   class="sc-btn w-full h-9 px-4">
                    + Isi Penghuni ke Kamar Ini
                </a>
            @else
                <p class="text-sm text-zinc-500">
                    Kamar ini sedang dalam status <strong class="text-zinc-900">Perbaikan</strong>. Ubah status menjadi <strong class="text-zinc-900">Kosong</strong> terlebih dahulu untuk memasukkan penghuni.
                </p>
            @endif
        </section>

        {{-- Riwayat Penghuni --}}
        @if ($room->rentals->isNotEmpty())
            <section class="sc-card p-5 sm:p-6">
                <h2 class="text-base font-semibold tracking-tight text-zinc-950 mb-3">Riwayat Penghuni</h2>
                <div class="divide-y divide-zinc-100">
                    @foreach ($room->rentals as $rental)
                        <div class="py-3 first:pt-0 last:pb-0 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('tenants.show', $rental->tenant) }}" class="font-medium text-sm text-zinc-950 hover:underline">
                                    {{ $rental->tenant->name }}
                                </a>
                                <span class="sc-badge">
                                    {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'Aktif' : 'Sudah Keluar' }}
                                </span>
                            </div>
                            <div class="text-xs text-zinc-500">
                                {{ $rental->start_date->format('d/m/Y') }}
                                &ndash;
                                {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Sekarang' }}
                            </div>

                            @if ($rental->status === \App\Models\Rental::STATUS_ENDED)
                                @if (! $rental->key_returned)
                                    <div data-key-status-box class="pt-1 flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-red-50 border border-red-200 px-2 py-0.5 text-xs font-medium text-red-700">
                                            Kunci belum kembali
                                        </span>
                                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="history">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="sc-btn h-7 px-2.5 text-xs">
                                                Tandai Kunci Kembali
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-xs font-medium text-emerald-700">Kunci sudah dikembalikan ✓</div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
