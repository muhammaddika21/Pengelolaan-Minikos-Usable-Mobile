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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>@yield('title', 'MiniKos') - MiniKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen selection:bg-emerald-100 selection:text-emerald-900">
    {{-- Header Hijau Bersih (Identitas Kuat & Ramah Ibu) --}}
    <header class="sticky top-0 z-30 bg-emerald-700 text-white shadow-xs">
        <div class="max-w-lg mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-base">
                    M
                </div>
                <div>
                    <div class="font-bold text-base leading-tight tracking-tight">MiniKos</div>
                    <div class="text-xs text-emerald-100/90 leading-tight">Halo, {{ auth()->user()->name }}</div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin mau keluar dari aplikasi MiniKos?');">
                @csrf
                <button type="submit"
                    class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-sm font-semibold text-white transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="max-w-lg mx-auto px-4 pt-5 pb-28">
        @if (session('success'))
            <div role="alert" class="mb-4 px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm font-semibold flex items-start gap-2.5">
                <span class="mt-0.5 w-5 h-5 shrink-0 rounded-full bg-emerald-700 text-white text-xs flex items-center justify-center">&#10003;</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mb-4 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-950 text-sm font-semibold flex items-start gap-2.5">
                <span class="mt-0.5 w-5 h-5 shrink-0 rounded-full bg-rose-600 text-white text-xs flex items-center justify-center">!</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Navigasi Bawah dengan Pill Aktif Lembut --}}
    <nav aria-label="Menu Utama" class="fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-slate-200 shadow-[0_-4px_16px_rgba(15,23,42,0.05)]">
        <div class="max-w-lg mx-auto grid grid-cols-4 h-[72px] px-1">
            @php
                $isDashboard = request()->routeIs('dashboard');
                $isRooms = request()->routeIs('rooms.*') || request()->routeIs('rentals.*');
                $isTenants = request()->routeIs('tenants.*');
                $isPayments = request()->routeIs('payments.*');
            @endphp

            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center gap-1 transition {{ $isDashboard ? 'text-emerald-800' : 'text-slate-500 hover:text-emerald-700' }}">
                <span class="px-4 py-1 rounded-full transition {{ $isDashboard ? 'bg-emerald-100/90 text-emerald-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isDashboard ? '2.4' : '2' }}" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </span>
                <span class="text-xs {{ $isDashboard ? 'font-bold' : 'font-medium' }}">Beranda</span>
            </a>

            <a href="{{ Route::has('rooms.index') ? route('rooms.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 transition {{ $isRooms ? 'text-emerald-800' : (Route::has('rooms.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('rooms.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isRooms ? 'bg-emerald-100/90 text-emerald-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isRooms ? '2.4' : '2' }}" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                    </svg>
                </span>
                <span class="text-xs {{ $isRooms ? 'font-bold' : 'font-medium' }}">Kamar</span>
            </a>

            <a href="{{ Route::has('tenants.index') ? route('tenants.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 transition {{ $isTenants ? 'text-emerald-800' : (Route::has('tenants.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('tenants.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isTenants ? 'bg-emerald-100/90 text-emerald-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isTenants ? '2.4' : '2' }}" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                    </svg>
                </span>
                <span class="text-xs {{ $isTenants ? 'font-bold' : 'font-medium' }}">Penghuni</span>
            </a>

            <a href="{{ Route::has('payments.index') ? route('payments.index') : '#' }}"
               class="flex flex-col items-center justify-center gap-1 transition {{ $isPayments ? 'text-emerald-800' : (Route::has('payments.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('payments.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isPayments ? 'bg-emerald-100/90 text-emerald-800' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isPayments ? '2.4' : '2' }}" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                    </svg>
                </span>
                <span class="text-xs {{ $isPayments ? 'font-bold' : 'font-medium' }}">Bayar</span>
            </a>
        </div>
    </nav>
</body>
</html>
