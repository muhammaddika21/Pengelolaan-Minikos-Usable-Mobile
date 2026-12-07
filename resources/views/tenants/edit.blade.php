@extends('layouts.app')

@section('title', 'Ubah Data ' . $tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.show', $tenant) }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Detail {{ $tenant->name }}
        </a>

        <div class="sc-card p-5 sm:p-6">
            <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Ubah Data Penghuni</h1>
            <p class="text-sm text-zinc-500 mt-0.5 mb-5">Perbarui data atau unggah foto dokumen terbaru.</p>

            <form method="POST" action="{{ route('tenants.update', $tenant) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('tenants._form', ['tenant' => $tenant, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
