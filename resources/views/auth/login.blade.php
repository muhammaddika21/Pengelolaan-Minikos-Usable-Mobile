<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#047857">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="MiniKos">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>Masuk - MiniKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="minikos-bg text-slate-900 antialiased min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        {{-- Logo & Judul --}}
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 text-white flex items-center justify-center text-3xl font-extrabold shadow-lg shadow-emerald-900/15">
                M
            </div>
            <h1 class="mt-3.5 text-2xl font-extrabold text-slate-900 tracking-tight">MiniKos</h1>
            <p class="mt-1 text-base text-slate-600">Catatan Kos Praktis untuk Pemilik</p>
        </div>

        {{-- Kartu Form Masuk --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md shadow-slate-900/5 p-6">
            @if (session('success'))
                <div role="alert" class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-base font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-base font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-base font-bold text-slate-800 mb-2">
                        Username
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocapitalize="none"
                        autocorrect="off"
                        autocomplete="username"
                        placeholder="contoh: ibu"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-base font-bold text-slate-800 mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 pl-4 pr-14 py-3.5 text-base text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Lihat kata sandi"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                            {{-- Ikon Mata Terbuka --}}
                            <i id="eye-open" class="ph-bold ph-eye text-xl leading-none" aria-hidden="true"></i>
                            {{-- Ikon Mata Dicoret --}}
                            <i id="eye-closed" class="ph-bold ph-eye-slash text-xl leading-none hidden" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <label for="remember" class="flex items-center gap-3 cursor-pointer select-none py-1">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        checked
                        class="w-5 h-5 rounded border-slate-400 text-emerald-700 focus:ring-emerald-600"
                    >
                    <span class="text-base text-slate-700">Ingat saya</span>
                </label>

                <button
                    type="submit"
                    class="w-full py-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-md shadow-emerald-900/15 transition">
                    Masuk
                </button>
            </form>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (toggleBtn && passwordInput && eyeOpen && eyeClosed) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
            });
        }
    </script>
</body>
</html>
