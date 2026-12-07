@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Penghuni
        </a>

        <div class="mk-card p-5">
            <h1 class="text-xl font-extrabold tracking-tight text-slate-900 mb-1">Tambah Penghuni Baru</h1>
            <p class="text-sm text-slate-500 mb-5">Isi nama, nomor HP, dan unggah foto dokumen identitas.</p>

            <form method="POST" action="{{ route('tenants.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('tenants._form', ['submitLabel' => 'Simpan Penghuni'])
            </form>
        </div>
    </div>
@endsection
