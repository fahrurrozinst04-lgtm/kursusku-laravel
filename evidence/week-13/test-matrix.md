# Test Matrix — Pertemuan 13 (Course Discovery)

> **Catatan Integritas Akademik:** Isi kolom **Actual** dan **Status** (`Pass` / `Fail`) hanya setelah pengujian benar-benar dijalankan di browser lokal Anda.

## A. 5 Skenario Wajib (Server-Side GET & Query State)

| No | Skenario | Input / Langkah Uji | Expected Result | Actual (Isi Setelah Uji) | Status |
| --- | --- | --- | --- | --- | --- |
| 1 | **0 hasil (Empty state)** | Ketik `tidak-ada-xyz-999` pada pencarian lalu klik Cari | Tabel menampilkan pesan *"Tidak ada kursus yang sesuai pencarian/filter."* tanpa error 500 | | |
| 2 | **1 hasil spesifik** | Ketik kode unik `LRV-101` lalu klik Cari | Tepat 1 record kursus (`LRV-101 — Laravel Dasar`) tampil | | |
| 3 | **Lebih dari 10 hasil (Pagination)** | Kosongkan pencarian, pilih `Semua status` atau `Open` (>10 data) | Halaman 1 menampilkan maksimal 10 record dan link pagination muncul di bawah tabel | | |
| 4 | **Keyword dengan spasi** | Ketik `Web Modern` lalu klik Cari | Keyword terbaca utuh (`?q=Web+Modern`) dan menampilkan kursus yang mengandung frasa tersebut | | |
| 5 | **Filter + Page 2 (`withQueryString`)** | Pilih status `Open` (atau `q=web` + `status=open`), lalu klik halaman `2` | URL menjadi `?status=open&page=2` (parameter `q`/`status` tidak hilang) dan data page 2 tetap sesuai filter | | |

## B. Pengujian Fallback Non-JS & Progressive Enhancement Ajax

| No | Aspek Uji | Langkah Uji | Expected Result | Actual (Isi Setelah Uji) | Status |
| --- | --- | --- | --- | --- | --- |
| 6 | **Fallback Non-JavaScript** | Matikan JavaScript di DevTools, lalu lakukan pencarian `web`, filter `Open`, dan klik Page 2 | Seluruh fitur pencarian, filter, dan pagination tetap berfungsi normal via HTTP GET reload | | |
| 7 | **Ajax Debounce 300 ms** | Aktifkan JS, buka DevTools Network (Fetch/XHR), ketik cepat kata `laravel` | Request XHR dengan `partial=1` hanya terkirim setelah jeda ~300 ms berhenti mengetik | | |
| 8 | **Ajax Filter & Pagination** | Ubah dropdown status ke `Open`, lalu klik Page 2 pada pagination | Blok `#course-results` diperbarui tanpa full-page reload (status HTTP 200) | | |
