@echo off
REM ============================================================
REM  PASANG UAS PROJECT AKHIR 15 - KursusKu
REM  Jalankan SETELAH isi paket zip ditimpa ke folder project.
REM  Letakkan file ini di folder project (sejajar dengan artisan),
REM  lalu klik dua kali. Tidak menjalankan patch-project.php.
REM ============================================================
cd /d "%~dp0"

if not exist artisan (
  echo Folder ini bukan project Laravel. Dibatalkan.
  pause
  exit /b 1
)

echo [1/5] Migrasi database (kolom foto participant)...
php artisan migrate --force || goto :gagal

echo [2/5] Membuat akun admin dan operator...
php artisan db:seed --class=AdminUserSeeder --force || goto :gagal

echo [3/5] Membersihkan cache...
php artisan optimize:clear

echo [4/5] Menyusun ulang autoload...
call composer dump-autoload

echo [5/5] Build CSS/JS (Vite)...
call npm install
call npm run build

echo.
echo SELESAI. Buka http://kursusku.test (atau jalankan: php artisan serve)
echo   Admin    : admin    / Admin#12345
echo   Operator : operator / Operator#12345
pause
exit /b 0

:gagal
echo.
echo Ada langkah yang gagal. Baca pesan merah di atas, lalu lihat bagian Pemecahan Masalah di panduan.
pause
exit /b 1
