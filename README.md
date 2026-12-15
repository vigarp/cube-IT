# CUBE-IT 2026 — Official Tech Expo & Merch Catalog

[![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=vigarp_cube-IT&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=vigarp_cube-IT)
[![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=vigarp_cube-IT&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=vigarp_cube-IT)
[![Reliability Rating](https://sonarcloud.io/api/project_badges/measure?project=vigarp_cube-IT&metric=reliability_rating)](https://sonarcloud.io/summary/new_code?id=vigarp_cube-IT)
[![Maintainability Rating](https://sonarcloud.io/api/project_badges/measure?project=vigarp_cube-IT&metric=sqale_rating)](https://sonarcloud.io/summary/new_code?id=vigarp_cube-IT)
[![Duplicated Lines (%)](https://sonarcloud.io/api/project_badges/measure?project=vigarp_cube-IT&metric=duplicated_lines_density)](https://sonarcloud.io/summary/new_code?id=vigarp_cube-IT)

**Live Demo:** https://cube-it.vigarp.web.id

Aplikasi web **CUBE-IT 2026** berbasis Laravel untuk katalog resmi merchandise pameran teknologi Fakultas Ilmu Komputer (FILKOM) Universitas Pamulang (*inspired from Google Developer Groups (GDG)*). Project ini terdiri dari dua bagian halaman utama, yaitu **halaman publik** (tanpa login) untuk menampilkan katalog merchandise beserta pencarian dan filter dinamis, serta **halaman admin** (wajib login) untuk manajemen konten data merchandise dan cetak laporan PDF.

---

## Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama Lengkap** | Vigar Rivai Putra |
| **NIM** | 251011700088 |
| **Kode Kelas** | 03SIFE003 |
| **Program Studi** | Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang |
| **Dosen Pengampu** | Afif Efendi, S.Kom., M.Kom. |
| **Kategori Data Entri** | Data Merchandise Event (Digit Terakhir NIM: **8**) |
| **Judul Project** | CUBE-IT 2026 — Official Tech Expo & Merch Catalog |

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+ (Sail menggunakan PHP 8.5)
- **Database:** MySQL 8 (`db_uas_251011700088`)
- **Frontend:** Laravel Blade, Bootstrap 5.3, Bootstrap Icons, DataTables 2, Vite 8
- **Laporan PDF:** `barryvdh/laravel-dompdf`
- **Dev, Kualitas & Testing:** Laravel Sail (Docker), PHPUnit 12, Laravel Pint, SonarQube (`sonar-project.properties`)

---

## Fitur Project

### 1. Halaman Publik
- **Hero Banner & Pilar Event C-U-B-E (`/`):** Menampilkan 4 zona pameran utama (**Computing**, **Utility & Energy**, **Beyond Connectivity**, **Earth Orbit**) yang dapat diklik untuk langsung memfilter katalog.
- **Katalog Merchandise Dinamis (AJAX):** Pencarian real-time (`?q=...`), dropdown multiselect **Event Tracks** dengan query slug ringkas (`?tracks=computing,earth-orbit`), *Active Filters* chips (`×` & `Clear`), status stok otomatis (`Tersedia`, `Stok Menipis`, `Sold Out`), modal detail produk saat kartu diklik, serta pagination & opsi **per halaman** (`5`, `10`, `100`, default `10`).

### 2. Panel & Dashboard Admin (`/admin`)
- **Dashboard (`/admin`):** Ringkasan total jenis merchandise, total stok tersedia, stok menipis / sold out, estimasi nilai inventaris, serta daftar merchandise terbaru dengan pagination dan opsi per halaman (`5`, `10`, `100`).
- **Data Merchandise (`/admin/merchandises`):** CRUD merchandise dengan tabel **DataTables** (`5`, `10`, `100` entri per halaman), **Edit via Modal Bootstrap**, upload gambar produk, dan **Export PDF** (`/admin/merchandises/pdf`, A4 landscape).
- **Event Tracks (`/admin/tracks`):** CRUD kategori Event Tracks berbasis **DataTables + Modal Bootstrap** (Tambah & Edit) untuk mengatur nama track, slug URL, slogan, warna aksen, urutan, serta sinkronisasi otomatis nama track pada data merchandise.

### 3. Autentikasi & Keamanan
- **Login Admin Manual berbasis Session** (`/admin/login`, `/admin/logout`) menggunakan kolom `username` dan `password` pada tabel `users` dengan `Auth::attempt()`, regenerasi session, dan CSRF token (tanpa Filament, Livewire, Jetstream, Breeze, Nova, atau Voyager).
- **Proteksi Route:** Seluruh route `/admin/*` dilindungi middleware `auth`; pengunjung belum login otomatis diarahkan ke `/admin/login`.
- **Keamanan Cookie & CDN:** Default `SESSION_SECURE_COOKIE` bernilai `true` pada `config/session.php` (diset `false` pada `.env` lokal HTTP) serta Subresource Integrity (`integrity` + `crossorigin="anonymous"`) pada aset CDN.

### 4. Validasi Form & Upload Gambar
- Validasi server-side terpusat melalui Form Request `MerchandiseRequest` (validasi `id_barang` unik, kategori & event track via `Rule::in`, harga & stok numerik non-negatif, serta validasi file gambar).
- Upload gambar terpusat melalui trait `HandlesImageUpload` ke `public/images/uploads/` (format `png, jpg, jpeg, webp, svg`, maks. 2 MB) dengan proteksi path traversal (`basename()`) dan penghapusan otomatis file upload lama saat edit/hapus tanpa menghapus aset bawaan seeder (`/images/merch/`).

---

## Struktur Database

Skema database (`db_uas_251011700088`) terdiri dari 3 tabel domain utama (ditambah tabel bawaan Laravel seperti `migrations`, `sessions`, `cache`, dan `jobs`):

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        timestamps created_at_updated_at
    }

    event_tracks {
        bigint id PK
        string name UK
        string short_name
        string slug UK
        string slogan
        string accent_color
        boolean show_as_pillar
        int sort_order
        timestamps created_at_updated_at
    }

    merchandises {
        bigint id PK
        string id_barang UK
        string gambar
        string nama_barang
        string kategori
        string event_terkait
        bigint harga
        int stok
        text deskripsi
        timestamps created_at_updated_at
    }
```

---

## Panduan Instalasi

### Opsi 1: Native (PHP, Composer, Node.js & MySQL Lokal / Laragon / XAMPP)

1. **Clone repository & masuk ke folder project:**
   ```bash
   git clone <URL_REPOSITORY> cube-IT
   cd cube-IT
   ```
2. **Salin file `.env` dan install dependensi:**
   ```bash
   cp .env.example .env
   composer install
   npm install
   npm run build
   php artisan key:generate
   ```
3. **Buat database MySQL** bernama `db_uas_251011700088` lalu sesuaikan konfigurasi di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700088
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Jalankan migrasi & seeder (7 item resmi `MRC-001` s.d. `MRC-007` + akun admin):**
   ```bash
   php artisan migrate --seed
   ```
5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

### Opsi 2: Menggunakan Laravel Sail (Docker)

1. **Salin `.env` dan sesuaikan port serta koneksi database di `.env`** (misalnya `APP_PORT=8002`, `VITE_PORT=5175`, `DB_HOST=mysql-server`).
2. **Jalankan container Sail:**
   ```bash
   ./vendor/bin/sail up -d
   ```
3. **Install & build aset frontend, generate key, migrasi, dan seeder:**
   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run build
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate --seed
   ```
4. **Akses aplikasi** melalui `http://localhost:8002` (atau sesuai `APP_PORT` di `.env`).

---

## Akun Admin Default (Hasil Seeder)

- **URL Login:** `/admin/login`
- **Username:** `admin`
- **Password:** `password`

---

## Arsitektur CI/CD & Auto-Deployment

Aplikasi ini menerapkan alur **CI/CD berbasis Immutable Docker Container** dengan **GitHub Actions**, **GitHub Container Registry (GHCR)**, dan **Docker Compose + Traefik HTTPS** di VPS pribadi:

```mermaid
flowchart LR
    A["Local (git push main)"] --> B["GitHub Repo"]
    B --> C["GitHub Actions Runner"]
    C -->|"1. Build Dockerfile"| D["GHCR (ghcr.io/vigarp/cube-it:latest)"]
    C -->|"2. SSH Deploy"| E["VPS Glasgow (Docker Engine)"]
    D -->|"3. docker compose pull"| E
    E -->|"4. ENTRYPOINT: entrypoint.sh"| F["https://cube-it.vigarp.web.id"]
```

### Peran Masing-Masing Komponen

| Komponen | Kapan Berjalan | Fungsi Utama |
| :--- | :--- | :--- |
| **`Dockerfile`** | *Build time* (`docker build`) | Merakit image multi-stage: build Vite (`node:22-alpine`), install dependensi produksi (`composer:2`), dan runtime non-root `php:8.4-apache` (`USER www-data`, port `8080`). |
| **`.github/workflows/docker.yml`** | Setiap `git push` ke `main` | Orkestrator CI/CD: mem-build image di GitHub Runner (dengan layer cache `type=gha`), mendorong image ke **GHCR**, lalu terhubung via SSH ke VPS untuk memicu deploy. |
| **GHCR (`ghcr.io`)** | Penyimpanan artefak image | Menyimpan image Docker hasil build (`latest` & `sha-<commit>`) agar VPS tidak terbebani proses build dan mendukung rollback cepat. |
| **`docker/entrypoint.sh`** | *Runtime* (setiap container start) | Dijalankan otomatis oleh Docker Engine (`ENTRYPOINT`): menunggu MySQL siap, menjalankan `php artisan migrate --force` (inkremental tanpa menghapus data lama), seeding awal kondisional jika tabel kosong, membangun cache Laravel (`config/route/view:cache`), lalu menjalankan Apache (`exec apache2-foreground`). |

---

## Pengujian

Jalankan test suite PHPUnit dan pemeriksaan gaya kode Laravel Pint:

```bash
# Native
php artisan test
./vendor/bin/pint --test

# Laravel Sail
./vendor/bin/sail artisan test
./vendor/bin/sail bin pint --test
```
