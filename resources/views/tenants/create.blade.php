@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('tenants.index') }}"
           class="inline-flex items-center gap-1.5 text-base font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Penghuni
        </a>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Tambah Penghuni Baru</h1>
            <p class="text-base text-slate-600 mb-5">Isi nama, nomor HP, dan unggah foto dokumen identitas.</p>

            <form method="POST" action="{{ route('tenants.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('tenants._form', ['submitLabel' => 'Simpan Penghuni'])
            </form>
        </div>
    </div>
@endsection
