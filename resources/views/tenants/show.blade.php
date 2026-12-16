@extends('layouts.app')

@section('title', $tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Penghuni
        </a>

        {{-- Kartu Identitas & Tombol Hubungi (WA) --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="shrink-0 w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-extrabold text-lg">
                        {{ strtoupper(mb_substr($tenant->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $tenant->name }}</h1>
                        @if ($tenant->isMarried() && $tenant->spouse_name)
                            <div class="text-sm text-slate-700 mt-0.5">Pasangan: <strong>{{ $tenant->spouse_name }}</strong></div>
                        @endif
                        <div class="text-sm text-slate-500 mt-1">
                            {{ $tenant->maritalStatusLabel() }}
                            @if ($tenant->phone)
                                &bull; {{ $tenant->phone }}
                            @endif
                        </div>
                    </div>
                </div>

                @if ($tenant->activeRental)
                    <a href="{{ route('rooms.show', $tenant->activeRental->room) }}"
                       class="shrink-0 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-extrabold hover:bg-emerald-200 transition">
                        Kamar {{ $tenant->activeRental->room->room_number }}
                    </a>
                @endif
            </div>

            {{-- Tombol Cepat WhatsApp --}}
            @if ($tenant->whatsappUrl())
                <a href="{{ $tenant->whatsappUrl() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full py-3.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-base font-bold shadow-xs transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 6l-3 1 1-3a9 9 0 113.998 2.998L6 20z" />
                    </svg>
                    <span>Chat WhatsApp</span>
                </a>
            @endif

            @if ($tenant->notes)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm text-slate-700 leading-relaxed">
                    <span class="font-bold text-slate-900">Catatan:</span> {{ $tenant->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-2.5">
                @if ($tenant->activeRental)
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('rentals.move.form', $tenant->activeRental) }}"
                           class="py-3 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-900 text-center text-sm font-bold transition">
                            Pindah Kamar
                        </a>
                        <a href="{{ route('rentals.checkout.form', $tenant->activeRental) }}"
                           class="py-3 px-3 rounded-2xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-center text-sm font-bold transition">
                            Keluar Kos
                        </a>
                    </div>
                @else
                    <a href="{{ route('rentals.create', ['tenant_id' => $tenant->id]) }}"
                       class="w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold shadow-xs transition">
                        + Masukkan ke Kamar Kosong
                    </a>
                @endif

                <a href="{{ route('tenants.edit', $tenant) }}"
                   class="w-full py-3.5 rounded-2xl bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-center text-base font-bold transition">
                    Ubah Data / Unggah Dokumen
                </a>

                @if ($tenant->rentals->isEmpty())
                    <form method="POST"
                          action="{{ route('tenants.destroy', $tenant) }}"
                          data-confirm-title="Hapus Data Penghuni?"
                          data-confirm-message="Yakin mau menghapus data {{ $tenant->name }}? Semua foto dokumennya juga akan dihapus."
                          data-confirm-label="Ya, Hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-3.5 rounded-2xl bg-white hover:bg-red-50 border border-red-200 text-red-700 text-base font-bold transition">
                            Hapus Penghuni
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Kartu Dokumen Identitas Privat (Preview via Lightbox di Dalam Aplikasi) --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-3">
            <h2 class="text-lg font-extrabold text-slate-900">Dokumen Identitas</h2>

            @php
                $docs = [
                    ['type' => 'ktp', 'label' => 'Foto KTP', 'path' => $tenant->ktp_path],
                ];
                if ($tenant->isMarried()) {
                    $docs[] = ['type' => 'kk', 'label' => 'Foto Kartu Keluarga (KK)', 'path' => $tenant->kk_path];
                    $docs[] = ['type' => 'marriage_book', 'label' => 'Foto Buku Nikah', 'path' => $tenant->marriage_book_path];
                }
            @endphp

            <div class="space-y-2.5">
                @foreach ($docs as $doc)
                    @php
                        $ext = strtolower(pathinfo((string) ($doc['path'] ?? ''), PATHINFO_EXTENSION));
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="shrink-0 w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="font-bold text-base text-slate-900 truncate">{{ $doc['label'] }}</div>
                                <div class="text-xs text-emerald-700 font-semibold">
                                    Sudah tersimpan aman
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('tenants.document', ['tenant' => $tenant, 'type' => $doc['type']]) }}"
                           data-doc-lightbox
                           data-doc-title="{{ $doc['label'] }}"
                           data-doc-ext="{{ $ext }}"
                           target="_blank"
                           class="shrink-0 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
                            Lihat
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Riwayat Sewa Penghuni --}}
        @if ($tenant->rentals->isNotEmpty())
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
                <h2 class="text-lg font-extrabold text-slate-900 mb-3">Riwayat Sewa</h2>
                <div class="space-y-2.5">
                    @foreach ($tenant->rentals as $rental)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                @if ($rental->room->trashed())
                                    <span class="font-bold text-base text-slate-700">
                                        Kamar {{ $rental->room->room_number }} <span class="text-xs font-normal text-slate-500">(Sudah dihapus)</span>
                                    </span>
                                @else
                                    <a href="{{ route('rooms.show', $rental->room) }}" class="font-bold text-base text-slate-900 hover:underline">
                                        Kamar {{ $rental->room->room_number }}
                                    </a>
                                @endif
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
