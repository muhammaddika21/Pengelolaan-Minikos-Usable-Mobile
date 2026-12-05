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
<body class="bg-slate-100 text-slate-900 antialiased min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        {{-- Logo & Judul --}}
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-700 text-white flex items-center justify-center text-3xl font-bold shadow-md">
                M
            </div>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">MiniKos</h1>
            <p class="mt-1 text-base text-slate-600">Catatan Kos Praktis untuk Pemilik</p>
        </div>

        {{-- Kartu Form Masuk --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            @if (session('success'))
                <div role="alert" class="mb-4 p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-base font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-4 p-4 rounded-2xl bg-red-50 border-2 border-red-300 text-red-900 text-base font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-base font-semibold text-slate-800 mb-2">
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
                        class="w-full rounded-2xl border-2 border-slate-300 px-4 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-base font-semibold text-slate-800 mb-2">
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
                            class="w-full rounded-2xl border-2 border-slate-300 pl-4 pr-20 py-3.5 text-base text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:outline-none"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-sm font-semibold text-slate-700">
                            Lihat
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
                    <span class="text-base text-slate-700">Tetap masuk di HP ini</span>
                </label>

                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-lg font-bold shadow-sm transition">
                    Masuk
                </button>
            </form>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleBtn.textContent = isHidden ? 'Tutup' : 'Lihat';
            });
        }
    </script>
</body>
</html>
