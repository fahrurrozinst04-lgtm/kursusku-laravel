# Panduan Pemasangan — UAS Project Akhir 15

**Role Admin dan Operator + Registrasi Visitor ke Course** · KursusKu (Laravel)

Paket ini adalah **paket timpa**: isinya hanya file yang berubah/baru, dengan susunan folder yang sama dengan project Anda. Cukup diekstrak ke folder project dan dipilih **Replace / Timpa**.

---

## 1. Yang Ditambahkan

| Perintah UAS | Hasil di project |
|---|---|
| Role **admin** dan **operator** | Kolom `users.role` dipakai penuh. Middleware `role` (`app/Http/Middleware/EnsureRole.php`) menjaga route; Gate `admin` menjaga tombol di tampilan. |
| Hak akses nyata di route dan aksi CRUD | Admin dan Operator: dashboard, tambah/edit Course & Participant, tambah Enrollment. **Hanya Admin**: hapus Course & Participant, kelola Akun Staff. Operator yang memaksa membuka URL itu mendapat **403**. |
| Tampilan Admin | Menu **Akun Staff**, tombol **Hapus**, kartu "Hak akses Admin" di dashboard. |
| Tampilan Operator | Tanpa menu Akun Staff dan tanpa tombol Hapus; kartu "Hak akses Operator". |
| Halaman Public Registration | `/pendaftaran`, dapat dibuka tanpa login. |
| Data form | Course, Nama (wajib), Email (wajib, format valid), No. HP (opsional), Foto (JPG/JPEG/PNG/WEBP, maks 2 MB), tombol Daftar. |
| Aturan Participant | Email baru → Participant baru. Email lama → Participant lama dipakai (nama/HP/foto lama tidak ditimpa visitor). Email dinormalkan huruf kecil. |
| Tanpa duplikasi | Participant yang sama tidak bisa mendaftar dua kali ke Course yang sama (cek di aplikasi + unique index database). |
| Validation di server | `PublicRegistrationRequest`; form memakai `novalidate` sehingga pesan terlihat berasal dari server. |
| Foto & default avatar | Kolom `participants.photo`; foto disimpan di `public/uploads/participants` (tidak perlu `storage:link`); tanpa foto → `public/images/default-avatar.svg`. |
| Admin membuka data Participant | Menu **Participant** menampilkan foto, tambah/edit (termasuk ganti foto). |

Perubahan tambahan yang perlu Anda ketahui:

- Registrasi akun mandiri (`/daftar`) **dihapus**. Akun staff hanya dibuat Admin lewat menu Akun Staff.
- Halaman **Course, Participant, Enrollment** kini hanya untuk staff yang login. Pengunjung memakai beranda dan `/pendaftaran`.
- Form Enrollment staff kini ikut memeriksa course **open**, kuota, dan duplikasi di server.
- Kuota course diperiksa: pendaftaran ditolak bila kuota penuh.
- Tampilan memakai tema hijau (navbar putih, logo "K"). CSS berubah, jadi perlu `npm run build`.

---

## 2. Persiapan

1. Hentikan server (`php artisan serve` / `npm run dev`) bila sedang berjalan.
2. **Cadangkan** project: salin folder, atau `git add . && git commit -m "backup sebelum UAS 15"`.

## 3. Pasang File (menimpa)

1. Ekstrak `kursusku-uas15-timpa.zip` ke folder sementara.
2. Salin **semua isinya** (folder `app`, `bootstrap`, `config`, `database`, `evidence`, `public`, `resources`, `routes`, file `.bat`, dan `.md`) ke folder project, misalnya `C:\laragon\www\kursusku-laravel`.
3. Saat Windows bertanya, pilih **Replace the files in the destination** (Timpa file di tujuan).
4. Hapus file lama yang sudah tidak dipakai (opsional, aman dibiarkan):
   `resources\views\auth\register.blade.php`

> Jangan menjalankan lagi `patch-project.php` atau `INSTALL-OTOMATIS.bat` dari tugas login sebelumnya. Keduanya akan menyisipkan menu login lama ke layout.

