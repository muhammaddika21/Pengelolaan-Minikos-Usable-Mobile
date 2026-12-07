<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="MiniKos">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('title', 'MiniKos') - MiniKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen">
    @php
        $isDashboard = request()->routeIs('dashboard');
        $isRooms = request()->routeIs('rooms.*') || request()->routeIs('rentals.*');
        $isTenants = request()->routeIs('tenants.*');
        $isPayments = request()->routeIs('payments.*');
    @endphp

    <div class="flex min-h-screen">
        {{-- TailAdmin Sidebar (Tampil di Desktop/Tablet Lebar) --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-gray-200 z-40">
            <div class="h-16 px-6 flex items-center gap-3 border-b border-gray-100">
                <div class="w-9 h-9 rounded-lg bg-brand-500 text-white flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">MiniKos</span>
            </div>

            <div class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">
                <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Menu Utama
                </div>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $isDashboard ? 'bg-brand-50 text-brand-500' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('rooms.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $isRooms ? 'bg-brand-50 text-brand-500' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                    </svg>
                    <span>Kamar</span>
                </a>

                <a href="{{ route('tenants.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $isTenants ? 'bg-brand-50 text-brand-500' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                    </svg>
                    <span>Penghuni</span>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $isPayments ? 'bg-brand-50 text-brand-500' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                    </svg>
                    <span>Pembayaran</span>
                </a>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col lg:pl-64 min-w-0">
            {{-- TailAdmin Topbar --}}
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 lg:hidden">
                        <div class="w-9 h-9 rounded-lg bg-brand-500 text-white flex items-center justify-center shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-bold text-base text-gray-900 leading-tight">MiniKos</div>
                            <div class="text-xs text-gray-500 leading-tight">Halo, {{ auth()->user()->name }}</div>
                        </div>
                    </a>

                    <div class="hidden lg:flex items-center gap-2 text-sm text-gray-600">
                        <span class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 font-semibold flex items-center justify-center text-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="font-medium text-gray-800">Halo, {{ auth()->user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin mau keluar dari aplikasi MiniKos?');">
                        @csrf
                        <button type="submit"
                            class="ta-btn-secondary px-3.5 py-2 text-xs sm:text-sm">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Isi Halaman --}}
            <main class="flex-1 w-full max-w-3xl mx-auto px-4 sm:px-6 pt-5 pb-28 lg:pb-10">
                @if (session('success'))
                    <div role="alert" class="mb-5 p-4 rounded-xl bg-success-50 border border-success-100 flex items-start gap-3">
                        <span class="mt-0.5 w-5 h-5 rounded-full bg-success-600 text-white text-xs font-bold flex items-center justify-center shrink-0">&#10003;</span>
                        <div class="text-sm font-medium text-success-700">{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 p-4 rounded-xl bg-error-50 border border-error-100 flex items-start gap-3">
                        <span class="mt-0.5 w-5 h-5 rounded-full bg-error-600 text-white text-xs font-bold flex items-center justify-center shrink-0">!</span>
                        <div class="text-sm font-medium text-error-700">{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Navigasi Bawah Khusus Mobile (Tetap Nyaman 1-Jempol untuk Ibu di HP) --}}
    <nav aria-label="Menu Utama Mobile" class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-gray-200">
        <div class="grid grid-cols-4 h-[72px] px-1">
            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $isDashboard ? 'text-brand-500' : 'text-gray-500 hover:text-gray-800' }}">
                <span class="px-3.5 py-1 rounded-lg {{ $isDashboard ? 'bg-brand-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </span>
                <span class="{{ $isDashboard ? 'font-semibold' : '' }}">Beranda</span>
            </a>

            <a href="{{ route('rooms.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $isRooms ? 'text-brand-500' : 'text-gray-500 hover:text-gray-800' }}">
                <span class="px-3.5 py-1 rounded-lg {{ $isRooms ? 'bg-brand-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                    </svg>
                </span>
                <span class="{{ $isRooms ? 'font-semibold' : '' }}">Kamar</span>
            </a>

            <a href="{{ route('tenants.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $isTenants ? 'text-brand-500' : 'text-gray-500 hover:text-gray-800' }}">
                <span class="px-3.5 py-1 rounded-lg {{ $isTenants ? 'bg-brand-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                    </svg>
                </span>
                <span class="{{ $isTenants ? 'font-semibold' : '' }}">Penghuni</span>
            </a>

            <a href="{{ route('payments.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $isPayments ? 'text-brand-500' : 'text-gray-500 hover:text-gray-800' }}">
                <span class="px-3.5 py-1 rounded-lg {{ $isPayments ? 'bg-brand-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                    </svg>
                </span>
                <span class="{{ $isPayments ? 'font-semibold' : '' }}">Bayar</span>
            </a>
        </div>
    </nav>
</body>
</html>
