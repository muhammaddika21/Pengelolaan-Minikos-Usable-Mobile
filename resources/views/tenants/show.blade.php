@extends('layouts.app')

@section('title', $tenant->name)

@section('content')
    <div class="space-y-5">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Daftar Penghuni
        </a>

        {{-- Kartu Identitas Penghuni --}}
        <div class="ta-card p-5 sm:p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-600 font-bold text-base flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($tenant->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $tenant->name }}</h1>
                        @if ($tenant->isMarried() && $tenant->spouse_name)
                            <div class="text-sm text-gray-600 mt-0.5">Pasangan: <strong class="text-gray-900">{{ $tenant->spouse_name }}</strong></div>
                        @endif
                        <div class="text-xs sm:text-sm text-gray-500 mt-1">
                            {{ $tenant->maritalStatusLabel() }}
                            @if ($tenant->phone)
                                &bull; {{ $tenant->phone }}
                            @endif
                        </div>
                    </div>
                </div>

                @if ($tenant->activeRental)
                    <a href="{{ route('rooms.show', $tenant->activeRental->room) }}"
                       class="shrink-0 px-3 py-1 rounded-full bg-success-50 text-success-700 text-xs font-semibold">
                        Kamar {{ $tenant->activeRental->room->room_number }}
                    </a>
                @endif
            </div>

            {{-- Tombol Cepat WhatsApp --}}
            @if ($tenant->whatsappUrl())
                <a href="{{ $tenant->whatsappUrl() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg bg-success-600 hover:bg-success-700 text-white text-sm font-semibold transition">
                    Chat WhatsApp
                </a>
            @endif

            @if ($tenant->notes)
                <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-700">
                    <span class="font-semibold text-gray-900">Catatan:</span> {{ $tenant->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-2.5">
                @if ($tenant->activeRental)
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('rentals.move.form', $tenant->activeRental) }}"
                           class="ta-btn-secondary py-2.5 px-3 text-sm">
                            Pindah Kamar
                        </a>
                        <a href="{{ route('rentals.checkout.form', $tenant->activeRental) }}"
                           class="ta-btn-danger py-2.5 px-3 text-sm">
                            Keluar Kos
                        </a>
                    </div>
                @else
                    <a href="{{ route('rentals.create', ['tenant_id' => $tenant->id]) }}"
                       class="ta-btn-primary w-full py-2.5 px-4 text-sm">
                        + Masukkan ke Kamar Kosong
                    </a>
                @endif

                <a href="{{ route('tenants.edit', $tenant) }}"
                   class="ta-btn-secondary w-full py-2.5 px-4 text-sm">
                    Ubah Data / Unggah Dokumen
                </a>

                @if ($tenant->rentals->isEmpty())
                    <form method="POST" action="{{ route('tenants.destroy', $tenant) }}"
                          onsubmit="return confirm('Yakin mau menghapus data {{ $tenant->name }}? Semua foto dokumennya juga akan dihapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ta-btn-danger w-full py-2.5 px-4 text-sm">
                            Hapus Penghuni
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Kartu Dokumen Identitas Privat --}}
        <section class="ta-card p-5 sm:p-6 space-y-3">
            <h2 class="text-base font-semibold text-gray-900">Dokumen Identitas</h2>

            @php
                $docs = [
                    ['type' => 'ktp', 'label' => 'Foto KTP'],
                ];
                if ($tenant->isMarried()) {
                    $docs[] = ['type' => 'kk', 'label' => 'Foto Kartu Keluarga (KK)'];
                    $docs[] = ['type' => 'marriage_book', 'label' => 'Foto Buku Nikah'];
                }
            @endphp

            <div class="space-y-2.5">
                @foreach ($docs as $doc)
                    <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-sm text-gray-900">{{ $doc['label'] }}</div>
                            <div class="text-xs text-success-700 font-medium mt-0.5">
                                Sudah tersimpan aman
                            </div>
                        </div>

                        <a href="{{ route('tenants.document', ['tenant' => $tenant, 'type' => $doc['type']]) }}"
                           target="_blank"
                           class="ta-btn-secondary shrink-0 px-3.5 py-2 text-xs">
                            Lihat
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Riwayat Sewa Penghuni --}}
        @if ($tenant->rentals->isNotEmpty())
            <section class="ta-card p-5 sm:p-6">
                <h2 class="text-base font-semibold text-gray-900 mb-3">Riwayat Sewa</h2>
                <div class="space-y-2.5">
                    @foreach ($tenant->rentals as $rental)
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200 space-y-2">
                            <div class="flex items-center justify-between">
                                @if ($rental->room->trashed())
                                    <span class="font-semibold text-sm text-gray-700">
                                        Kamar {{ $rental->room->room_number }} <span class="text-xs font-normal text-gray-500">(Sudah dihapus)</span>
                                    </span>
                                @else
                                    <a href="{{ route('rooms.show', $rental->room) }}" class="font-semibold text-sm text-gray-900 hover:text-brand-500">
                                        Kamar {{ $rental->room->room_number }}
                                    </a>
                                @endif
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
