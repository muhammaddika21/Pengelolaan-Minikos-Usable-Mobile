<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#047857">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="MiniKos">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('title', 'MiniKos') - MiniKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased min-h-screen">
    {{-- Header Atas --}}
    <header class="sticky top-0 z-30 bg-emerald-700 text-white shadow-sm">
        <div class="max-w-lg mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">
                    M
                </div>
                <div>
                    <div class="font-bold text-lg leading-tight">MiniKos</div>
                    <div class="text-xs text-emerald-100 leading-tight">Halo, {{ auth()->user()->name }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin mau keluar dari aplikasi MiniKos?');">
                @csrf
                <button type="submit"
                    class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 active:bg-emerald-950 text-sm font-semibold text-white transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    {{-- Konten Utama (diberi jarak bawah agar tidak tertutup menu bawah) --}}
    <main class="max-w-lg mx-auto px-4 pt-4 pb-28">
        {{-- Pesan Sukses --}}
        @if (session('success'))
            <div role="alert" class="mb-4 p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-base font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan Error --}}
        @if (session('error'))
            <div role="alert" class="mb-4 p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-base font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Menu Navigasi Bawah (4 Tab Besar: Ikon + Label Tegas) --}}
    <nav aria-label="Menu Utama" class="fixed bottom-0 inset-x-0 z-30 bg-white border-t-2 border-slate-200 shadow-lg">
        <div class="max-w-lg mx-auto grid grid-cols-4 h-20">
            @php
                $isDashboard = request()->routeIs('dashboard');
                $isRooms = request()->routeIs('rooms.*');
                $isTenants = request()->routeIs('tenants.*');
                $isPayments = request()->routeIs('payments.*');
            @endphp

            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center gap-1 text-sm font-semibold transition {{ $isDashboard ? 'text-emerald-700 bg-emerald-50/70' : 'text-slate-600 hover:text-emerald-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ Route::has('rooms.index') ? route('rooms.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 text-sm font-semibold transition {{ $isRooms ? 'text-emerald-700 bg-emerald-50/70' : (Route::has('rooms.index') ? 'text-slate-600 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('rooms.index')) aria-disabled="true" onclick="return false;" @endunless>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                </svg>
                <span>Kamar</span>
            </a>

            <a href="{{ Route::has('tenants.index') ? route('tenants.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 text-sm font-semibold transition {{ $isTenants ? 'text-emerald-700 bg-emerald-50/70' : (Route::has('tenants.index') ? 'text-slate-600 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('tenants.index')) aria-disabled="true" onclick="return false;" @endunless>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                </svg>
                <span>Penghuni</span>
            </a>

            <a href="{{ Route::has('payments.index') ? route('payments.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 text-sm font-semibold transition {{ $isPayments ? 'text-emerald-700 bg-emerald-50/70' : (Route::has('payments.index') ? 'text-slate-600 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('payments.index')) aria-disabled="true" onclick="return false;" @endunless>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                </svg>
                <span>Bayar</span>
            </a>
        </div>
    </nav>
</body>
</html>
