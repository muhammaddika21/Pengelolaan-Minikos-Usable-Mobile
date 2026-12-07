@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Daftar Penghuni
        </a>

        <div class="ta-card p-5 sm:p-6">
            <h1 class="text-xl font-bold text-gray-900">Tambah Penghuni Baru</h1>
            <p class="text-sm text-gray-500 mt-0.5 mb-5">Isi nama, nomor HP, dan unggah foto dokumen identitas.</p>

            <form method="POST" action="{{ route('tenants.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('tenants._form', ['submitLabel' => 'Simpan Penghuni'])
            </form>
        </div>
    </div>
@endsection
