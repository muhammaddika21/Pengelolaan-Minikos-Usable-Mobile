@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-950">
            &larr; Kembali ke Daftar Penghuni
        </a>

        <div class="sc-card p-5 sm:p-6">
            <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Tambah Penghuni Baru</h1>
            <p class="text-sm text-zinc-500 mt-0.5 mb-5">Isi nama, nomor HP, dan unggah foto dokumen identitas.</p>

            <form method="POST" action="{{ route('tenants.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('tenants._form', ['submitLabel' => 'Simpan Penghuni'])
            </form>
        </div>
    </div>
@endsection
