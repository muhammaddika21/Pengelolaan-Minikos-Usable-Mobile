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
<body class="minikos-bg text-slate-900 antialiased min-h-screen">
    {{-- Header Atas (Sapaan Bersih ala Aplikasi Mobile Modern) --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-lg mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-800 text-white flex items-center justify-center font-extrabold text-lg shadow-sm shadow-emerald-700/20">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-xs font-bold tracking-wide text-emerald-700 leading-tight">MiniKos</div>
                    <div class="text-base font-extrabold text-slate-900 leading-tight">Halo, {{ auth()->user()->name }}</div>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('logout') }}"
                  data-confirm-title="Keluar dari MiniKos?"
                  data-confirm-message="Anda perlu memasukkan username dan kata sandi lagi nanti."
                  data-confirm-label="Ya, Keluar">
                @csrf
                <button type="submit"
                        class="mk-tap inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-red-50 hover:text-red-700 active:bg-red-100 text-sm font-bold text-slate-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    {{-- Konten Utama (diberi jarak bawah agar tidak tertutup menu bawah) --}}
    <main class="max-w-lg mx-auto px-4 pt-5 pb-28">
        {{-- Pesan Sukses --}}
        @if (session('success'))
            <div role="alert" class="mk-alert-enter mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 shadow-xs flex items-start gap-3 text-emerald-950 text-base font-semibold">
                <span class="shrink-0 w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm font-bold" aria-hidden="true">&#10003;</span>
                <span class="pt-0.5">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if (session('error'))
            <div role="alert" class="mk-alert-enter mb-4 p-4 rounded-2xl bg-red-50 border border-red-200 shadow-xs flex items-start gap-3 text-red-950 text-base font-semibold">
                <span class="shrink-0 w-7 h-7 rounded-xl bg-red-600 text-white flex items-center justify-center text-sm font-bold" aria-hidden="true">!</span>
                <span class="pt-0.5">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mk-page-enter">
            @yield('content')
        </div>
    </main>

    {{-- Menu Navigasi Bawah (4 Tab Besar: Ikon + Label Tegas untuk Orang Tua) --}}
    <nav aria-label="Menu Utama" class="fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200/80 shadow-[0_-4px_20px_rgba(15,23,42,0.06)] pb-safe">
        <div class="max-w-lg mx-auto grid grid-cols-4 h-20">
            @php
                $isDashboard = request()->routeIs('dashboard');
                $isRooms = request()->routeIs('rooms.*', 'rentals.*');
                $isTenants = request()->routeIs('tenants.*');
                $isPayments = request()->routeIs('payments.*');
            @endphp

            <a href="{{ route('dashboard') }}"
               class="mk-tap flex flex-col items-center justify-center gap-1 text-xs font-bold {{ $isDashboard ? 'text-emerald-700' : 'text-slate-500 hover:text-emerald-700' }}">
                <span class="px-4 py-1 rounded-full transition {{ $isDashboard ? 'bg-emerald-100 text-emerald-700' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </span>
                <span>Beranda</span>
            </a>

            <a href="{{ Route::has('rooms.index') ? route('rooms.index') : '#' }}"
               class="mk-tap flex flex-col items-center justify-center gap-1 text-xs font-bold {{ $isRooms ? 'text-emerald-700' : (Route::has('rooms.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('rooms.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isRooms ? 'bg-emerald-100 text-emerald-700' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M9 7h2m4 0h2M9 11h2m4 0h2M9 15h6" />
                    </svg>
                </span>
                <span>Kamar</span>
            </a>

            <a href="{{ Route::has('tenants.index') ? route('tenants.index') : '#' }}"
               class="mk-tap flex flex-col items-center justify-center gap-1 text-xs font-bold {{ $isTenants ? 'text-emerald-700' : (Route::has('tenants.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('tenants.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isTenants ? 'bg-emerald-100 text-emerald-700' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 20a7 7 0 0116 0" />
                    </svg>
                </span>
                <span>Penghuni</span>
            </a>

            <a href="{{ Route::has('payments.index') ? route('payments.index') : '#' }}"
               class="mk-tap flex flex-col items-center justify-center gap-1 text-xs font-bold {{ $isPayments ? 'text-emerald-700' : (Route::has('payments.index') ? 'text-slate-500 hover:text-emerald-700' : 'text-slate-400 cursor-not-allowed') }}"
               @unless(Route::has('payments.index')) aria-disabled="true" onclick="return false;" @endunless>
                <span class="px-4 py-1 rounded-full transition {{ $isPayments ? 'bg-emerald-100 text-emerald-700' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M4.5 5.25h15A2.25 2.25 0 0121.75 7.5v9A2.25 2.25 0 0119.5 18.75h-15A2.25 2.25 0 012.25 16.5v-9A2.25 2.25 0 014.5 5.25zm2.25 9h4.5" />
                    </svg>
                </span>
                <span>Bayar</span>
            </a>
        </div>
    </nav>

    {{-- Toast Notifikasi Singkat --}}
    <div id="app-toast-container" class="fixed bottom-24 inset-x-4 z-40 max-w-lg mx-auto pointer-events-none flex justify-center">
        <div id="app-toast" role="status" aria-live="polite"
             class="hidden opacity-0 translate-y-2 transition-all duration-200 bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-lg text-sm font-semibold">
        </div>
    </div>

    {{-- Bottom Sheet Konfirmasi Ramah Jempol (Pengganti confirm() Bawaan Browser) --}}
    <div id="confirm-sheet"
         role="dialog"
         aria-modal="true"
         aria-labelledby="confirm-sheet-title"
         aria-describedby="confirm-sheet-message"
         class="hidden opacity-0 transition-opacity duration-200 fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div id="confirm-sheet-panel"
             class="w-full max-w-lg bg-white rounded-t-3xl sm:rounded-3xl p-6 pb-safe shadow-2xl space-y-5 translate-y-full sm:translate-y-4 sm:scale-95 opacity-0 transition-all duration-200 ease-out">
            <div class="w-12 h-1.5 rounded-full bg-slate-300 mx-auto sm:hidden" aria-hidden="true"></div>
            <div class="space-y-1.5">
                <h3 id="confirm-sheet-title" class="text-xl font-extrabold text-slate-900">Konfirmasi</h3>
                <p id="confirm-sheet-message" class="text-base text-slate-600 leading-relaxed"></p>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-1">
                <button type="button" id="confirm-sheet-cancel"
                        class="mk-tap py-3.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-base font-bold">
                    Batal
                </button>
                <button type="button" id="confirm-sheet-ok"
                        class="mk-tap py-3.5 px-4 rounded-2xl bg-red-600 hover:bg-red-700 active:bg-red-800 text-white text-base font-bold shadow-sm">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    {{-- Lightbox Pratinjau Dokumen & Bukti Transfer di Dalam Aplikasi --}}
    <div id="doc-lightbox"
         role="dialog"
         aria-modal="true"
         aria-labelledby="doc-lightbox-title"
         class="hidden opacity-0 transition-opacity duration-200 fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs flex flex-col">
        <div class="max-w-lg w-full mx-auto px-4 py-3.5 flex items-center justify-between gap-3">
            <h3 id="doc-lightbox-title" class="text-base font-extrabold text-white truncate">Dokumen</h3>
            <button type="button" id="doc-lightbox-close"
                    class="mk-tap shrink-0 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-bold">
                Tutup &times;
            </button>
        </div>

        <div id="doc-lightbox-stage" class="flex-1 flex items-center justify-center p-4 overflow-auto">
            <div id="doc-lightbox-loading" class="px-4 py-2.5 rounded-2xl bg-white/15 text-white text-sm font-semibold">
                Memuat dokumen...
            </div>
            <img id="doc-lightbox-img" alt="Pratinjau dokumen"
                 class="hidden scale-95 opacity-0 transition-all duration-200 ease-out max-w-full max-h-[72vh] rounded-2xl object-contain shadow-2xl bg-white">
            <div id="doc-lightbox-fallback"
                 class="hidden scale-95 opacity-0 transition-all duration-200 ease-out bg-white rounded-3xl p-6 max-w-sm w-full text-center space-y-4 shadow-2xl">
                <div class="text-base font-bold text-slate-900">Dokumen PDF / Non-Gambar</div>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Dokumen PDF atau pratinjau tidak dapat ditampilkan langsung di sini. Ketuk tombol di bawah untuk membukanya.
                </p>
                <a id="doc-lightbox-fallback-link" href="#" target="_blank" rel="noopener noreferrer"
                   class="mk-tap block w-full py-3.5 px-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white text-base font-bold">
                    Buka Dokumen
                </a>
            </div>
        </div>

        <div class="px-4 py-4 pb-safe bg-slate-950/60 flex items-center justify-center gap-3">
            <a id="doc-lightbox-external" href="#" target="_blank" rel="noopener noreferrer"
               class="mk-tap px-4 py-3 rounded-2xl bg-white/15 hover:bg-white/25 text-white text-sm font-bold">
                Buka di Tab Baru
            </a>
            <button type="button" id="doc-lightbox-close-bottom"
                    class="mk-tap px-6 py-3 rounded-2xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-extrabold">
                Tutup
            </button>
        </div>
    </div>
</body>
</html>
