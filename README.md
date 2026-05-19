# Backend Kominfo - API Layanan Perizinan

API Backend dibangun menggunakan **Laravel 11** untuk sistem pengelolaan Layanan Perizinan dan Pengajuan Dokumen Perizinan. Projek ini dikonfigurasi menggunakan database **MYSQL** secara default .

---

## 🛠️ Prasyarat

Pastikan perangkat Anda sudah terinstal:

- **PHP >= 8.2**
- **Composer**
- **MySQL**

---

## Langkah Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan projek di lokal Anda:

### 1. Clone & Masuk ke Direktori Projek

```bash
git clone <repository-url>
cd laravel-api
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Konfigurasi Environment File

Salin file `.env.example` menjadi `.env`:

```bash
# Untuk Linux / macOS / Git Bash / PowerShell
cp .env.example .env

# Untuk Windows CMD
copy .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database & Migrasi

Secara default projek ini menggunakan **MYSQL**. Silakan buat file database MYSQL terlebih dahulu:

```bash

# Menjalankan migrasi tabel
php artisan migrate

# Menjalankan seeder untuk membuat akun Admin default
php artisan db:seed --class=UserSeeder
```

> **Catatan Akun Admin Default:**
>
> - **Email:** `admin@admin.com`
> - **Password:** `admin123`

### 6. Jalankan Server Lokal

```bash
php artisan serve
```

---

## 🧪 Cara Testing API

Anda dapat menguji endpoint API menggunakan dua metode yang telah disediakan di root direktori projek:
**Postman**

- lihat dokumentasi API di api-docs.json

- Import file koleksi Postman [Backend Kominfo.postman_collection.json](file:///d:/Practice/belajar/laravel-api/Backend%20Kominfo.postman_collection.json) ke aplikasi Postman Anda untuk mulai melakukan testing.
