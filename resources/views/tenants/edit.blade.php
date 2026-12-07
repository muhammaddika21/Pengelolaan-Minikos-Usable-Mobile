@extends('layouts.app')

@section('title', 'Ubah Data ' . $tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.show', $tenant) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-500">
            &larr; Kembali ke Detail {{ $tenant->name }}
        </a>

        <div class="ta-card p-5 sm:p-6">
            <h1 class="text-xl font-bold text-gray-900">Ubah Data Penghuni</h1>
            <p class="text-sm text-gray-500 mt-0.5 mb-5">Perbarui data atau unggah foto dokumen terbaru.</p>

            <form method="POST" action="{{ route('tenants.update', $tenant) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('tenants._form', ['tenant' => $tenant, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
