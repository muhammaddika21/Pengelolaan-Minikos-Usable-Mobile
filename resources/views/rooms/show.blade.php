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

                @if ($room->rentals->isEmpty())
                    <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                          onsubmit="return confirm('Yakin mau menghapus Kamar {{ $room->room_number }}? Data yang dihapus tidak bisa dikembalikan.');">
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
        <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-lg font-bold text-slate-900">Penghuni Saat Ini</h2>

            @if ($room->activeRental)
                <div class="mt-3 space-y-1.5 text-base text-slate-700">
                    <div class="text-lg font-bold text-slate-900">{{ $room->activeRental->tenant->name }}</div>
                    <div>Masuk sejak: <strong>{{ $room->activeRental->start_date->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div>Jatuh tempo: <strong>Setiap tanggal {{ $room->activeRental->due_day }}</strong></div>
                    <div>Tarif kontrak: <strong>Rp {{ number_format($room->activeRental->monthly_price, 0, ',', '.') }}/bulan</strong></div>
                </div>
            @else
                <p class="mt-2 text-base text-slate-600">
                    Kamar ini belum ada penghuninya. Nanti di menu Penyewaan, Ibu bisa langsung memasukkan penghuni baru ke kamar ini.
                </p>
            @endif
        </section>

        {{-- Riwayat Penyewaan Sebelumnya --}}
        @if ($room->rentals->isNotEmpty())
            <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-lg font-bold text-slate-900 mb-3">Riwayat Penghuni</h2>
                <div class="space-y-2.5">
                    @foreach ($room->rentals as $rental)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-base text-slate-900">{{ $rental->tenant->name }}</span>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-lg {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $rental->status === \App\Models\Rental::STATUS_ACTIVE ? 'Aktif' : 'Sudah Keluar' }}
                                </span>
                            </div>
                            <div class="text-sm text-slate-600 mt-1">
                                {{ $rental->start_date->format('d/m/Y') }}
                                &ndash;
                                {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Sekarang' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
