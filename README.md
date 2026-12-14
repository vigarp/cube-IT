# CUBE-IT 2026 — Official Tech Expo & Merch Catalog

Aplikasi web **CUBE-IT 2026** untuk tugas **UAS Praktikum Rekayasa Web** berbasis **Laravel 13** + **Laravel Sail (Docker)** dengan gaya antarmuka bersih terinspirasi Google Developer Groups (GDG) serta penerapan standar kualitas kode **SonarQube**.

---

## Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama Lengkap** | Vigar Rivai Putra |
| **NIM** | 251011700088 (Digit Terakhir: **8**) |
| **Kelas** | 03SIFE003 |
| **Program Studi** | Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang |
| **Dosen Pengampu** | Afif Efendi, S.Kom., M.Kom. |
| **Kategori Data Entri** | Data Merchandise Event |
| **Nama Database** | `db_uas_251011700088` |

---

## Fitur Utama

### 1. Halaman Publik (Tanpa Login)
- **Hero Banner & Action Strip** bertema CUBE-IT 2026 (*Quantum Computing, Ubiquitous AI & Cloud, 6G Network Fair, LEO Satellite Tech*).
- **Katalog Merchandise** dengan pencarian real-time (`?q=...`), filter **Event Tracks** (`?track=...`), indikator *Active Filters* (`×` & `Clear`), badge status stok otomatis (`Tersedia`, `Stok Menipis`, `Sold Out`), dan modal **View Detail**.

### 2. Panel Admin (Wajib Login)
- **Autentikasi Manual** berbasis Session Laravel menggunakan kolom `username` dan `password` pada tabel `users` (tanpa Breeze/Jetstream/Filament/Livewire).
- **Dashboard Ringkasan** statistik inventaris merchandise.
- **CRUD Lengkap** (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan tabel **DataTables**, validasi Form Request, serta upload & pembersihan otomatis gambar produk.
- **Export PDF** laporan inventaris merchandise berformat A4 landscape via `barryvdh/laravel-dompdf`.

---

## Menjalankan dengan Laravel Sail (Docker)

```bash
# 1. Jalankan container Sail
./vendor/bin/sail up -d

# 2. Jalankan migrasi & seeder (7 item resmi MRC-001 s.d. MRC-007 + akun admin)
./vendor/bin/sail artisan migrate --seed

# 3. Build aset frontend
./vendor/bin/sail npm install
./vendor/bin/sail npm run build

# 4. Jalankan pengujian PHPUnit
./vendor/bin/sail artisan test
```

Akses aplikasi di `http://localhost:8002` (sesuai `APP_PORT` pada `.env`).

---

## Akun Admin Default (Hasil Seeder)

- **URL Login:** `/admin/login`
- **Username:** `admin`
- **Password:** `password`
