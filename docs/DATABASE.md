# Rancangan Database (ERD & Struktur Tabel) — MiniKos

## 1. Diagram Relasi (ERD)

```text
users (Admin: Bapak & Ibu)

rooms (1) ──────< (N) rentals (N) >────── (1) tenants
                         │
                        (1)
                         │
                        (N)
                     payments
```

- **1 Kamar** dapat memiliki banyak riwayat penyewaan (`rentals`) secara bergantian, namun maksimal 1 penyewaan `active` pada satu waktu.
- **1 Penghuni** dapat memiliki banyak riwayat penyewaan (misalnya jika pindah kamar atau kembali menyewa di masa depan).
- **1 Penyewaan** dapat memiliki banyak catatan pembayaran bulanan (`payments`).

---

## 2. Detail Tabel

### 2.1 `users` (Admin Login)
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | ID user |
| `name` | `string` | Nama admin (misal: Ibu / Bapak) |
| `username` | `string(50)` (unique) | Username login (`ibu`, `bapak`) |
| `email` | `string` (nullable, unique) | Email opsional |
| `password` | `string` | Password ter-hash (bcrypt) |
| `remember_token` | `string` (nullable) | Token Ingat Saya |
| `created_at`, `updated_at` | `timestamp` | Bawaan Laravel |

### 2.2 `rooms`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | ID kamar |
| `room_number` | `string` (unique) | Nomor kamar murni angka `1`–`99` (tanpa 0 di depan, tanpa minus) |
| `monthly_price` | `unsignedInteger` | Harga sewa bulanan (minimal Rp 300.000) |
| `status` | `string` (default `'available'`) | `'available'` atau `'occupied'` (`CHECK (status IN ('available', 'occupied'))` di MySQL) |
| `notes` | `text` (nullable) | Catatan opsional kondisi kamar |
| `deleted_at` | `timestamp` (nullable) | Soft delete (arsip kamar agar histori keuangan tetap utuh) |
| `created_at`, `updated_at` | `timestamp` | Bawaan Laravel |

### 2.3 `tenants`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | ID penghuni |
| `name` | `string` | Nama lengkap penghuni utama |
| `phone` | `string` (nullable) | Nomor HP / WhatsApp |
| `marital_status` | `string` (default `'single'`) | `'single'` atau `'married'` |
| `spouse_name` | `string` (nullable, wajib jika `married`) | Nama pasangan |
| `ktp_path` | `string` (`NOT NULL`) | Path foto KTP wajib di `storage/app/private` |
| `kk_path` | `string` (nullable, wajib jika `married`) | Path foto KK di `storage/app/private` |
| `marriage_book_path` | `string` (nullable, wajib jika `married`) | Path foto Buku Nikah di `storage/app/private` |
| `notes` | `text` (nullable) | Catatan tambahan |
| `created_at`, `updated_at` | `timestamp` | Bawaan Laravel |

**Constraint Penting (`tenants`):**
- `ktp_path` wajib `NOT NULL`.
- `CHECK (marital_status <> 'married' OR (spouse_name IS NOT NULL AND kk_path IS NOT NULL AND marriage_book_path IS NOT NULL))` pada MySQL 8+.

### 2.4 `rentals`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | ID penyewaan |
| `room_id` | `foreignId` → `rooms.id` | Kamar yang disewa (`restrictOnDelete`) |
| `tenant_id` | `foreignId` → `tenants.id` | Penghuni yang menyewa (`restrictOnDelete`) |
| `start_date` | `date` | Tanggal mulai masuk |
| `end_date` | `date` (nullable) | Tanggal keluar (diisi saat akhiri sewa) |
| `due_day` | `unsignedTinyInteger` | Tanggal jatuh tempo tiap bulan (1–31), dari `start_date` |
| `monthly_price` | `unsignedInteger` | Snapshot harga sewa saat penyewaan dimulai |
| `status` | `string` (default `'active'`) | `'active'` atau `'ended'` |
| `key_returned` | `boolean` (default `false`) | Penanda pengembalian kunci saat keluar |
| `notes` | `text` (nullable) | Catatan penyewaan |
| `created_at`, `updated_at` | `timestamp` | Bawaan Laravel |

### 2.5 `payments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | ID pembayaran |
| `rental_id` | `foreignId` → `rentals.id` | Penyewaan terkait (`cascadeOnDelete`) |
| `billing_year` | `unsignedSmallInteger` | Tahun tagihan (misal `2026`) |
| `billing_month` | `unsignedTinyInteger` | Bulan tagihan (`1`–`12`) |
| `amount` | `unsignedInteger` | Nominal yang dibayar (Rupiah) |
| `paid_at` | `date` | Tanggal pembayaran/transfer |
| `proof_path` | `string` (nullable) | Opsional: foto bukti transfer di `storage/app/private` |
| `notes` | `text` (nullable) | Catatan pembayaran |
| `created_at`, `updated_at` | `timestamp` | Bawaan Laravel |

**Constraint Penting:**
- `UNIQUE(rental_id, billing_year, billing_month)` pada tabel `payments` untuk mencegah pencatatan pembayaran ganda di bulan yang sama.

---

## 3. Aturan Logika Bisnis Database
1. **Price Snapshot:** `rentals.monthly_price` menyalin nilai `rooms.monthly_price` saat check-in agar perubahan harga kamar di masa depan tidak mengubah histori kontrak lama.
2. **Perhitungan Jatuh Tempo Tanpa Cronjob:**
   - Status lunas bulan tertentu = ada baris di `payments` untuk `(rental_id, tahun, bulan)`.
   - Jika belum ada baris untuk `rental` yang `status = 'active'`, bandingkan tanggal hari ini dengan `min(due_day, jumlah_hari_di_bulan_ini)` (menangani tanggal 29/30/31 di bulan pendek seperti Februari):
     - Lewat jatuh tempo → **Terlambat**
     - H-3 sampai Hari H → **Mendekati Jatuh Tempo**
     - Masih jauh → **Belum Jatuh Tempo**
3. **Keamanan File Sensitif:** `ktp_path`, `kk_path`, `marriage_book_path`, dan `proof_path` wajib disimpan di disk privat (`storage/app/private`), bukan `public`.
