# Catatan Persiapan Production & Handoff — MiniKos

**Terakhir Diperbarui:** 17 Desember 2026  
**Tujuan:** Referensi cepat agar developer maupun AI assistant berikutnya langsung memahami keputusan arsitektur & langkah deployment production tanpa kehilangan konteks.

> Lihat juga dokumen terkait:
> - `docs/PRD.md` — Spesifikasi produk & kebutuhan pengguna
> - `docs/DATABASE.md` — Skema database
> - `docs/UI_UX_AUDIT.md` — Daftar perbaikan UI/UX & responsivitas bertahap

---

## 1. Penyimpanan File Upload (Local → Object Storage saat Production)

### Kondisi Saat Ini (Development Lokal)
- Semua file sensitif (**Foto KTP, KK, Buku Nikah, dan Bukti Transfer**) disimpan secara **privat** di disk lokal:
  - `storage/app/private/tenant-documents`
  - `storage/app/private/payment-proofs`
- File tidak disimpan di `public/storage` dan hanya bisa diakses setelah login melalui route terautentikasi (`tenants.document` & `payments.proof`) via `Storage::disk(...)->response($path)`.
- Saat ini `TenantController.php` dan `PaymentController.php` masih memanggil `Storage::disk('local')` secara langsung (belum mengikuti `FILESYSTEM_DISK` dari `.env`), dan driver S3 belum terpasang di `composer.json`.

### Kapan Wajib Pindah ke Object Storage?
- **Development lokal (`127.0.0.1`):** Tetap pakai `local` (cepat, offline, tanpa biaya).
- **Production di Shared Hosting / VPS konvensional:** `local` masih aman (file tidak hilang saat deploy), namun Object Storage tetap disarankan untuk backup jangka panjang.
- **Production di Cloud/Container ephemeral (Railway, Render, Fly.io, Docker stateless):** **WAJIB** pindah ke Object Storage karena disk lokal ter-reset setiap redeploy.

### Langkah Migrasi ke Object Storage (Rekomendasi: Cloudflare R2 — Free 10 GB/bln, 0 Egress)
1. Pasang driver S3 Flysystem:
   ```bash
   composer require league/flysystem-aws-s3-v3
   ```
2. Ganti seluruh `Storage::disk('local')` di `app/Http/Controllers/TenantController.php` dan `app/Http/Controllers/PaymentController.php` menjadi:
   ```php
   Storage::disk(config('filesystems.default'))
   ```
   *(Tetap aman di lokal karena default `.env` adalah `FILESYSTEM_DISK=local`.)*
3. Di `.env` server production, set kredensial S3/R2:
   ```env
   FILESYSTEM_DISK=s3
   AWS_ACCESS_KEY_ID=...
   AWS_SECRET_ACCESS_KEY=...
   AWS_DEFAULT_REGION=auto
   AWS_BUCKET=minikos-private
   AWS_ENDPOINT=https://<account-id>.r2.cloudflarestorage.com
   AWS_USE_PATH_STYLE_ENDPOINT=true
   ```
4. Pastikan bucket diset **Private** (tidak publik) karena akses file tetap dikontrol oleh controller Laravel (`Storage::disk(...)->response($path)`).

---

## 2. Pengingat WhatsApp Otomatis (Fonnte + Cronjob)

### Kondisi Saat Ini (Sudah Terimplementasi)
- **Database:** `whatsapp_settings` (pengaturan jadwal & anti-spam) dan `whatsapp_reminder_logs` (log pengiriman & pencegah kirim dobel).
- **Service & Command:**
  - `app/Services/WhatsAppReminderService.php`
  - `app/Console/Commands/SendWhatsAppReminders.php` (`php artisan minikos:send-whatsapp-reminders`)
  - Terdaftar di `routes/console.php` mengikuti `send_time` (WIB) dari database dengan `withoutOverlapping()`.
- **Halaman Web:** `/pengingat-wa` (diakses dari menu **Bayar** → **Pengingat WA Otomatis**).
- **Pengaman Anti-Spam untuk Nomor Utama:**
  - Default mode: **Simulasi (Log)** sampai admin mengaktifkan Fonnte.
  - Default jadwal aman: **H-3** & **Hari H** (Telat Bayar opsional, maksimal 1x).
  - Jeda acak default **10–20 detik** antar pesan saat mengirim via Fonnte.
  - Anti-dobel per `(rental_id, billing_year, billing_month, reminder_type)`.

### Checklist Aktivasi di Production
1. Daftar akun di **fonnte.com** (paket gratis: 1.000 pesan/bulan) dan tautkan perangkat WA via QR.
2. Tambahkan token ke `.env` production *(jangan pernah di-commit ke Git)*:
   ```env
   FONNTE_TOKEN=isi_token_fonnte_di_sini
   FONNTE_ENDPOINT=https://api.fonnte.com/send
   ```
3. Pasang 1 baris Cronjob di panel hosting/VPS:
   ```cron
   * * * * * cd /path-ke-minikos && php artisan schedule:run >> /dev/null 2>&1
   ```
4. Di halaman web `/pengingat-wa`, ubah **Mode Pengiriman** ke `Fonnte (Kirim Pesan WhatsApp Sungguhan)`, aktifkan toggle **Aktifkan Pengingat Otomatis**, lalu simpan.

---

## 3. Catatan Penyeragaman Notifikasi & Feedback UI (Backlog)
- Standarkan pola feedback di seluruh halaman agar konsisten:
  - **Toast singkat (`#app-toast`):** untuk aksi ringan/AJAX (misal *Kunci sudah kembali*, *Pengaturan tersimpan*).
  - **Banner inline (`session('success')` / `session('error')`):** hanya untuk hasil aksi penting atau error validasi yang perlu dibaca jelas.
  - **Modal konfirmasi (`#confirm-sheet`):** untuk aksi yang butuh persetujuan sebelum jalan (seperti *Keluar*, *Jalankan Kirim WA*, *Hapus Kamar/Penghuni* — dengan warna tombol merah khusus untuk aksi destruktif).
- Selaraskan tampilan pesan feedback di `/pengingat-wa` (seperti *"Tidak ada pengingat yang perlu dikirim hari ini."*) dengan pola di halaman lain.

---

## 4. Catatan Lingkungan Lokal (Windows)
- PHP CLI di mesin pengembangan ini tersedia di `C:\Users\IDEAPAD\.config\herd-lite\bin\php.exe`.
- Node.js v22 tersedia di `C:\laragon\bin\nodejs\node-v22.24.0-win-x64` (gunakan `npm.cmd run build` di PowerShell).
- Database lokal `.env` menggunakan `sqlite`, sedangkan `phpunit.xml` default ke `mysql` (`minikos_test`). Untuk menjalankan PHPUnit tanpa menyalakan MySQL, override dengan `DB_CONNECTION=sqlite` dan `DB_DATABASE=:memory:`.
