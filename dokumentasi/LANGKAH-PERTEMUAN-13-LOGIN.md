# KursusKu Pertemuan 13 - Tambahan Halaman Login (UAS Project Akhir)

Project lama tetap dipakai (kursusku-laravel). Tidak membuat Laravel baru.
Tabel `users` bawaan Laravel diperluas, tidak dibuat ulang.

## Isi paket

| File | Fungsi |
|---|---|
| database/migrations/2026_11_26_000001_add_auth_columns_to_users_table.php | Tambah kolom username, role, status, phone, jabatan, instansi, last_login_at |
| database/seeders/AdminUserSeeder.php | Akun admin (password di-hash bcrypt) |
| app/Http/Controllers/AuthController.php | Login, daftar, logout, lupa & reset password |
| app/Http/Controllers/ProfileController.php | Profil Saya, ubah data, ganti password |
| routes/auth-p13.php | Semua route auth |
| resources/views/partials/auth-menu.blade.php | Item menu Login / Logout untuk navbar |
| resources/views/partials/auth-extras.blade.php | Pesan flash, gaya kartu, tombol Lihat password |
| patch-project.php | Menyambungkan otomatis ke routes/web.php dan layouts/app.blade.php |
| resources/views/auth/*.blade.php | login, register, forgot-password, reset-password |
| resources/views/profile/show.blade.php | Halaman Profil Saya |
| INSTALL-OTOMATIS.bat | Menyalin semua file ke project |

## Pemetaan ke syarat UAS

| Syarat | Dipenuhi oleh |
|---|---|
| User dan password hash | `Hash::make()` di seeder, register, reset, ganti password |
| Fitur hiding password | Tombol Lihat/Sembunyi pada semua kolom password |
| Remember password | Checkbox "Ingat saya" -> `Auth::attempt(..., remember)` |
| Forgot password | /lupa-password -> tautan reset -> /reset-password/{token} |
| Halaman profil / dashboard setelah login | /profil (redirect setelah login) |
| Tombol logout / login | Navbar layouts.app: Login/Daftar untuk tamu, dropdown Logout untuk user |
| Tabel user/admin di phpMyAdmin | Tabel `users`, ada akun admin dari seeder |
| Semua navigasi tetap bisa diakses | Navbar memuat Beranda, Pendaftaran, Course, Enrollment |

## Langkah

**Otomatis:** klik dua kali `INSTALL-OTOMATIS.bat`. Skrip menyalin file, menyambungkan route dan navbar,
mengatur `.env`, migrate, seed admin, clear cache, dan `npm run build`. Langkah manual di bawah hanya cadangan.

1. Ekstrak zip, jalankan `INSTALL-OTOMATIS.bat`. Jika folder project Anda bukan
   `C:\laragon\www\kursusku-laravel`, ubah baris `TARGET` di dalam file bat dulu.
   Bat lalu menjalankan `patch-project.php` (butuh `php` di PATH, ada di terminal Laragon) yang:
   menambah `require __DIR__.'/auth-p13.php';` di `routes/web.php`, dan memasang
   `@include('partials.auth-menu')` di dalam `<ul>` navbar `layouts/app.blade.php`.
   File yang diubah dibackup sebagai `*.bak-p13`. Jika hasilnya `[MANUAL]`, tambahkan
   include itu sendiri ke navbar.
2. Buka `.env`, pastikan:
   ```
   MAIL_MAILER=log
   ```
   Email reset tidak benar-benar terkirim; tautannya ditulis ke `storage/logs/laravel.log`.
3. Di folder project (terminal Laragon):
   ```
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   php artisan optimize:clear
   ```
4. Buka http://kursusku-laravel.test/login
   Akun admin: username `admin` atau email `admin@kursusku.test`, password `Admin#12345`.
5. Cek phpMyAdmin: database project -> tabel `users`. Kolom `password` harus
   berawalan `$2y$` (hash), bukan teks biasa. Ambil screenshot untuk bukti.

## Catatan penyesuaian

- View login memakai `layouts.app` project Anda dan section `title` / `content`
  (sama seperti home.blade.php). Pastikan layout memuat `@yield('content')`.
- Menu Login/Logout dan dropdown membutuhkan Bootstrap JS (sudah di resources/js/app.js).
  Jalankan `npm run build` (atau `npm run dev`) bila tampilan belum berubah.
- Jika layout Anda juga menampilkan pesan `session('success')`, pesan bisa muncul dua kali;
  hapus blok flash di `partials/auth-extras.blade.php`.
- Halaman Course/Enrollment sengaja tetap publik agar semua navigasi bisa diakses (syarat UAS).
  Untuk mewajibkan login, bungkus route-nya di routes/web.php dengan
  `Route::middleware('auth')->group(function () { ... });`
- Jika project sudah punya `AuthController`, `ProfileController`, atau route `login`/`logout`,
  jangan timpa: cek dulu agar tidak bentrok.
- Login dibatasi 5 percobaan gagal per menit (rate limit).

## Pengumpulan

1. Screenshot: halaman login, profil setelah login, phpMyAdmin tabel users
   (kolom password ter-hash), tombol logout, halaman lupa password.
2. Simpan di folder `evidence/UAS` di repo.
3. Push ke GitHub sebelum 27 November 2026 pukul 23.59.
   ```
   git add .
   git commit -m "UAS: halaman login, profil, forgot password"
   git push
   ```
