**Bahasa Indonesia** · [English](README.en.md)

# Auth Demo - Laravel 12 Authentication & RBAC

Proyek tugas mata kuliah Pemrograman Web yang mengimplementasikan sistem autentikasi berbasis Laravel 12 dengan Laravel Breeze, dilengkapi fitur Role-Based Access Control (RBAC).

---

## Tentang Proyek

Proyek ini dibangun di atas Laravel Breeze (Blade Stack) sebagai fondasi autentikasi, kemudian dikembangkan lebih lanjut untuk memenuhi 3 tugas mandiri:

- **Tugas 1** — Menambahkan field `no_hp` pada form registrasi dan menampilkannya di halaman dashboard setelah login.
- **Tugas 2** — Menambahkan kemampuan edit field `no_hp` melalui halaman profil pengguna.
- **Tugas 3** — Implementasi Role-Based Access Control (RBAC): pengguna dapat mendaftar sebagai `user` atau `admin`. Role admin mendapat akses ke halaman `/admin` yang menampilkan daftar seluruh pengguna terdaftar. Pengguna biasa yang mencoba mengakses halaman tersebut akan di-redirect ke dashboard.

---

## Teknologi yang Digunakan

- PHP 8.2+
- Laravel 12
- Laravel Breeze (Blade Stack)
- MySQL
- Tailwind CSS
- Vite

---

## Prasyarat

Pastikan perangkat sudah terinstall:

- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP / MySQL Server

---

## Cara Menjalankan Proyek

### 1. Clone Repository

```bash
git clone https://github.com/alfarisauliarahman/auth-demo.git
cd auth-demo
```

### 2. Install Dependencies

```bash
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Kemudian generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buka XAMPP dan aktifkan MySQL. Buat database baru bernama `auth_demo` di phpMyAdmin (`http://localhost/phpmyadmin`).

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_demo
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 6. Isi Data Awal (Seeder)

Jalankan seeder untuk membuat akun admin dan user bawaan:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Akun yang tersedia setelah seeder dijalankan:

| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@gmail.com    | password |
| User  | alfaris@gmail.com  | password |

### 7. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi melalui browser di: `http://127.0.0.1:8000`

---

## Alur Pengujian Fitur

### Tugas 1 & 2 — Field No. HP

1. Buka `http://127.0.0.1:8000/register`.
2. Isi form registrasi termasuk kolom **No. HP**, pilih role **User** pada dropdown **Daftar Sebagai**.
3. Setelah berhasil daftar, field No. HP akan tampil di halaman dashboard.
4. Buka halaman **Profile** dan ubah nilai No. HP, klik **Save** untuk menyimpan perubahan.

### Tugas 3 — Role-Based Access Control

1. Login menggunakan akun admin (`admin@gmail.com` / `password`).
2. Di dashboard, klik tombol **Halaman Admin** untuk mengakses `/admin`.
3. Halaman admin menampilkan tabel daftar seluruh pengguna yang terdaftar.
4. Logout, lalu login sebagai user biasa (`alfaris@gmail.com` / `password`).
5. Coba akses langsung `http://127.0.0.1:8000/admin` — pengguna akan di-redirect ke dashboard karena tidak punya izin.

---

## Struktur Modifikasi Utama

| File / Folder | Keterangan |
|---|---|
| `database/migrations/` | Migrasi tambahan untuk kolom `no_hp` dan `role` |
| `database/seeders/AdminUserSeeder.php` | Seeder akun admin dan user default |
| `app/Http/Middleware/IsAdmin.php` | Middleware penjaga route `/admin` |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Modifikasi registrasi untuk menerima `no_hp` dan `role` |
| `app/Http/Controllers/AdminController.php` | Controller halaman admin |
| `resources/views/dashboard.blade.php` | Tampilan dashboard dengan info `no_hp` dan akses admin |
| `resources/views/admin/index.blade.php` | Halaman daftar pengguna khusus admin |
