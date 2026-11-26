# Test Matrix Login (isi kolom Actual setelah dicoba di Laragon)

| No | Skenario | Expected | Actual |
|---|---|---|---|
| 1 | Login admin dengan username `admin` + password benar | Masuk ke /profil | Belum diuji |
| 2 | Login dengan email `admin@kursusku.test` | Masuk ke /profil | Belum diuji |
| 3 | Password salah | Pesan error, tetap di login | Belum diuji |
| 4 | Kolom kosong | Pesan wajib diisi | Belum diuji |
| 5 | Klik tombol Lihat | Password tampil, label jadi Sembunyi | Belum diuji |
| 6 | Centang Ingat saya, tutup browser, buka lagi | Tetap login | Belum diuji |
| 7 | Daftar akun baru dengan password lemah | Ditolak | Belum diuji |
| 8 | Daftar akun baru valid | Akun dibuat, masuk ke /profil | Belum diuji |
| 9 | Lupa password -> buka tautan di laravel.log -> password baru | Bisa login dengan password baru | Belum diuji |
| 10 | Klik Logout | Kembali ke /login | Belum diuji |
| 11 | Buka /profil tanpa login | Diarahkan ke /login | Belum diuji |
| 12 | Cek tabel users di phpMyAdmin | Password berawalan $2y$ | Belum diuji |
| 13 | Ubah profil dan ganti password | Pesan berhasil | Belum diuji |
| 14 | Klik Beranda, Pendaftaran, Course, Enrollment | Semua terbuka | Belum diuji |
