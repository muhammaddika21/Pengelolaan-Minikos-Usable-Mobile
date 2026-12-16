@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Kamar
        </a>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-1">Tambah Kamar Baru</h1>
            <p class="text-sm text-slate-500 mb-5">Masukkan nomor kamar dan harga sewanya.</p>

            <form method="POST" action="{{ route('rooms.store') }}" novalidate>
                @csrf
                @include('rooms._form', ['submitLabel' => 'Simpan Kamar'])
            </form>
        </div>
    </div>
@endsection
