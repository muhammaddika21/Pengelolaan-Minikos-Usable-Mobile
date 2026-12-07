@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Daftar Kamar
        </a>

        <div class="sc-card p-5 sm:p-6">
            <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Tambah Kamar Baru</h1>
            <p class="text-sm text-zinc-500 mt-0.5 mb-5">Masukkan nomor kamar dan harga sewanya.</p>

            <form method="POST" action="{{ route('rooms.store') }}" novalidate>
                @csrf
                @include('rooms._form', ['submitLabel' => 'Simpan Kamar'])
            </form>
        </div>
    </div>
@endsection
