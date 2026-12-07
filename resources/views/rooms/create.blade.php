@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Daftar Kamar
        </a>

        <div class="ta-card p-5 sm:p-6">
            <h1 class="text-xl font-bold text-gray-900">Tambah Kamar Baru</h1>
            <p class="text-sm text-gray-500 mt-0.5 mb-5">Masukkan nomor kamar dan harga sewanya.</p>

            <form method="POST" action="{{ route('rooms.store') }}" novalidate>
                @csrf
                @include('rooms._form', ['submitLabel' => 'Simpan Kamar'])
            </form>
        </div>
    </div>
@endsection
