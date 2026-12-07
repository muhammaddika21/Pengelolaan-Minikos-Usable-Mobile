@extends('layouts.app')

@section('title', $tenant->name)

@section('content')
    <div class="space-y-5">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Daftar Penghuni
        </a>

        {{-- Kartu Identitas --}}
        <div class="sc-card p-5 sm:p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-11 h-11 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-900 font-semibold text-sm flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($tenant->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl font-semibold tracking-tight text-zinc-950">{{ $tenant->name }}</h1>
                        @if ($tenant->isMarried() && $tenant->spouse_name)
                            <div class="text-sm text-zinc-600 mt-0.5">Pasangan: <strong class="text-zinc-950">{{ $tenant->spouse_name }}</strong></div>
                        @endif
                        <div class="text-xs sm:text-sm text-zinc-500 mt-1">
                            {{ $tenant->maritalStatusLabel() }}
                            @if ($tenant->phone)
                                &bull; {{ $tenant->phone }}
                            @endif
                        </div>
                    </div>
                </div>

                @if ($tenant->activeRental)
                    <a href="{{ route('rooms.show', $tenant->activeRental->room) }}"
                       class="sc-badge shrink-0 hover:bg-zinc-50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Kamar {{ $tenant->activeRental->room->room_number }}
                    </a>
                @endif
            </div>

            @if ($tenant->whatsappUrl())
                <a href="{{ $tenant->whatsappUrl() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="sc-btn-outline w-full h-9 px-4">
                    Chat WhatsApp
                </a>
            @endif

            @if ($tenant->notes)
                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-sm text-zinc-700">
                    <span class="font-medium text-zinc-950">Catatan:</span> {{ $tenant->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-2">
                @if ($tenant->activeRental)
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('rentals.move.form', $tenant->activeRental) }}"
                           class="sc-btn-outline h-9 px-3">
                            Pindah Kamar
                        </a>
                        <a href="{{ route('rentals.checkout.form', $tenant->activeRental) }}"
                           class="sc-btn-destructive h-9 px-3">
                            Keluar Kos
                        </a>
                    </div>
                @else
                    <a href="{{ route('rentals.create', ['tenant_id' => $tenant->id]) }}"
                       class="sc-btn w-full h-9 px-4">
                        + Masukkan ke Kamar Kosong
                    </a>
                @endif

                <a href="{{ route('tenants.edit', $tenant) }}"
                   class="sc-btn-outline w-full h-9 px-4">
                    Ubah Data / Unggah Dokumen
                </a>

                @if ($tenant->rentals->isEmpty())
                    <form method="POST" action="{{ route('tenants.destroy', $tenant) }}"
                          onsubmit="return confirm('Yakin mau menghapus data {{ $tenant->name }}? Semua foto dokumennya juga akan dihapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sc-btn-destructive w-full h-9 px-4">
                            Hapus Penghuni
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Dokumen Identitas --}}
        <section class="sc-card p-5 sm:p-6 space-y-3">
            <h2 class="text-base font-semibold tracking-tight text-zinc-950">Dokumen Identitas</h2>

            @php
                $docs = [
                    ['type' => 'ktp', 'label' => 'Foto KTP'],
                ];
                if ($tenant->isMarried()) {
                    $docs[] = ['type' => 'kk', 'label' => 'Foto Kartu Keluarga (KK)'];
                    $docs[] = ['type' => 'marriage_book', 'label' => 'Foto Buku Nikah'];
                }
            @endphp

            <div class="divide-y divide-zinc-100">
                @foreach ($docs as $doc)
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-medium text-sm text-zinc-950">{{ $doc['label'] }}</div>
                            <div class="text-xs text-zinc-500 mt-0.5">Sudah tersimpan aman</div>
                        </div>

                        <a href="{{ route('tenants.document', ['tenant' => $tenant, 'type' => $doc['type']]) }}"
                           target="_blank"
                           class="sc-btn-outline shrink-0 h-8 px-3 text-xs">
                            Lihat
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Riwayat Sewa --}}
        @if ($tenant->rentals->isNotEmpty())
            <section class="sc-card p-5 sm:p-6">
                <h2 class="text-base font-semibold tracking-tight text-zinc-950 mb-3">Riwayat Sewa</h2>
                <div class="divide-y divide-zinc-100">
                    @foreach ($tenant->rentals as $rental)
                        <div class="py-3 first:pt-0 last:pb-0 space-y-1.5">
                            <div class="flex items-center justify-between">
                                @if ($rental->room->trashed())
                                    <span class="font-medium text-sm text-zinc-600">
                                        Kamar {{ $rental->room->room_number }} <span class="text-xs font-normal text-zinc-400">(Sudah dihapus)</span>
                                    </span>
                                @else
                                    <a href="{{ route('rooms.show', $rental->room) }}" class="font-medium text-sm text-zinc-950 hover:underline">
                                        Kamar {{ $rental->room->room_number }}
                                    </a>
                                @endif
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
