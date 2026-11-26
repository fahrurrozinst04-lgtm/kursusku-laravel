# KursusKu – Fitur Login (UAS Project Akhir)

## Fitur yang sudah tersedia
- Halaman login (username / email + password)
- Password di-hash (bcrypt)
- Tombol hide/show password
- Remember me (Ingat saya)
- Lupa password + reset password
- Halaman Profil Saya setelah login
- Tombol Login / Logout di navbar
- Navigasi (Beranda, Kursus, Pendaftaran, Laporan) tetap bisa diakses

## Cara menjalankan

1. Extract ZIP ini, lalu di folder project jalankan:

```bash
composer install
cp .env.example .env   # jika .env belum ada
php artisan key:generate
```

2. Buat database di phpMyAdmin: `kursusku-laravel`

3. Sesuaikan `.env` (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

4. Migrasi + seed:

```bash
php artisan migrate
php artisan db:seed
```

5. Jalankan server:

```bash
php artisan serve
```

## Akun admin default
- Username : admin
- Password : Admin#12345
- Email    : admin@kursusku.test

## Route penting
- /login              → Login
- /daftar             → Register
- /lupa-password      → Lupa password
- /profil             → Profil saya (harus login)
- POST /logout        → Logout

## File yang diubah / penting untuk auth
- bootstrap/app.php                          (load route auth)
- routes/auth-p13.php                        (route login dll)
- app/Http/Controllers/AuthController.php
- app/Http/Controllers/ProfileController.php
- app/Models/User.php
- resources/views/auth/*
- resources/views/partials/navbar.blade.php  (menu Login/Logout)
- resources/views/partials/auth-menu.blade.php
- resources/views/profile/show.blade.php
- database/migrations/2026_11_26_000001_add_auth_columns_to_users_table.php
- database/seeders/AdminUserSeeder.php
