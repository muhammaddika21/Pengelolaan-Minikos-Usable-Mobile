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
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('title', 'MiniKos') - MiniKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50/70 text-zinc-950 antialiased min-h-screen">
    @php
        $isDashboard = request()->routeIs('dashboard');
        $isRooms = request()->routeIs('rooms.*') || request()->routeIs('rentals.*');
        $isTenants = request()->routeIs('tenants.*');
        $isPayments = request()->routeIs('payments.*');
    @endphp

    {{-- shadcn/ui Minimal Top Navbar --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 border-b border-zinc-200">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-md bg-zinc-900 text-zinc-50 flex items-center justify-center font-semibold text-xs">
                        M
                    </div>
                    <span class="font-semibold text-sm tracking-tight text-zinc-950">MiniKos</span>
                </a>

                {{-- Desktop Inline Nav (shadcn Dashboard Pattern) --}}
                <nav aria-label="Menu Desktop" class="hidden md:flex items-center gap-5 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="transition-colors {{ $isDashboard ? 'text-zinc-950 font-medium' : 'text-zinc-500 hover:text-zinc-950' }}">
                        Beranda
                    </a>
                    <a href="{{ route('rooms.index') }}"
                       class="transition-colors {{ $isRooms ? 'text-zinc-950 font-medium' : 'text-zinc-500 hover:text-zinc-950' }}">
                        Kamar
                    </a>
                    <a href="{{ route('tenants.index') }}"
                       class="transition-colors {{ $isTenants ? 'text-zinc-950 font-medium' : 'text-zinc-500 hover:text-zinc-950' }}">
                        Penghuni
                    </a>
                    <a href="{{ route('payments.index') }}"
                       class="transition-colors {{ $isPayments ? 'text-zinc-950 font-medium' : 'text-zinc-500 hover:text-zinc-950' }}">
                        Bayar
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs text-zinc-500">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin mau keluar dari aplikasi MiniKos?');">
                    @csrf
                    <button type="submit" class="sc-btn-outline h-8 px-3 text-xs">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="max-w-3xl mx-auto px-4 sm:px-6 pt-6 pb-24 md:pb-12">
        @if (session('success'))
            <div role="alert" class="mb-5 sc-card p-3.5 flex items-start gap-3 border-zinc-300">
                <span class="mt-0.5 w-4 h-4 rounded-full bg-zinc-900 text-zinc-50 text-[10px] flex items-center justify-center shrink-0">&#10003;</span>
                <div class="text-sm text-zinc-900 font-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mb-5 p-3.5 rounded-xl bg-red-50/70 border border-red-200 flex items-start gap-3">
                <span class="mt-0.5 w-4 h-4 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center shrink-0">!</span>
                <div class="text-sm text-red-900 font-medium">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Mobile Bottom Navigation (shadcn Monochrome Zinc) --}}
    <nav aria-label="Menu Utama" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-zinc-200">
        <div class="grid grid-cols-4 h-16 px-1">
            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs transition {{ $isDashboard ? 'text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-900' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isDashboard ? '2.2' : '1.75' }}" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ route('rooms.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs transition {{ $isRooms ? 'text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-900' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isRooms ? '2.2' : '1.75' }}" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                </svg>
                <span>Kamar</span>
            </a>

            <a href="{{ route('tenants.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs transition {{ $isTenants ? 'text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-900' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isTenants ? '2.2' : '1.75' }}" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                </svg>
                <span>Penghuni</span>
            </a>

            <a href="{{ route('payments.index') }}"
               class="flex flex-col items-center justify-center gap-1 text-xs transition {{ $isPayments ? 'text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-900' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $isPayments ? '2.2' : '1.75' }}" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                </svg>
                <span>Bayar</span>
            </a>
        </div>
    </nav>
</body>
</html>
