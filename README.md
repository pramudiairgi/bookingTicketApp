# Test Case Backend Intern CAN Creative

**PO CAN Travel** adalah platform pemesanan tiket bus yang efisien dan user-friendly. Ini memungkinkan pengguna untuk mencari, memilih, dan memesan tiket bus dengan cepat.

🚀 Fitur Utama

- **Autentikasi Keamanan:** Register dan Login menggunakan Laravel Sanctum (Token-based).

- **Manajemen Lokasi:** Daftar kota asal dan tujuan yang terorganisir.

- **Pencarian Jadwal:** Filter jadwal bus berdasarkan lokasi asal dan tujuan.

- **Sistem Pemesanan (Order):**
    - Validasi otomatis ketersediaan kursi.
    - Kalkulasi otomatis total harga di sisi server.
    - Pengurangan stok kursi secara otomatis (Atomic Update).

- **Riwayat Perjalanan:** User dapat melihat riwayat pemesanan pribadi lengkap dengan detail rute (Eager Loading).

## 🛠️ Tech Stack

- **Framework:** Laravel 10
- **Database:** MySQL
- **Authentication:** Laravel Sanctum
- **ORM:** Eloquent

## 📊 Rancangan Database (ERD)

Sistem ini memiliki relasi antar tabel sebagai berikut:

- **Users**: Menyimpan data pengguna (Customer/Admin).
- **Locations**: Master data kota asal dan tujuan.
- **Trips**: Data jadwal bus (Relasi: `origin_id` & `destination_id` ke tabel Locations).
- **Orders**: Transaksi pemesanan (Relasi: `user_id` ke Users & `trip_id` ke Trips).

## 🚀 Cara Instalasi

1. **Clone & Install:**
   git clone https://github.com/pramudiairgi/CanTravel-App.git
   cd CanTravel-App
   composer install
2. **Konfigurasi Database:**

- Salin .env.example ke .env.
- Atur DB_DATABASE, DB_USERNAME, dan DB_PASSWORD.
- Jalankan php artisan key:generate.

3. **Migrasi & Seed Data:**

- php artisan migrate:fresh --seed

- php artisan serve

## 📍 Daftar API Endpoints

## 🔐 Autentikasi (Public)

POST /api/register : Pendaftaran akun.

POST /api/login : Login untuk mendapatkan Token.

## 🚌 Perjalanan & Lokasi (Public/Private)

GET /api/locations : Daftar kota.

GET /api/trips?origin_id=1&destination_id=2 : Cari jadwal bus.

POST /api/locations : Tambah kota baru (Auth required).

PUT /api/locations/{id} : Update kota (Auth required).

DELETE /api/locations/{id} : Hapus kota (Auth required).

## 🎟️ Pemesanan (Private - Auth Required)

POST /api/orders : Pesan tiket bus.

GET /api/orders : Riwayat tiket milik user login.

## 📸 Dokumentasi Hasil

![ERD](screenshots/ERD.png)
![Register Success](screenshots/1_register.png)
![Login Success](screenshots/2_login.png)
![Order Process](screenshots/3_order.png)
![Order History](screenshots/4_ticket.png)
![Filter Trip](screenshots/5_viewTrip.png)
