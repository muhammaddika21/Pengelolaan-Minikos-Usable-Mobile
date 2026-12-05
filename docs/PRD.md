# Product Requirements Document (PRD) — MiniKos (Aplikasi Pengelolaan Kos)

## 1. Ringkasan Proyek
Aplikasi web *mobile-first* (dapat dipasang ke layar utama HP via PWA) untuk membantu orang tua mengelola kos berisi 14 kamar (dinamis) secara praktis, menggantikan pencatatan manual/ingatan.

- **Pengguna Utama:** Orang tua (1–2 admin: Bapak & Ibu)
- **Perangkat Utama:** Smartphone (HP), tetap responsif di laptop/desktop
- **Tech Stack:** Laravel, Blade, Tailwind CSS, MySQL, Laravel Breeze

---

## 2. Aturan Bisnis (Business Rules)
1. **Kamar dinamis:** Awalnya diisi 14 kamar dengan harga berbeda-beda, namun sistem memungkinkan tambah/edit/hapus kamar sewaktu-waktu.
2. **Tanpa tagihan tambahan:** Listrik menggunakan token mandiri yang diisi masing-masing penghuni.
3. **Periode sewa bulanan:** Semua penghuni membayar per bulan.
4. **Tanggal jatuh tempo individu:** Jatuh tempo tiap penghuni berbeda-beda mengikuti tanggal awal masuk (`start_date`).
5. **Pembayaran penuh via transfer:**
   - Metode utama adalah transfer (TF).
   - Tidak diperbolehkan mencicil (harus lunas).
   - Tidak ada denda keterlambatan.
   - Tidak perlu cetak kwitansi.
6. **Dokumen identitas penghuni:**
   - Belum menikah: **KTP**.
   - Sudah menikah: **KTP, KK, dan Buku Nikah**.
7. **Berhenti sewa / pindah kamar:** Penyewaan lama diakhiri (riwayat tetap tersimpan), kamar kembali kosong.
8. **Pelacakan kunci saat keluar:** Saat penyewaan diakhiri, admin menandai apakah kunci kamar sudah dikembalikan atau belum.

---

## 3. Ruang Lingkup Fitur MVP

### 3.1 Autentikasi
- Login admin menggunakan email & password (Laravel Breeze) dengan fitur *Remember Me* agar orang tua tidak perlu sering login ulang di HP.

### 3.2 Dashboard (Mobile-First)
- Ringkasan jumlah kamar (Total, Terisi, Kosong).
- Daftar penghuni yang **mendekati jatuh tempo** (H-3 sampai Hari H) dan **terlambat bayar**.
- Pengingat jika ada mantan penghuni yang **belum mengembalikan kunci**.
- Total pemasukan bulan berjalan.

### 3.3 Manajemen Kamar
- Daftar kamar beserta harga sewa bulanan dan status (`Kosong`, `Terisi`, `Perbaikan`).
- Tambah, edit harga/catatan, dan hapus kamar (tidak boleh menghapus kamar yang sedang disewa).

### 3.4 Manajemen Penghuni & Dokumen
- Data penghuni: nama, nomor HP, status pernikahan (`Belum Menikah` / `Menikah`), nama pasangan (opsional), catatan.
- Upload foto dokumen (KTP, dan jika menikah: KK & Buku Nikah).
- **Keamanan:** Semua foto dokumen disimpan di storage privat (`storage/app/private`) dan hanya bisa diakses melalui controller yang terautentikasi.

### 3.5 Manajemen Penyewaan (Check-in & Check-out)
- Menghubungkan penghuni dengan kamar kosong.
- Mencatat tanggal masuk (otomatis menentukan tanggal jatuh tempo bulanan) dan menyimpan *snapshot* harga sewa saat itu.
- Fitur **Akhiri Sewa** (check-out) dengan tanggal keluar dan centang **"Kunci sudah dikembalikan?"**.
- Fitur **Pindah Kamar** (mengakhiri sewa di kamar lama dan membuat sewa aktif di kamar baru).

### 3.6 Pencatatan Pembayaran
- Daftar tagihan bulan berjalan untuk seluruh penyewaan aktif.
- Tombol cepat **"Tandai Lunas"** (mencatat tanggal bayar, nominal, dan opsional upload bukti transfer).
- Riwayat pembayaran per penyewaan dan rekap per bulan.

---

## 4. Di Luar Ruang Lingkup MVP (Tidak Dikerjakan di Versi Awal)
- Sistem cicilan / pembayaran sebagian.
- Perhitungan denda otomatis.
- Tagihan listrik/air/biaya tambahan.
- Cetak kwitansi PDF.
- Login untuk penghuni kos & payment gateway.
- Integrasi WhatsApp otomatis.
- Aplikasi Android/iOS native.
