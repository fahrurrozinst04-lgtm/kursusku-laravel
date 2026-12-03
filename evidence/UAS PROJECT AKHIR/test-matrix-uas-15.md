# Test Matrix — UAS Project Akhir 15 (Role Admin/Operator + Registrasi Visitor)

Akun uji: `admin / Admin#12345` dan `operator / Operator#12345`.
Isi kolom **Hasil** dengan ✔ / ✘ setelah Anda menjalankan pengujian, lalu lampirkan screenshot di folder ini.

## A. Registrasi publik Visitor (`/pendaftaran`)

| No | Pengujian | Cara uji | Hasil yang diharapkan | Hasil |
|----|-----------|----------|-----------------------|-------|
| 1 | Visitor membuka form pendaftaran | Buka `/pendaftaran` tanpa login | Berhasil tanpa login | |
| 2 | Visitor mendaftar Course open | Pilih course berstatus open, isi nama + email, Daftar | Berhasil, muncul pesan sukses | |
| 3 | Visitor mencoba Course closed | Pilih course berlabel "(ditutup)", Daftar | Ditolak, pesan "Pendaftaran course ini sudah ditutup" | |
| 4 | Email baru | Daftar dengan email yang belum ada | Participant baru dibuat (cek menu Participant) | |
| 5 | Email lama | Daftar dengan email yang sudah ada, course lain | Participant lama dipakai, tidak ada baris participant baru | |
| 6 | Course yang sama dua kali | Ulangi pendaftaran email + course yang sama | Ditolak, pesan "sudah terdaftar pada course tersebut" | |
| 7 | Upload JPG/PNG | Pilih foto .jpg / .png (≤ 2 MB) | Berhasil, foto tersimpan | |
| 8 | Upload file bukan gambar | Pilih .pdf / .txt / .exe | Ditolak oleh server, pesan "Foto harus berupa gambar" | |
| 9 | Foto Participant diganti | Login → Participant → Edit → pilih foto baru → Simpan | Foto baru tampil di daftar Participant | |
| 10 | Participant tanpa foto | Daftar tanpa memilih foto | Default avatar tampil | |
| 11 | Admin membuka data Participant | Login admin → menu Participant | Foto tampil di kolom Foto | |

Validasi server (matikan JavaScript / kosongkan field): nama kosong, email kosong, format email salah → semua ditolak dengan pesan dari server.

## B. Role Admin vs Operator

| No | Pengujian | Admin | Operator | Hasil |
|----|-----------|-------|----------|-------|
| 12 | Lihat dashboard & data operasional (`/dashboard`) | Berhasil | Berhasil | |
| 13 | Tambah / edit Course & Participant | Berhasil | Berhasil | |
| 14 | Tambah Enrollment (`/enrollments/create`) | Berhasil | Berhasil | |
| 15 | Tombol **Hapus** Course / Participant tampil | Tampil | Tidak tampil | |
| 16 | Kirim DELETE Course / Participant langsung (mis. lewat form tersembunyi / DevTools) | Berhasil | **403** | |
| 17 | Menu **Akun Staff** & buka `/staff` | Tampil, berhasil | Menu tidak ada, `/staff` → **403** | |
| 18 | Edit profil & password sendiri (`/profil`) | Berhasil | Berhasil | |
| 19 | Belum login membuka `/dashboard`, `/courses`, `/participants`, `/staff` | Dialihkan ke `/login` | Dialihkan ke `/login` | |
| 20 | Admin menonaktifkan akun operator, operator login | — | Ditolak ("akun tidak aktif") | |
