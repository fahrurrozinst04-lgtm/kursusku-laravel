@echo off
setlocal
REM ============================================================
REM  INSTALL OTOMATIS - Login KursusKu (UAS Project Akhir)
REM  Klik dua kali file ini. Tidak perlu mengetik perintah lain.
REM ============================================================
set "SRC=%~dp0"
set "TARGET=C:\laragon\www\kursusku-laravel"

if not exist "%TARGET%\artisan" (
  echo Project tidak ditemukan di %TARGET%
  set /p TARGET=Ketik lokasi folder project Laravel Anda, lalu Enter: 
)
if not exist "%TARGET%\artisan" (
  echo Folder itu bukan project Laravel. Dibatalkan.
  pause
  exit /b 1
)

echo.
echo [1/6] Menyalin file...
xcopy /E /I /Y "%SRC%app" "%TARGET%\app" >nul
xcopy /E /I /Y "%SRC%resources" "%TARGET%\resources" >nul
xcopy /E /I /Y "%SRC%database" "%TARGET%\database" >nul
copy /Y "%SRC%routes\auth-p13.php" "%TARGET%\routes\auth-p13.php" >nul
copy /Y "%SRC%patch-project.php" "%TARGET%\patch-project.php" >nul

cd /d "%TARGET%"

echo [2/6] Menyambungkan route, navbar, dan .env...
php patch-project.php
del patch-project.php

echo [3/6] Migrasi database...
php artisan migrate --force
if errorlevel 1 (
  echo Migrasi gagal. Pastikan MySQL di Laragon sudah Start dan .env benar.
  pause
  exit /b 1
)

echo [4/6] Membuat akun admin...
php artisan db:seed --class=AdminUserSeeder --force

echo [5/6] Membersihkan cache...
php artisan optimize:clear

echo [6/6] Build aset (npm run build)...
call npm run build

echo.
echo ============================================================
echo  SELESAI. Buka http://kursusku-laravel.test/login
echo  Username: admin   Password: Admin#12345
echo  Cek phpMyAdmin: tabel users, kolom password harus berawalan $2y$
echo ============================================================
pause
