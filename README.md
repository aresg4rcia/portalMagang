# InternHub (Portal Magang Kampus)

**InternHub** adalah aplikasi web Portal Magang Kampus berbasis Laravel yang mempertemukan mahasiswa, perusahaan mitra, dan admin kampus dalam satu sistem terpusat.

### Permasalahan yang Diselesaikan
- **Bagi Mahasiswa**: Informasi lowongan magang sebelumnya tersebar di berbagai grup/media sehingga sulit dicari, dan proses pengiriman serta pemantauan status lamaran tidak terkelola dengan rapi.
- **Bagi Perusahaan**: Perusahaan mitra kesulitan menyaring pelamar, mengunduh berkas CV secara terstruktur, dan memantau kuota penerimaan magang.

---

## Fitur Utama

- **Autentikasi & Multi-Role**: Login, registrasi (pilihan peran `mahasiswa` atau `perusahaan`), dan logout dengan proteksi CSRF untuk 3 role (`admin`, `perusahaan`, `mahasiswa`).
- **CRUD Kategori Magang** *(Khusus Admin)*: Mengelola kategori bidang magang dengan validasi unik dan pencegahan penghapusan jika kategori masih digunakan oleh lowongan.
- **CRUD Profil Perusahaan**: Admin mengelola seluruh perusahaan; user role `perusahaan` hanya dapat membuat satu profil perusahaan dan mengelola miliknya sendiri.
- **CRUD Lowongan Magang**: Perusahaan dan admin dapat mengelola lowongan; mahasiswa dapat mencari lowongan berdasarkan judul serta memfilter berdasarkan kategori pada lowongan berstatus `open`.
- **CRUD Lamaran & Upload CV**:
  - Mahasiswa dapat melamar langsung dari halaman detail lowongan dengan mengunggah CV berformat **PDF (maksimal 2 MB)** yang disimpan secara **privat** di disk `local`.
  - Pencegahan lamaran ganda pada lowongan yang sama (`unique(internship_id, user_id)`), serta penolakan otomatis jika lowongan berstatus `closed` atau melewati `deadline`.
  - Unduh CV secara aman melalui controller (`Storage::download`) yang hanya dapat diakses oleh mahasiswa pemilik, perusahaan pemilik lowongan, dan admin.
  - Alur status lamaran (`dikirim` → `diproses` → `diterima` / `ditolak`) disertai pengecekan kuota lowongan sebelum menerima pelamar.
- **Otorisasi & Validasi**: Pembatasan akses menggunakan middleware `role` dan Laravel Policy (`CompanyPolicy`, `InternshipPolicy`, `ApplicationPolicy`), serta validasi form di sisi server.
- **Dashboard Admin**: Menampilkan ringkasan statistik jumlah user, perusahaan, lowongan, lamaran, dan daftar 5 lamaran terbaru.

---

## Teknologi yang Digunakan

- **Framework**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL (juga kompatibel dengan PostgreSQL/Supabase)
- **Frontend & UI**: Laravel UI (Bootstrap 5), Blade Template, Vite
- **ORM**: Eloquent ORM

---

## Struktur Database & Relasi Singkat

| Tabel | Keterangan & Relasi |
|---|---|
| `users` | Menyimpan data pengguna dan `role` (`admin`, `perusahaan`, `mahasiswa`). `hasOne` `Company`, `hasMany` `Application`. |
| `categories` | Menyimpan kategori bidang magang (`name` unik). `hasMany` `Internship`. |
| `companies` | Profil perusahaan mitra (`user_id` FK ke `users`). `belongsTo` `User`, `hasMany` `Internship`. |
| `internships` | Daftar lowongan magang (`company_id`, `category_id`, `quota`, `deadline`, `status`). `belongsTo` `Company` & `Category`, `hasMany` `Application`. |
| `applications` | Data lamaran mahasiswa (`internship_id`, `user_id`, `cv_path`, `cover_letter`, `status`) dengan `unique(internship_id, user_id)`. `belongsTo` `Internship` & `User`. |

---

## Cara Menjalankan di Lokal

### Prasyarat
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/aresg4rcia/portalMagang.git
   cd portalMagang
   ```

2. **Install dependency PHP dan JavaScript, lalu build aset**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file environment dan buat application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Buat database MySQL**
   Buat database baru bernama `portal_magang` di MySQL lokal Anda (misalnya melalui phpMyAdmin, DBeaver, atau CLI MySQL).

5. **Atur konfigurasi `DB_*` di `.env`**
   Sesuaikan kredensial MySQL Anda di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portal_magang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Demo

Data akun berikut otomatis tersedia setelah menjalankan `php artisan migrate --seed` (semua menggunakan password `password`):

| Role | Nama | Email | Password |
|---|---|---|---|
| Admin | Admin InternHub | `admin@internhub.test` | `password` |
| Perusahaan | HR Nusantara Tech | `hr@nusantaratech.test` | `password` |
| Perusahaan | HR Kreatif Studio | `hr@kreatifstudio.test` | `password` |
| Mahasiswa | Budi Santoso | `budi@student.test` | `password` |
| Mahasiswa | Siti Aminah | `siti@student.test` | `password` |
| Mahasiswa | Andi Pratama | `andi@student.test` | `password` |

---

## Anggota Kelompok

- Nama Lengkap - NIM
- Nama Lengkap - NIM
- Nama Lengkap - NIM
