# Audit UI/UX, Responsiveness & Performa Beranda — MiniKos

**Tanggal Audit:** 17 Desember 2026  
**Status:** Siap ditinjau & diimplementasikan bertahap

---

## 1. Evaluasi Kualitas UI/UX Saat Ini

### Yang Sudah Kuat
- **Tipografi & Ikonografi:** Kombinasi **Plus Jakarta Sans** + **Phosphor Icons Bold** (`@phosphor-icons/web/bold`, di-bundle lokal/offline via Vite) sudah selaras, tegas, dan ramah dibaca oleh pengguna orang tua.
- **Komponen Form Kustom:** Dropdown (`<select>`), date picker berbahasa Indonesia (`<input type="date">`), dan tombol **Unggah File** (`<input type="file">`) sudah seragam di seluruh halaman.
- **Interaksi Halus Tanpa Reload:** Live search penghuni (debounce 200ms), filter kamar/bulan pembayaran via AJAX, aksi 1-ketuk *Kunci Sudah Kembali*, lightbox pratinjau dokumen 1 tombol tutup, serta modal konfirmasi terpusat bertema emerald.
- **Palet Warna:** Emerald sebagai warna utama + Slate netral + Amber/Red hanya untuk status penting.

### Celah Menuju *State of the Art* (Rekomendasi Perbaikan)

| Prioritas | Area | Kondisi Sekarang | Rekomendasi Perbaikan | Lokasi File |
| :---: | :--- | :--- | :--- | :--- |
| **P1** | **Navigasi Bawah (Active State)** | Tab aktif & non-aktif sama-sama memakai ikon `ph-bold`. | Import `@phosphor-icons/web/fill`, gunakan **`ph-fill`** untuk tab aktif dan **`ph-bold`** untuk tab non-aktif agar status aktif terbaca instan. | `resources/css/app.css`, `resources/views/layouts/app.blade.php` |
| **P1** | **Modal Konfirmasi (Warna Destruktif)** | Semua modal memakai tombol **Oke** hijau emerald, termasuk aksi *Hapus Kamar* & *Hapus Penghuni*. | Tambah atribut `data-confirm-variant="danger"` pada form hapus/batal lunas agar tombol utama berubah menjadi **merah** (`bg-red-600`), sedangkan aksi normal (*Keluar?*) tetap **hijau emerald**. | `resources/views/layouts/app.blade.php`, `resources/js/app.js`, `rooms/show.blade.php`, `tenants/show.blade.php`, `payments/_content.blade.php` |
| **P1** | **Beranda (Kepadatan *Above the Fold*)** | 3 blok bertumpuk di atas (*Hero Pemasukan* + *4 Aksi Cepat* + *3 Kartu Kamar*) mendorong *"Perlu Perhatian Hari Ini"* ke bawah layar HP. | Ringkas **3 Kartu Kamar** menjadi **1 kartu horizontal ramping** berisi 3 kolom angka (`Total \| Terisi \| Kosong`), sehingga bagian *Perlu Perhatian Hari Ini* langsung terlihat tanpa banyak scroll. | `resources/views/dashboard.blade.php` |
| **P2** | **Konsistensi Label & Lebar Tombol** | Di halaman Bayar teksnya `Catat Sudah Bayar` berdampingan dengan `Chat WA` (rawan wrap 2 baris di layar 360px). | Singkat menjadi **`Catat Bayar`** agar seragam dengan Beranda dan selalu muat 1 baris di HP kecil. | `resources/views/payments/_content.blade.php` |
| **P2** | **Aksi Cepat di HP Kecil (320px–360px)** | `grid-cols-4 gap-2.5` dengan teks `Catat Bayar` / `+ Penghuni` terasa agak sempit di layar 320px. | Gunakan `gap-2` dan `text-[11px] sm:text-xs` pada label Aksi Cepat. | `resources/views/dashboard.blade.php` |
| **P3** | **Loading State AJAX** | Saat pindah filter kamar / bulan pembayaran hanya menggunakan `opacity-60`. | Tambahkan transisi skeleton/shimmer ringan atau indikator loading halus di pojok kanan atas area AJAX. | `resources/js/app.js`, `resources/css/app.css` |

