@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div id="payments-content-container" data-ajax-region class="space-y-4 transition-opacity duration-150">
        @include('payments._content')
    </div>
@endsection
