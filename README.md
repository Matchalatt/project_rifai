# TechStore — Aplikasi Web E-Commerce & RESTful API (Client–Server)

Aplikasi bisnis e-commerce aksesoris komputer dan perangkat kerja berbasis arsitektur **Client–Server terpisah** menggunakan **Laravel 12 REST API + Laravel Sanctum** di sisi `server/` dan **Laravel Web HTTP Client** di sisi `client/` (Proyek UAS Pengembangan Aplikasi Bisnis — SIS25026P).

---

## 1. Arsitektur & Struktur Proyek

```text
project_rifai/
├── server/                                           # Backend Laravel 12 REST API + MySQL + Sanctum
│   ├── app/Http/Controllers/Api/
│   │   ├── AuthController.php                        # Register, Login, Profile (/me), Logout
│   │   ├── DashboardController.php                   # KPI Dashboard Admin
│   │   ├── ProductController.php                     # CRUD Produk + Upload Gambar + SoftDeletes
│   │   ├── OrderController.php                       # Transaksi Order + WhatsApp URL + Stock Sync
│   │   └── UserController.php                        # CRUD Pengguna (Admin)
│   ├── app/Http/Middleware/EnsureUserHasRole.php     # Otorisasi Role (ADMIN / USER -> 403)
│   ├── app/Http/Resources/PostResource.php           # Format JSON Seragam {status, message, data}
│   ├── database/techstore.sql                        # Ekspor Database MySQL lengkap (skema + data)
│   └── .env.example                                  # Contoh konfigurasi server & nomor WhatsApp
├── client/                                           # Frontend Web Laravel HTTP Client (Zero DB)
│   ├── app/Services/TechStoreApi.php                 # HTTP Client (Http::withToken) ke Server API
│   ├── app/Http/Controllers/
│   │   ├── AuthController.php                        # Login, Register, Profil, Logout via API
│   │   ├── StoreController.php                       # Katalog, Detail, Checkout, Riwayat Pesanan
│   │   ├── AdminController.php                       # Dashboard & CRUD Produk/Pesanan/User via API
│   │   └── MediaController.php                       # Proxy gambar produk dari Backend Server
│   └── .env.example                                  # Konfigurasi TECHSTORE_API_URL
├── Lampiran_1_Pengujian_Endpoint_API_TechStore.xlsx  # Dokumen Uji 32 Skenario Endpoint (UTS–UAS)
└── README.md                                         # Panduan instalasi & operasional
```

### Fitur Utama yang Terpenuhi
- **Autentikasi & Otorisasi API (Laravel Sanctum Bearer Token):** Register (`USER`), Login, Profil (`/me`), Logout (pencabutan token), serta middleware role `ADMIN` vs `USER` (`401 Unauthorized` & `403 Forbidden`).
- **Database Relasional (3+ Tabel Berelasi):** `users` (1:N) → `orders` ← (N:1) `products` + `personal_access_tokens`, lengkap dengan Foreign Key dan `SoftDeletes`.
- **CRUD Penuh Client ↔ Server via REST API:** Aplikasi `client/` **tidak terhubung ke database**; seluruh proses autentikasi, katalog, checkout, pelacakan pesanan, hingga panel admin CRUD (`products`, `orders`, `users`) berjalan 100% melalui HTTP Client ke `server/api/v1`.
- **Alur Transaksi Bisnis Realistis:** Pemotongan stok atomik (`lockForUpdate`), generasi otomatis tautan konfirmasi **WhatsApp** (`https://wa.me/...`), serta pemulihan stok otomatis saat pesanan dibatalkan (`CANCELLED`).

---

## 2. Prasyarat Sistem
- **PHP 8.2+** & **Composer**
- **MySQL 8.0+ / MariaDB** (Laragon atau XAMPP)
- Browser modern (Chrome / Edge / Safari) dan **Postman** (untuk pengujian API)

---

## 3. Instalasi & Konfigurasi

### A. Setup Backend (`server/`)
1. Buat database MySQL bernama `techstore` (via HeidiSQL / phpMyAdmin / CLI):
   ```sql
   CREATE DATABASE IF NOT EXISTS techstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Masuk ke folder `server/`:
   ```bash
   cd server
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan koneksi database & nomor WhatsApp Admin di `server/.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=techstore
   DB_USERNAME=root
   DB_PASSWORD=

   APP_TIMEZONE=Asia/Jakarta
   TECHSTORE_WA_NUMBER=6281234567890
   ```
4. Pilih salah satu cara mengisi database:
   - **Cara 1 (Migrasi + Seeder):**
     ```bash
     php artisan migrate:fresh --seed
     ```
   - **Cara 2 (Import SQL Dump):**
     ```bash
     mysql -u root techstore < database/techstore.sql
     ```