---

## 2. Referensi Desain *State of the Art*
Untuk pembanding pola interaksi mobile yang bersih dan modern:
- **Mobbin** — https://mobbin.com *(cek kategori Finance / Real Estate / Utilities: **Bank Jago**, **Wise**, **Airbnb Host**)*
- **Screenlane** — https://screenlane.com *(pola bottom navigation, card summary, modal, dan form mobile)*
- **Dribbble (Property & Rent Mobile)** — https://dribbble.com/search/rent-management-mobile

---

## 3. Audit Responsiveness & Fokus Tugas per Halaman

- **Layout Global (`max-w-lg mx-auto px-4`, bottom nav `pb-safe`):**
  - Aman dari *horizontal overflow* mulai layar `320px` hingga desktop.
  - Touch target tombol & tab sudah nyaman (≥ 44px) untuk ibu jari.
- **Halaman Kamar (`/kamar`):** Sangat fokus — filter status, grid 2 kolom proporsional (`min-h-[128px]`), tanpa teks berlebih, harga per bulan jelas.
- **Halaman Penghuni (`/penghuni`):** Sangat fokus — live search instan + daftar ringkas avatar & nama.
- **Halaman Bayar (`/pembayaran`):** Sangat fokus — navigasi bulan, ringkasan pemasukan, 2 tab (*Belum Bayar* / *Sudah Lunas*). Perlu sedikit perapian panjang teks tombol `Catat Sudah Bayar` → `Catat Bayar`.
- **Halaman Detail Kamar & Penghuni:** Terstruktur atas-ke-bawah dengan baik; aksi destruktif menggunakan tombol outline merah yang aman dari salah tekan.

---

## 4. Audit Performa & Beban Model Halaman Beranda (`DashboardController`)

- **Backend / Query Database (`app/Http/Controllers/DashboardController.php`):**
  - **Tidak overload & bebas N+1 query.**
  - Rincian query saat membuka `/beranda`:
    1. `Room::count()` (total kamar)
    2. `Room::where('status', 'occupied')->count()`
    3. `Room::where('status', 'available')->count()`
    4. `Rental::active()->with(['room', 'tenant', 'payments' => ...])->get()` *(sudah eager load)*
    5. `Rental::unreturnedKeys()->with(['room', 'tenant'])->latest('end_date')->get()` *(sudah eager load)*
    6. `Payment::where('billing_year', ...)->where('billing_month', ...)->sum('amount')`
  - **Optimasi opsional (nice-to-have):** 3 query `Room::count()` di atas dapat digabung menjadi **1 query** `Room::selectRaw(...)` agar jumlah total query lebih ringkas lagi.

---

## 5. Checklist Implementasi Besok

- [x] **P1:** Tambah `@phosphor-icons/web/fill` dan aktifkan ikon *Fill* untuk tab aktif di bottom nav.
- [x] **P1:** Tambah `data-confirm-variant="danger"` (tombol merah) khusus untuk modal konfirmasi hapus/batal lunas.
- [x] **P1:** Ringkas 3 kartu kamar di Beranda menjadi 1 strip horizontal *(digabung ke Hero Card 2 tingkat)* agar *"Perlu Perhatian Hari Ini"* naik ke atas lipatan layar.
- [x] **P2:** Singkat `Catat Sudah Bayar` → `Catat Bayar` dan rapikan `gap-2 text-[11px]` pada Aksi Cepat untuk layar 320px–360px.
- [ ] **P3 (Opsional):** Gabungkan 3 query count kamar di `DashboardController` menjadi 1 query & rapikan loading feedback AJAX.
