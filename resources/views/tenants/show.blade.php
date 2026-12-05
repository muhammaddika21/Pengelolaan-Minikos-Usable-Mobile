@extends('layouts.app')

@section('title', $tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-base font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Penghuni
        </a>

        {{-- Kartu Identitas & Tombol Hubungi (WA & Telepon) --}}
        <div class="bg-white rounded-3xl border-2 border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $tenant->name }}</h1>
                    @if ($tenant->isMarried() && $tenant->spouse_name)
                        <div class="text-base text-slate-700 mt-0.5">Pasangan: <strong>{{ $tenant->spouse_name }}</strong></div>
                    @endif
                    <div class="text-base text-slate-600 mt-1">
                        {{ $tenant->maritalStatusLabel() }}
                        @if ($tenant->phone)
                            &bull; {{ $tenant->phone }}
                        @endif
                    </div>
                </div>

                @if ($tenant->activeRental)
                    <a href="{{ route('rooms.show', $tenant->activeRental->room) }}"
                       class="shrink-0 px-3.5 py-1.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-sm font-bold">
                        Kamar {{ $tenant->activeRental->room->room_number }}
                    </a>
                @endif
            </div>

            {{-- Tombol Cepat WhatsApp & Telepon --}}
            @if ($tenant->phone)
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ $tenant->whatsappUrl() }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="py-3.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-center text-base font-bold transition">
                        Chat WhatsApp
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $tenant->phone) }}"
                       class="py-3.5 px-4 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white text-center text-base font-bold transition">
                        Telepon
                    </a>
                </div>
            @endif

            @if ($tenant->notes)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-base text-slate-700">
                    <span class="font-bold text-slate-900">Catatan:</span> {{ $tenant->notes }}
                </div>
            @endif

            <div class="pt-1 flex flex-col gap-3">
                @if ($tenant->activeRental)
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('rentals.move.form', $tenant->activeRental) }}"
                           class="py-3 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-900 text-center text-sm font-bold transition">
                            Pindah Kamar
                        </a>
                        <a href="{{ route('rentals.checkout.form', $tenant->activeRental) }}"
                           class="py-3 px-3 rounded-2xl bg-red-50 hover:bg-red-100 border-2 border-red-300 text-red-800 text-center text-sm font-bold transition">
                            Keluar Kos
                        </a>
                    </div>
                @else
                    <a href="{{ route('rentals.create', ['tenant_id' => $tenant->id]) }}"
                       class="w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-center text-base font-bold transition">
                        + Masukkan ke Kamar Kosong
                    </a>
                @endif

                <a href="{{ route('tenants.edit', $tenant) }}"
                   class="w-full py-3.5 rounded-2xl bg-white hover:bg-emerald-50 border-2 border-emerald-700 text-emerald-800 text-center text-base font-bold transition">
                    Ubah Data / Unggah Dokumen
                </a>

                @if ($tenant->rentals->isEmpty())
                    <form method="POST" action="{{ route('tenants.destroy', $tenant) }}"
                          onsubmit="return confirm('Yakin mau menghapus data {{ $tenant->name }}? Semua foto dokumennya juga akan dihapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-3.5 rounded-2xl bg-white hover:bg-red-50 border-2 border-red-300 text-red-700 text-base font-bold transition">
                            Hapus Penghuni
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Kartu Dokumen Identitas Privat --}}
        <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Dokumen Identitas</h2>
                @if ($tenant->hasRequiredDocuments())
                    <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold">Lengkap ✓</span>
                @else
                    <span class="px-3 py-1 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold">Belum Lengkap</span>
                @endif
            </div>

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
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-base text-slate-900">{{ $doc['label'] }}</div>
                            <div class="text-sm {{ $doc['path'] ? 'text-emerald-700 font-semibold' : 'text-amber-700' }}">
                                {{ $doc['path'] ? 'Sudah tersimpan aman' : 'Belum diunggah' }}
                            </div>
                        </div>

                        @if ($doc['path'])
                            <a href="{{ route('tenants.document', ['tenant' => $tenant, 'type' => $doc['type']]) }}"
                               target="_blank"
                               class="shrink-0 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold">
                                Lihat
                            </a>
                        @else
                            <a href="{{ route('tenants.edit', $tenant) }}"
                               class="shrink-0 px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 text-slate-700 text-sm font-bold">
                                Unggah
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Riwayat Sewa Penghuni --}}
        @if ($tenant->rentals->isNotEmpty())
            <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-lg font-bold text-slate-900 mb-3">Riwayat Sewa</h2>
                <div class="space-y-2.5">
                    @foreach ($tenant->rentals as $rental)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="flex items-center justify-between">
                                <a href="{{ route('rooms.show', $rental->room) }}" class="font-bold text-base text-slate-900 hover:underline">
                                    Kamar {{ $rental->room->room_number }}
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
                                    <div class="pt-1 flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-red-100 text-red-800">
                                            Kunci belum kembali
                                        </span>
                                        <form method="POST" action="{{ route('rentals.key-returned', $rental) }}">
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
