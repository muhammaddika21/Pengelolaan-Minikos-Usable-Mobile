@extends('layouts.app')

@section('title', 'Daftar Penghuni')

@section('content')
    <div class="space-y-4">
        {{-- Header & Tombol Tambah --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Penghuni</h1>
                <p class="text-sm text-slate-600">Data identitas, WA, dan dokumen penghuni</p>
            </div>
            <a href="{{ route('tenants.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold shadow-xs transition">
                <span>+ Tambah</span>
            </a>
        </div>

        {{-- Kotak Pencarian Besar --}}
        <form method="GET" action="{{ route('tenants.index') }}" class="flex gap-2">
            <input
                type="search"
                name="cari"
                value="{{ $search }}"
                placeholder="Cari nama atau nomor HP..."
                class="flex-1 rounded-2xl border-2 border-slate-300 bg-white px-4 py-3 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
            >
            <button type="submit"
                    class="px-5 py-3 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white text-base font-bold">
                Cari
            </button>
        </form>

        @if ($search !== '')
            <div class="flex items-center justify-between text-sm text-slate-600">
                <span>Hasil pencarian untuk: <strong>"{{ $search }}"</strong></span>
                <a href="{{ route('tenants.index') }}" class="font-bold text-emerald-700">Tampilkan Semua</a>
            </div>
        @endif

        {{-- Daftar Kartu Penghuni --}}
        @if ($tenants->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center">
                <p class="text-base text-slate-600">
                    {{ $search !== '' ? 'Penghuni tidak ditemukan.' : 'Belum ada data penghuni.' }}
                </p>
                @if ($search === '')
                    <a href="{{ route('tenants.create') }}"
                       class="mt-4 inline-block px-5 py-3 rounded-2xl bg-emerald-700 text-white text-base font-bold">
                        + Tambah Penghuni Baru
                    </a>
                @endif
            </div>
        @else
            <div class="space-y-3">
                @foreach ($tenants as $tenant)
                    <a href="{{ route('tenants.show', $tenant) }}"
                       class="block bg-white rounded-2xl border-2 border-slate-200 hover:border-emerald-500 active:bg-slate-50 p-4 shadow-xs transition">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xl font-bold text-slate-900">{{ $tenant->name }}</div>
                                @if ($tenant->isMarried() && $tenant->spouse_name)
                                    <div class="text-sm text-slate-600">Pasangan: {{ $tenant->spouse_name }}</div>
                                @endif
                                <div class="text-base text-slate-600 mt-1">
                                    {{ $tenant->phone ?: 'Nomor HP belum diisi' }}
                                    &bull; {{ $tenant->maritalStatusLabel() }}
                                </div>
                            </div>

                            @if ($tenant->activeRental)
                                <span class="shrink-0 px-3 py-1.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-sm font-bold">
                                    Kamar {{ $tenant->activeRental->room->room_number }}
                                </span>
                            @else
                                <span class="shrink-0 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-sm font-semibold">
                                    Belum di kamar
                                </span>
                            @endif
                        </div>

                        {{-- Ringkasan Kelengkapan Dokumen --}}
                        <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap gap-1.5 text-xs font-bold">
                                <span class="px-2.5 py-1 rounded-lg {{ $tenant->ktp_path ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                    KTP {{ $tenant->ktp_path ? '✓' : 'Belum' }}
                                </span>
                                @if ($tenant->isMarried())
                                    <span class="px-2.5 py-1 rounded-lg {{ $tenant->kk_path ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                        KK {{ $tenant->kk_path ? '✓' : 'Belum' }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-lg {{ $tenant->marriage_book_path ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                        Buku Nikah {{ $tenant->marriage_book_path ? '✓' : 'Belum' }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-sm font-bold text-emerald-700">Detail &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
