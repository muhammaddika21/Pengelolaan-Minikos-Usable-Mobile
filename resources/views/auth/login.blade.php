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
<body class="minikos-login-bg text-slate-900 antialiased min-h-screen flex flex-col justify-start sm:justify-center px-6 pt-12 pb-10">
    <div class="w-full max-w-[390px] mx-auto space-y-6">
        {{-- Logo Aplikasi (Phosphor Fill door-open) --}}
        <div class="flex justify-center pt-1 pb-1.5">
            <div class="w-[68px] h-[68px] rounded-[18px] bg-gradient-to-br from-[#059669] to-[#047857] text-white flex items-center justify-center shadow-[0_6px_14px_rgba(4,120,87,0.24)]">
                <i class="ph-fill ph-door-open text-[34px] leading-none" aria-hidden="true"></i>
            </div>
        </div>

        {{-- Judul & Subjudul --}}
        <div class="space-y-2">
            <h1 class="text-[28px] font-extrabold leading-[1.22] tracking-[-0.5px] text-slate-900">
                Masuk akun Anda
            </h1>
            <p class="text-sm leading-relaxed text-slate-500">
                Masukkan nama pengguna dan kata sandi untuk masuk
            </p>
        </div>

        {{-- Alert Sukses / Validasi Error --}}
        @if (session('success'))
            <div role="alert" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-[15px] font-bold text-slate-800 mb-1.5">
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
                    placeholder="Contoh: ibu"
                    class="w-full h-[52px] rounded-xl border border-slate-200 bg-white px-4 text-[15px] font-medium text-slate-900 placeholder:text-slate-400 placeholder:font-normal shadow-[0_1px_3px_rgba(15,23,42,0.04)] focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                >
            </div>

            <div>
                <label for="password" class="block text-[15px] font-bold text-slate-800 mb-1.5">
                    Password
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full h-[52px] rounded-xl border border-slate-200 bg-white pl-4 pr-12 text-[15px] font-medium text-slate-900 placeholder:text-slate-400 placeholder:font-normal shadow-[0_1px_3px_rgba(15,23,42,0.04)] focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                    >
                    <button
                        type="button"
                        id="toggle-password"
                        aria-label="Lihat password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                        <i id="eye-closed" class="ph-bold ph-eye-slash text-xl leading-none" aria-hidden="true"></i>
                        <i id="eye-open" class="ph-bold ph-eye text-xl leading-none hidden" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        checked
                        class="w-[18px] h-[18px] rounded-[5px] border-slate-300 accent-emerald-700 text-emerald-700 focus:ring-emerald-600"
                    >
                    <span class="text-[13px] font-medium text-slate-600">Ingat saya</span>
                </label>

                <button
                    type="button"
                    id="toggle-login-help"
                    aria-expanded="false"
                    aria-controls="login-help-box"
                    class="text-[13px] font-semibold text-emerald-700 hover:text-emerald-800 active:opacity-80 transition">
                    Butuh bantuan?
                </button>
            </div>

            <div id="login-help-box" class="hidden p-3.5 rounded-xl bg-white border border-slate-200 text-[13px] leading-relaxed text-slate-600 shadow-[0_1px_3px_rgba(15,23,42,0.04)]">
                Lupa username atau password? Silakan hubungi pengelola utama MiniKos untuk mengatur ulang akses akun Anda.
            </div>

            <button
                type="submit"
                class="mk-tap mt-2 w-full h-[52px] rounded-xl bg-gradient-to-r from-[#059669] to-[#047857] hover:from-[#047857] hover:to-[#065f46] text-white text-base font-bold shadow-[0_6px_14px_rgba(4,120,87,0.25)] transition">
                Masuk
            </button>
        </form>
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
                eyeClosed.classList.toggle('hidden', isHidden);
                eyeOpen.classList.toggle('hidden', !isHidden);
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
            });
        }

        const helpBtn = document.getElementById('toggle-login-help');
        const helpBox = document.getElementById('login-help-box');

        if (helpBtn && helpBox) {
            helpBtn.addEventListener('click', function () {
                const isExpanded = !helpBox.classList.contains('hidden');
                helpBox.classList.toggle('hidden', isExpanded);
                helpBtn.setAttribute('aria-expanded', String(!isExpanded));
            });
        }
    </script>
</body>
</html>