### B. Setup Frontend Client (`client/`)
1. Buka terminal baru dan masuk ke folder `client/`:
   ```bash
   cd client
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
2. Atur alamat REST API Server pada `client/.env`:
   - Jika dijalankan di **1 laptop**:
     ```env
     TECHSTORE_API_URL=http://127.0.0.1:8000/api/v1
     ```
   - Jika `client/` dijalankan di **Laptop 2** dan `server/` di **Laptop 1**:
     ```env
     TECHSTORE_API_URL=http://<IP-LAPTOP-1>:8000/api/v1
     ```

---

## 4. Cara Menjalankan Aplikasi

### Skenario 1 Laptop (Pengujian Lokal)
- **Terminal 1 (Server API — Port 8000):**
  ```bash
  cd server
  php artisan serve --host=0.0.0.0 --port=8000
  ```
- **Terminal 2 (Client Web — Port 8001):**
  ```bash
  cd client
  php artisan serve --host=0.0.0.0 --port=8001
  ```
- Buka browser di **`http://localhost:8001`**.

### Skenario 2 Perangkat (Laptop 1 + Laptop 2 / HP via Hotspot)
1. Hubungkan kedua perangkat ke **Hotspot HP** yang sama (hindari Wi-Fi umum yang menerapkan *AP Isolation*).
2. Di **Laptop 1**, cek IP dengan perintah `ipconfig` (catat **IPv4 Address**, contoh: `192.168.43.100`) dan pastikan Windows Firewall mengizinkan port `8000` & `8001`.
3. **Opsi A (Client di Laptop 2):**
   - Laptop 1 jalankan `server/` (`php artisan serve --host=0.0.0.0 --port=8000`).
   - Laptop 2 set `TECHSTORE_API_URL=http://192.168.43.100:8000/api/v1` di `client/.env`, lalu jalankan `client/` (`php artisan serve --host=0.0.0.0 --port=8001`) dan buka `http://localhost:8001`.
4. **Opsi B (HP sebagai Client):**
   - Laptop 1 jalankan `server/` (`:8000`) dan `client/` (`:8001`).
   - Browser HP langsung membuka **`http://192.168.43.100:8001`**.

---

## 5. Akun Demo Bawaan

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **ADMIN** | `admin@techstore.test` | `admin123` | Panel Admin (`/admin`), KPI Dashboard, CRUD Produk, Manajemen & Delete Pesanan, CRUD Pengguna |
| **USER** | `dimas.pratama@example.com` | `password123` | Storefront, Profil, Checkout WhatsApp, Riwayat Pesanan Pribadi (`403` jika membuka `/admin`) |

---

## 6. Daftar Endpoint RESTful API (`/api/v1`)

| Akses | Method | Endpoint | Fungsi |
| :--- | :--- | :--- | :--- |
| Publik | `POST` | `/api/v1/register` | Registrasi pelanggan baru (`201` / `422`) |
| Publik | `POST` | `/api/v1/login` | Login & terbitkan Sanctum Bearer Token (`200` / `401`) |
| Publik | `GET` | `/api/v1/products` | Daftar katalog produk + filter/sort/kategori (`200`) |
| Publik | `GET` | `/api/v1/products/{id}` | Detail 1 produk + produk terkait (`200` / `404`) |
| Auth (`USER`/`ADMIN`) | `GET` | `/api/v1/me` | Profil pengguna aktif (`200` / `401`) |
| Auth (`USER`/`ADMIN`) | `PUT` | `/api/v1/me` | Perbarui profil & alamat pengiriman (`200` / `422`) |
| Auth (`USER`/`ADMIN`) | `POST` | `/api/v1/logout` | Cabut token aktif (`200` / `401`) |
| Auth (`USER`/`ADMIN`) | `GET` | `/api/v1/orders` | List pesanan (Admin: semua; User: milik sendiri) (`200`) |
| Auth (`USER`/`ADMIN`) | `POST` | `/api/v1/orders` | Buat pesanan baru + potong stok + link WhatsApp (`201` / `422`) |
| Auth (`USER`/`ADMIN`) | `GET` | `/api/v1/orders/{id}` | Detail 1 pesanan (`200` / `403` / `404`) |
| Khusus `ADMIN` | `GET` | `/api/v1/dashboard` | Ringkasan KPI Dashboard Admin (`200` / `403`) |
| Khusus `ADMIN` | `POST` | `/api/v1/products` | Tambah produk baru + upload gambar (`201` / `403` / `422`) |
| Khusus `ADMIN` | `PUT/PATCH/POST` | `/api/v1/products/{id}` | Ubah data/stok/harga/gambar produk (`200` / `403` / `404`) |
| Khusus `ADMIN` | `DELETE` | `/api/v1/products/{id}` | Hapus produk / Soft Delete (`200` / `403` / `404`) |
| Khusus `ADMIN` | `PUT/PATCH` | `/api/v1/orders/{id}` | Update data pesanan (`200` / `403` / `404`) |
| Khusus `ADMIN` | `PATCH` | `/api/v1/orders/{id}/status` | Ubah status pesanan + sinkronisasi stok otomatis (`200` / `403`) |
| Khusus `ADMIN` | `DELETE` | `/api/v1/orders/{id}` | Hapus pesanan / Soft Delete (`200` / `403` / `404`) |
| Khusus `ADMIN` | `GET/POST/PUT/DELETE` | `/api/v1/users` | CRUD penuh data pengguna (`200` / `201` / `403` / `404` / `422`) |

---

## 7. Pengujian Otomatis (PHPUnit)

```bash
# Pengujian Backend Server REST API (5 test, 68 assertions)
cd server
php artisan test

# Pengujian Frontend HTTP Client (2 test, 15 assertions)
cd client
php artisan test
```
