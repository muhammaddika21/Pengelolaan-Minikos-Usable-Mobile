@extends('layouts.app')

@section('title', 'Kamar ' . $room->room_number)

@section('content')
    @php
        $badgeClasses = match ($room->status) {
            \App\Models\Room::STATUS_OCCUPIED => 'bg-success-50 text-success-700',
            \App\Models\Room::STATUS_AVAILABLE => 'bg-warning-50 text-warning-700',
            \App\Models\Room::STATUS_MAINTENANCE => 'bg-gray-100 text-gray-700',
            default => 'bg-gray-100 text-gray-600',
        };
    @endphp

    <div class="space-y-5">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Daftar Kamar
        </a>

        {{-- Kartu Informasi Utama Kamar --}}
        <div class="ta-card p-5 sm:p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Kamar {{ $room->room_number }}</h1>
                    <div class="text-xl font-bold text-brand-500 mt-1 tabular-nums">
                        Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                        <span class="text-sm font-normal text-gray-500">/ bulan</span>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClasses }}">
                    {{ $room->statusLabel() }}
                </span>
            </div>

            @if ($room->notes)
                <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-700">
                    <span class="font-semibold text-gray-900">Catatan:</span> {{ $room->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('rooms.edit', $room) }}"
                   class="ta-btn-primary flex-1 py-2.5 px-4 text-sm">
                    Ubah Harga / Catatan
                </a>

                @if (! $room->activeRental)
                    @php
                        $deleteConfirm = $room->rentals->isNotEmpty()
                            ? "Yakin mau menghapus Kamar {$room->room_number} dari daftar aktif? Riwayat penyewaan dan pembayaran sebelumnya tetap tersimpan aman."
                            : "Yakin mau menghapus Kamar {$room->room_number}? Data yang dihapus tidak bisa dikembalikan.";
                    @endphp
                    <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                          onsubmit="return confirm('{{ $deleteConfirm }}');"
                          class="sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ta-btn-danger w-full py-2.5 px-4 text-sm">
                            Hapus Kamar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Bagian Penghuni Aktif --}}
        <section class="ta-card p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="space-y-1.5 text-sm text-gray-600">
                    <a href="{{ route('tenants.show', $room->activeRental->tenant) }}"
                       class="text-lg font-bold text-brand-500 hover:underline">
                        {{ $room->activeRental->tenant->name }}
                    </a>
                    <div>Masuk sejak: <strong class="text-gray-900">{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div>Jatuh tempo: <strong class="text-gray-900">Setiap tanggal {{ $room->activeRental->due_day }}</strong></div>
                    <div>Tarif kontrak: <strong class="text-gray-900 tabular-nums">Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong></div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 pt-1">
                    <a href="{{ route('rentals.move.form', $room->activeRental) }}"
                       class="ta-btn-secondary py-2.5 px-3 text-sm">
                        Pindah Kamar
                    </a>
                    <a href="{{ route('rentals.checkout.form', $room->activeRental) }}"
                       class="ta-btn-danger py-2.5 px-3 text-sm">
                        Keluar Kos
                    </a>
                </div>
            @elseif ($room->isAvailable())
                <p class="text-sm text-gray-500">
                    Kamar ini sedang kosong dan siap ditempati.
                </p>
                <a href="{{ route('rentals.create', ['room_id' => $room->id]) }}"
                   class="ta-btn-primary w-full py-2.5 px-4 text-sm">
                    + Isi Penghuni ke Kamar Ini
                </a>
            @else
                <p class="text-sm text-gray-500">
                    Kamar ini sedang dalam status <strong class="text-gray-800">Perbaikan</strong>. Ubah status menjadi <strong class="text-gray-800">Kosong</strong> terlebih dahulu untuk memasukkan penghuni.
                </p>
            @endif
        </section>

        {{-- Riwayat Penyewaan Sebelumnya --}}
        @if ($room->rentals->isNotEmpty())
            <section class="ta-card p-5 sm:p-6">
                <h2 class="text-base font-semibold text-gray-900 mb-3">Riwayat Penghuni</h2>
                <div class="space-y-2.5">
                    @foreach ($room->rentals as $rental)
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('tenants.show', $rental->tenant) }}" class="font-semibold text-sm text-gray-900 hover:text-brand-500">
                                    {{ $rental->tenant->name }}
                                </a>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'bg-success-50 text-success-700' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'Aktif' : 'Sudah Keluar' }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $rental->start_date->format('d/m/Y') }}
                                &ndash;
                                {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Sekarang' }}
                            </div>

                            @if ($rental->status === \App\Models\Rental::STATUS_ENDED)
                                @if (! $rental->key_returned)
                                    <div data-key-status-box class="pt-1 flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-error-50 text-error-700">
                                            Kunci belum kembali
                                        </span>
                                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}" data-ajax-key-form="history">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="ta-btn-primary px-3 py-1.5 text-xs">
                                                Tandai Kunci Kembali
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-xs font-semibold text-success-700">Kunci sudah dikembalikan ✓</div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
