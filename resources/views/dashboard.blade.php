@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="space-y-5">
        {{-- Tanggal Hari Ini --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Ringkasan Kos</h1>
            <p class="text-base text-slate-600 mt-0.5">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- 3 Kartu Ringkasan Kamar --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white rounded-2xl border-2 border-slate-200 p-4 text-center shadow-xs">
                <div class="text-3xl font-extrabold text-slate-900">{{ $totalRooms }}</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">Total Kamar</div>
            </div>

            <div class="bg-emerald-50 rounded-2xl border-2 border-emerald-200 p-4 text-center shadow-xs">
                <div class="text-3xl font-extrabold text-emerald-800">{{ $occupiedRooms }}</div>
                <div class="text-sm font-semibold text-emerald-800 mt-1">Terisi</div>
            </div>

            <div class="bg-amber-50 rounded-2xl border-2 border-amber-200 p-4 text-center shadow-xs">
                <div class="text-3xl font-extrabold text-amber-800">{{ $availableRooms }}</div>
                <div class="text-sm font-semibold text-amber-800 mt-1">Kosong</div>
            </div>
        </div>

        {{-- Pengingat (akan diisi otomatis di Tahap 5.5 setelah modul Penyewaan & Pembayaran selesai) --}}
        <section class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-lg font-bold text-slate-900">Perlu Perhatian Hari Ini</h2>
            <p class="text-base text-slate-600 mt-2 leading-relaxed">
                Daftar penghuni yang mendekati jatuh tempo, telat bayar, atau belum mengembalikan kunci akan tampil otomatis di sini.
            </p>
        </section>
    </div>
@endsection
