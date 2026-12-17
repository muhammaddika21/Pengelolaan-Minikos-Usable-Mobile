@extends('layouts.app')

@section('title', 'Pengingat WhatsApp Otomatis')

@section('content')
    <div class="space-y-4">
        <a href="{{ route('payments.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            &larr; Kembali ke Pembayaran
        </a>

        {{-- Header & Status Ringkas --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="shrink-0 w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center" aria-hidden="true">
                        <i class="ph-bold ph-whatsapp-logo text-2xl leading-none"></i>
                    </span>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Pengingat WA Otomatis</h1>
                        <p class="text-xs font-medium text-slate-500 mt-0.5">Via Fonnte + Cronjob (pengaman anti-spam)</p>
                    </div>
                </div>
                <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-extrabold {{ $setting->is_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $setting->is_enabled ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-slate-500 font-semibold">Mode Pengiriman</div>
                    <div class="text-sm font-extrabold text-slate-900 mt-0.5">
                        {{ $setting->usesFonnte() ? 'Fonnte (Asli)' : 'Simulasi (Log)' }}
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-slate-500 font-semibold">Token Fonnte (.env)</div>
                    <div class="text-sm font-extrabold mt-0.5 {{ $hasToken ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $hasToken ? 'Terpasang ✓' : 'Belum diisi' }}
                    </div>
                </div>
            </div>

            @if ($setting->usesFonnte() && ! $hasToken)
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed">
                    <strong>Perhatian:</strong> Mode Fonnte aktif tetapi <code class="font-bold">FONNTE_TOKEN</code> belum diisi di file <code class="font-bold">.env</code>. Isi token dari dashboard Fonnte terlebih dahulu agar pesan bisa terkirim.
                </div>
            @endif
        </div>

        {{-- Form Pengaturan Jadwal & Pengaman --}}
        <form method="POST" action="{{ route('reminders.update') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-5">
            @csrf
            @method('PUT')

            <h2 class="text-base font-extrabold text-slate-900">Pengaturan Jadwal &amp; Keamanan</h2>

            @if ($errors->any())
                <div role="alert" class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Toggle Aktif --}}
            <label for="is_enabled" class="flex items-start gap-3 p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 cursor-pointer select-none">
                <input
                    id="is_enabled"
                    name="is_enabled"
                    type="checkbox"
                    value="1"
                    @checked(old('is_enabled', $setting->is_enabled))
                    class="mt-0.5 w-5 h-5 rounded border-emerald-500 text-emerald-700 focus:ring-emerald-600"
                >
                <div>
                    <div class="text-sm font-extrabold text-emerald-950">Aktifkan Pengingat Otomatis</div>
                    <div class="text-xs text-emerald-900/80 mt-0.5">
                        Saat aktif, cronjob akan mengecek tagihan tiap hari sesuai jam kirim di bawah.
                    </div>
                </div>
            </label>

            {{-- Mode Pengiriman --}}
            <div>
                <label for="driver" class="block text-sm font-bold text-slate-800 mb-1.5">
                    Mode Pengiriman
                </label>
                <select id="driver" name="driver" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900">
                    <option value="{{ \App\Models\WhatsAppSetting::DRIVER_LOG }}" @selected(old('driver', $setting->driver) === \App\Models\WhatsAppSetting::DRIVER_LOG)>
                        Simulasi Aman (Catat ke Log, Tidak Kirim WA)
                    </option>
                    <option value="{{ \App\Models\WhatsAppSetting::DRIVER_FONNTE }}" @selected(old('driver', $setting->driver) === \App\Models\WhatsAppSetting::DRIVER_FONNTE)>
                        Fonnte (Kirim Pesan WhatsApp Sungguhan)
                    </option>
                </select>
            </div>

            {{-- Kapan Pengingat Dikirim --}}
            <div class="space-y-2.5">
                <div class="text-sm font-bold text-slate-800">Kapan Pengingat Dikirim?</div>

                <label for="send_h_minus_3" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer select-none">
                    <input id="send_h_minus_3" name="send_h_minus_3" type="checkbox" value="1"
                           @checked(old('send_h_minus_3', $setting->send_h_minus_3))
                           class="w-5 h-5 rounded border-slate-400 text-emerald-700 focus:ring-emerald-600">
                    <div>
                        <div class="text-sm font-bold text-slate-900">H-3 Sebelum Jatuh Tempo</div>
                        <div class="text-xs text-slate-500">Pengingat halus 3 hari sebelum tanggal jatuh tempo.</div>
                    </div>
                </label>

                <label for="send_due_day" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer select-none">
                    <input id="send_due_day" name="send_due_day" type="checkbox" value="1"
                           @checked(old('send_due_day', $setting->send_due_day))
                           class="w-5 h-5 rounded border-slate-400 text-emerald-700 focus:ring-emerald-600">
                    <div>
                        <div class="text-sm font-bold text-slate-900">Hari H Jatuh Tempo</div>
                        <div class="text-xs text-slate-500">Dikirim tepat pada tanggal jatuh tempo jika belum lunas.</div>
                    </div>
                </label>

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                    <label for="send_overdue" class="flex items-center gap-3 cursor-pointer select-none">
                        <input id="send_overdue" name="send_overdue" type="checkbox" value="1"
                               @checked(old('send_overdue', $setting->send_overdue))
                               class="w-5 h-5 rounded border-slate-400 text-emerald-700 focus:ring-emerald-600">
                        <div>
                            <div class="text-sm font-bold text-slate-900">Telat Bayar (Opsional, 1x Saja)</div>
                            <div class="text-xs text-slate-500">Hanya kirim 1 kali agar nomor utama tidak dianggap spam.</div>
                        </div>
                    </label>
                    <div class="pl-8 flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <span>Kirim saat telat</span>
                        <input type="number" name="overdue_days" min="1" max="14"
                               value="{{ old('overdue_days', $setting->overdue_days) }}"
                               class="w-16 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-center text-sm font-bold text-slate-900">
                        <span>hari setelah jatuh tempo</span>
                    </div>
                </div>
            </div>

            {{-- Jam Kirim & Jeda Anti-Spam --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="send_time" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Jam Kirim Harian (WIB)
                    </label>
                    <select id="send_time" name="send_time" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-base text-slate-900">
                        @foreach (['07:00', '08:00', '09:00', '10:00', '13:00', '16:00', '19:00'] as $timeOption)
                            <option value="{{ $timeOption }}" @selected(old('send_time', $setting->send_time) === $timeOption)>
                                Pukul {{ $timeOption }} WIB
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">
                        Jeda Acak Anti-Spam (Detik)
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_delay_seconds" min="5" max="60"
                               value="{{ old('min_delay_seconds', $setting->min_delay_seconds) }}"
                               aria-label="Jeda minimal detik"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-center text-sm font-bold text-slate-900">
                        <input type="number" name="max_delay_seconds" min="5" max="120"
                               value="{{ old('max_delay_seconds', $setting->max_delay_seconds) }}"
                               aria-label="Jeda maksimal detik"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-center text-sm font-bold text-slate-900">
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500">Default aman: 10 – 20 detik antar pesan.</p>
                </div>
            </div>

            {{-- Template Pesan --}}
            <div>
                <label for="message_template" class="block text-sm font-bold text-slate-800 mb-1.5">
                    Template Pesan WhatsApp
                </label>
                <textarea
                    id="message_template"
                    name="message_template"
                    rows="4"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:bg-white focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 focus:outline-none transition"
                >{{ old('message_template', $setting->message_template) }}</textarea>
                <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                    Variabel otomatis: <code>{nama}</code>, <code>{kamar}</code>, <code>{bulan}</code>, <code>{nominal}</code>, <code>{jatuh_tempo}</code>, <code>{status}</code>.
                </p>
            </div>

            <button type="submit"
                    class="mk-tap w-full py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white text-base font-bold shadow-sm">
                Simpan Pengaturan
            </button>
        </form>

        {{-- Antrean Hari Ini & Tombol Uji Coba --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-extrabold text-slate-900">Antrean Pengingat Hari Ini</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">
                    {{ $dueToday->count() }} penghuni
                </span>
            </div>

            @if ($dueToday->isEmpty())
                <p class="text-sm text-slate-500">
                    Tidak ada penghuni yang perlu dikirimi pengingat hari ini (atau semuanya sudah terkirim/lunas).
                </p>
            @else
                <div class="space-y-2.5">
                    @foreach ($dueToday as $item)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-sm font-extrabold text-slate-900">
                                    Kamar {{ $item['rental']->room->room_number }} &mdash; {{ $item['rental']->tenant->name }}
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">
                                    {{ $item['type'] === 'h_minus_3' ? 'H-3' : ($item['type'] === 'due_day' ? 'Hari H' : 'Telat') }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-500">Tujuan: {{ $item['phone'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                  action="{{ route('reminders.run') }}"
                  data-confirm-title="Jalankan Pengingat Sekarang?"
                  data-confirm-message="{{ $setting->usesFonnte() ? 'Sistem akan mengirim pesan WhatsApp sungguhan via Fonnte ke penghuni dalam antrean hari ini.' : 'Mode Simulasi aktif: pesan hanya dicatat ke riwayat/log tanpa mengirim WhatsApp sungguhan.' }}"
                  data-confirm-label="Oke">
                @csrf
                <button type="submit"
                        class="mk-tap w-full py-3 rounded-xl bg-white hover:bg-emerald-50 border-2 border-emerald-600 text-emerald-800 text-sm font-bold">
                    Jalankan Cek &amp; Kirim Sekarang
                </button>
            </form>

            <div class="p-3.5 rounded-xl bg-slate-900 text-slate-100 text-xs space-y-1.5">
                <div class="font-bold text-emerald-300">Perintah Cronjob untuk Hosting (1x pasang):</div>
                <code class="block break-all text-[11px] text-slate-200">* * * * * cd /path-ke-minikos &amp;&amp; php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code>
            </div>
        </section>

        {{-- Riwayat Pengiriman --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
            <h2 class="text-base font-extrabold text-slate-900">Riwayat Pengiriman Terakhir</h2>

            @if ($logs->isEmpty())
                <p class="text-sm text-slate-500">Belum ada riwayat pengiriman pengingat.</p>
            @else
                <div class="space-y-2.5">
                    @foreach ($logs as $log)
                        @php
                            $statusClass = match ($log->status) {
                                \App\Models\WhatsAppReminderLog::STATUS_SENT => 'bg-emerald-100 text-emerald-800',
                                \App\Models\WhatsAppReminderLog::STATUS_SIMULATED => 'bg-sky-100 text-sky-800',
                                default => 'bg-red-100 text-red-800',
                            };
                        @endphp
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-sm font-extrabold text-slate-900 truncate">
                                        {{ $log->tenant?->name ?? 'Penghuni' }}
                                        @if ($log->rental?->room)
                                            <span class="font-semibold text-slate-500">&bull; Kamar {{ $log->rental->room->room_number }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $log->typeLabel() }} &bull; {{ $log->sent_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </div>
                                </div>
                                <span class="shrink-0 px-2 py-0.5 rounded-md text-[11px] font-extrabold {{ $statusClass }}">
                                    {{ $log->statusLabel() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $log->message }}</p>
                            @if ($log->status === \App\Models\WhatsAppReminderLog::STATUS_FAILED && $log->provider_response)
                                <div class="text-[11px] font-semibold text-red-700">{{ $log->provider_response }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
