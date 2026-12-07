@extends('layouts.app')

@section('title', 'Ubah Data ' . $tenant->name)

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.show', $tenant) }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Detail {{ $tenant->name }}
        </a>

        <div class="mk-card p-5">
            <h1 class="text-xl font-extrabold tracking-tight text-slate-900 mb-1">Ubah Data Penghuni</h1>
            <p class="text-sm text-slate-500 mb-5">Perbarui data atau unggah foto dokumen terbaru.</p>

            <form method="POST" action="{{ route('tenants.update', $tenant) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('tenants._form', ['tenant' => $tenant, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
