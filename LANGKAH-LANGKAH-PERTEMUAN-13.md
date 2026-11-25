# KursusKu — Pertemuan 13
## Pagination, Searching, Filter Status, Progressive Enhancement Ajax & Draft Artikel Ilmiah

Project lama tidak dibuat ulang. File di paket ini ditempel ke project `kursusku-laravel` yang sudah memiliki CRUD Course (Pertemuan 10–11) dan relasi Enrollment (Pertemuan 12).

Yang **tidak** diubah:
- Skema database & file migrasi (`courses`, `participants`, `enrollments`)
- Route resource `courses` dan endpoint `/availability/{course}`
- Validasi `StoreCourseRequest` dan `UpdateCourseRequest`

Yang **ditambahkan / diperbarui**:
- `app/Providers/AppServiceProvider.php`: mengaktifkan `Paginator::useBootstrapFive()` agar link pagination sesuai tema Bootstrap 5
- `database/seeders/CourseSeeder.php`: melengkapi data dummy menjadi 24 kursus (`open`, `closed`, `draft`) untuk pengujian pagination >10 item
- `app/Http/Controllers/CourseController.php`: menambahkan search parameter `q`, filter `status` whitelist (`open`, `closed`, `draft`), `paginate(10)->withQueryString()`, dan response partial (`partial=1`)
- `resources/views/courses/_results.blade.php`: partial view tabel hasil, empty state `@forelse/@empty`, dan pagination
- `resources/views/courses/index.blade.php`: form `GET` (tanpa `@csrf`) dengan input `q`, dropdown `status`, tombol `Cari` & `Reset`, indikator loading/error, dan `@include('courses._results')`
- `resources/js/app.js`: progressive enhancement jQuery Ajax (live search debounce `300 ms`, filter change, dan Ajax pagination)
- `app/Http/Controllers/HomeController.php` & `resources/views/home.blade.php`: dashboard count (`Total Kursus`, `Kursus Open`, `Total Participant`, `Total Enrollment`)
- `evidence/week-13/`: template `test-matrix.md`, `draft-artikel-ilmiah.md`, dan `ai-usage-log.md`

---

## Daftar File dalam Paket Ini

Salin setiap file ke folder yang sama di dalam project Laragon (`C:\laragon\www\kursusku-laravel`). Jangan menimpa `.env` atau `database.sqlite`.

```
app/Providers/AppServiceProvider.php
app/Http/Controllers/CourseController.php
app/Http/Controllers/HomeController.php
database/seeders/CourseSeeder.php
resources/views/courses/_results.blade.php
resources/views/courses/index.blade.php
resources/views/home.blade.php
resources/js/app.js
evidence/week-13/test-matrix.md
evidence/week-13/draft-artikel-ilmiah.md
evidence/week-13/ai-usage-log.md
LANGKAH-LANGKAH-PERTEMUAN-13.md
```

---

## Langkah Pemasangan & Pengujian Berurutan

### Langkah 1 — Checkpoint Awal
Masuk ke folder project di terminal Laragon / VS Code:

```bash
php artisan about
php artisan route:list --name=courses
php artisan migrate:status
```

Simpan titik aman di Git sebelum menempel file baru:

```bash
git add .
git commit -m "chore: checkpoint before course search pagination"
```

### Langkah 2 — Tempel File & Compile Aset Vite
1. Ekstrak dan salin seluruh folder dari paket ini ke root project `kursusku-laravel` (pilih *Replace/Timpa* untuk file yang sama).
2. Jalankan build Vite agar pembaruan `resources/js/app.js` terkompilasi ke `public/build/`:

```bash
npm run build
```
*(Atau biarkan `npm run dev` berjalan di terminal terpisah selama pengembangan).*

### Langkah 3 — Siapkan Minimal 21 Data Course Dummy
Jalankan `CourseSeeder` (sudah menggunakan `updateOrCreate` sehingga aman dijalankan ulang tanpa bentrok kode unik):

```bash
php artisan db:seed --class=CourseSeeder
```

Verifikasi jumlah data per status melalui Tinker:

```bash
php artisan tinker
>>> App\Models\Course::count();
>>> App\Models\Course::selectRaw('status, count(*) as total')->groupBy('status')->get();
```

### Langkah 4 — Uji Baseline Server-Side (Non-JavaScript)
1. Buka DevTools browser (`F12`) -> `Ctrl+Shift+P` -> ketik `Disable JavaScript` -> tekan Enter.
2. Buka `/courses`:
   - Pastikan tampil maksimal **10** data per halaman dan muncul navigasi halaman 1, 2, 3.
3. Cari keyword `web` dan pilih status `Open`, lalu klik **Cari**:
   - URL berubah menjadi `/courses?q=web&status=open`.
4. Klik **Page 2**:
   - URL menjadi `/courses?q=web&status=open&page=2` (parameter `q` dan `status` tetap terjaga karena `withQueryString()`).
5. Cari keyword `tidak-ada-xyz-999`:
   - Muncul pesan empty state *"Tidak ada kursus yang sesuai pencarian/filter."* tanpa error.
6. Aktifkan kembali JavaScript (`Enable JavaScript` di DevTools) lalu reload halaman.

### Langkah 5 — Uji Progressive Enhancement (jQuery Ajax)
1. Buka `/courses` dengan JavaScript aktif dan buka tab **Network** (`Fetch/XHR`) di DevTools.
2. Ketik `laravel` di kolom pencarian:
   - Request dikirim setelah jeda **300 ms** dengan parameter `?q=laravel&partial=1` dan hanya blok `#course-results` yang diperbarui tanpa full-page reload.
3. Ubah dropdown status ke `Open`:
   - Hasil langsung diperbarui via Ajax.
4. Klik link **Page 2** di pagination:
   - Request dikirim dengan `partial=1` tanpa reload penuh, dan URL di address bar tetap sinkron.

### Langkah 6 — Lengkapi Evidence & Commit Akhir
1. Isi kolom `Actual` dan `Status` pada `evidence/week-13/test-matrix.md` berdasarkan pengujian nyata.
2. Simpan screenshot pengujian di `evidence/week-13/`.
3. Lengkapi `evidence/week-13/draft-artikel-ilmiah.md` berdasarkan hasil pengujian aktual.
4. Commit hasil akhir:

```bash
git add .
git commit -m "feat: add course search, status filter, pagination, and ajax progressive enhancement"
```