## 4. Jalankan Perintah

**Cara cepat (Windows):** klik dua kali `PASANG-UAS-15.bat` di folder project.

**Cara manual** (Terminal Laragon di folder project):

```bash
composer dump-autoload
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan optimize:clear
npm install
npm run build
```

- `migrate` menambah kolom `photo` pada tabel `participants`. Data lama aman.
- `AdminUserSeeder` membuat/memperbarui akun **admin** dan **operator**. Aman dijalankan berulang.
- Gunakan `npm run dev` (biarkan jalan) bila Anda memilih mode pengembangan; `npm run build` cukup untuk tampilan tetap.

## 5. Buka Aplikasi

Laragon: `http://kursusku.test` (atau sesuai nama folder Anda). Tanpa Laragon: `php artisan serve` lalu `http://127.0.0.1:8000`.

| Peran | Login | Password |
|---|---|---|
| Admin | `admin` | `Admin#12345` |
| Operator | `operator` | `Operator#12345` |

Login di `/login`. Ganti password lewat menu Profil Saya setelah pengujian.

## 6. Cara Menguji

Ikuti tabel di `evidence/UAS PROJECT AKHIR/test-matrix-uas-15.md` (20 butir: 11 dari perintah dosen + pengujian role). Ringkasannya:

1. **Visitor** — buka `/pendaftaran` tanpa login, daftar ke course open → sukses.
2. Pilih course berlabel *(ditutup)* → ditolak. Daftar ulang email + course yang sama → ditolak.
3. Daftar dengan email lama di course lain → Participant lama dipakai (jumlah Participant tidak bertambah).
4. Upload `.jpg/.png` → sukses; upload `.pdf` atau `.txt` → ditolak.
5. Login **admin** → menu Participant → foto tampil; Edit → pilih foto baru → foto baru tampil; participant tanpa foto → default avatar.
6. Login **operator** → tidak ada menu Akun Staff, tidak ada tombol Hapus; buka `/staff` → **403**.
7. Login **admin** → Akun Staff → tambah operator baru, nonaktifkan, ubah role.

Ambil screenshot setiap butir dan simpan di `evidence/UAS PROJECT AKHIR/`.

## 7. Unggah ke GitHub

```bash
git add .
git commit -m "UAS Project Akhir 15: Role Admin/Operator dan Registrasi Visitor"
git push origin main
```

Folder `public/uploads/participants` hanya menyimpan foto lokal dan sengaja tidak ikut ter-push (ada `.gitignore` di dalamnya). Folder itu tetap dibuat otomatis.

## 8. Pemecahan Masalah

| Gejala | Penyebab / solusi |
|---|---|
| `Target class [role] does not exist` / `Class EnsureRole not found` | `composer dump-autoload` lalu `php artisan optimize:clear`. Pastikan `bootstrap/app.php` ikut tertimpa. |
| Tampilan masih lama / tanpa tema hijau | Jalankan `npm run build` (atau `npm run dev`), lalu Ctrl+F5. |
| `Unknown column 'photo'` | `php artisan migrate` belum dijalankan. |
| Login admin/operator gagal | `php artisan db:seed --class=AdminUserSeeder`. Pastikan status akun *aktif*. |
| Akun lama (role `user`) kena 403 | Role `user` bukan staff. Ubah lewat tinker: `php artisan tinker` → `App\Models\User::where('username','NAMA')->update(['role'=>'operator']);` |
| Foto gagal diunggah padahal kecil | Cek `upload_max_filesize` dan `post_max_size` di `php.ini` (minimal 4M), restart Laragon. |
| Foto tidak tampil | Pastikan folder `public/uploads/participants` ada dan dapat ditulis; foto baru memakai nama acak sehingga tidak tertahan cache. |
| Operator ingin menghapus tapi tidak ada tombol | Memang sesuai perintah: delete hanya Admin. |
| Muncul dua menu Login | `patch-project.php` pernah dijalankan ulang. Timpa kembali `resources/views/layouts/app.blade.php`. |
