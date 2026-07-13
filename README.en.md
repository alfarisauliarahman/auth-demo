[Bahasa Indonesia](README.md) · **English**

# Auth Demo - Laravel 12 Authentication & RBAC

A Web Programming course project that implements a Laravel 12 authentication system with Laravel Breeze, featuring Role-Based Access Control (RBAC).

---

## About the Project

This project is built on top of Laravel Breeze (Blade Stack) as the authentication foundation, then extended to fulfill 3 individual assignments:

- **Assignment 1** — Adding a `no_hp` (phone number) field to the registration form and displaying it on the dashboard after login.
- **Assignment 2** — Adding the ability to edit the `no_hp` field through the user profile page.
- **Assignment 3** — Implementing Role-Based Access Control (RBAC): users can register as a `user` or an `admin`. The admin role gets access to the `/admin` page, which displays a list of all registered users. Regular users who try to access that page are redirected to the dashboard.

---

## Technologies Used

- PHP 8.2+
- Laravel 12
- Laravel Breeze (Blade Stack)
- MySQL
- Tailwind CSS
- Vite

---

## Prerequisites

Make sure the following are installed on your machine:

- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP / MySQL Server

---

## How to Run the Project

### 1. Clone the Repository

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

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Then generate the application key:

```bash
php artisan key:generate
```

### 4. Database Configuration

Open XAMPP and start MySQL. Create a new database named `auth_demo` in phpMyAdmin (`http://localhost/phpmyadmin`).

Adjust the database configuration in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_demo
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Seed Initial Data (Seeder)

Run the seeder to create the default admin and user accounts:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Accounts available after running the seeder:

| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@gmail.com    | password |
| User  | alfaris@gmail.com  | password |

### 7. Run the Server

```bash
php artisan serve
```

Access the application in your browser at: `http://127.0.0.1:8000`

---

## Feature Testing Flow

### Assignment 1 & 2 — Phone Number Field

1. Open `http://127.0.0.1:8000/register`.
2. Fill in the registration form including the **No. HP** (phone number) field, and select the **User** role in the **Register As** dropdown.
3. After registering successfully, the phone number field will appear on the dashboard.
4. Open the **Profile** page and change the phone number value, then click **Save** to store the changes.

### Assignment 3 — Role-Based Access Control

1. Log in using the admin account (`admin@gmail.com` / `password`).
2. On the dashboard, click the **Admin Page** button to access `/admin`.
3. The admin page displays a table listing all registered users.
4. Log out, then log in as a regular user (`alfaris@gmail.com` / `password`).
5. Try to access `http://127.0.0.1:8000/admin` directly — the user will be redirected to the dashboard because they do not have permission.

---

## Main Modifications Structure

| File / Folder | Description |
|---|---|
| `database/migrations/` | Additional migrations for the `no_hp` and `role` columns |
| `database/seeders/AdminUserSeeder.php` | Seeder for the default admin and user accounts |
| `app/Http/Middleware/IsAdmin.php` | Middleware guarding the `/admin` route |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Registration modification to accept `no_hp` and `role` |
| `app/Http/Controllers/AdminController.php` | Admin page controller |
| `resources/views/dashboard.blade.php` | Dashboard view with `no_hp` info and admin access |
| `resources/views/admin/index.blade.php` | Admin-only user list page |
