# 📚 E-Perpus — Sistem Perpustakaan Digital POLIJE PSDKU Sidoarjo

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Vite-7-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 7">
</p>

Sistem manajemen perpustakaan berbasis web untuk **Politeknik Negeri Jember (POLIJE) PSDKU Sidoarjo**. Aplikasi ini memungkinkan mahasiswa untuk mencari dan meminjam buku secara online, serta menyediakan panel admin untuk mengelola koleksi buku dan memantau transaksi peminjaman.

---

## ✨ Fitur

### 👤 Mahasiswa (User)
- 🔍 **Pencarian & Filter Buku** — Cari berdasarkan judul, pengarang, atau kategori
- 📖 **Detail Buku** — Lihat informasi lengkap buku termasuk ketersediaan stok
- 📋 **Peminjaman Buku** — Pinjam buku secara online dengan deadline otomatis
- 📜 **Riwayat Peminjaman** — Lacak status peminjaman (dipinjam / dikembalikan / terlambat)
- 🔄 **Sorting** — Urutkan buku berdasarkan judul, stok, terbaru, atau terlama

### 🛡️ Admin
- 📊 **Dashboard** — Statistik perpustakaan dengan visualisasi Chart.js
- 📚 **CRUD Buku** — Tambah, edit, hapus, dan kelola koleksi buku (termasuk upload cover)
- 📄 **Laporan Peminjaman** — Monitor seluruh transaksi peminjaman
- ✅ **Pengembalian Buku** — Proses pengembalian buku oleh mahasiswa
- 🔔 **Sistem Notifikasi** — Pantau buku yang mendekati/melewati deadline
- 🌙 **Dark Mode** — Toggle tema gelap/terang

### 🌐 Publik
- 🏠 **Homepage** — Halaman utama dengan katalog buku dan pencarian
- 📱 **Responsive Design** — Tampilan optimal di desktop, tablet, dan mobile

---

## 🛠️ Tech Stack

| Komponen | Teknologi |
|---|---|
| **Framework** | Laravel 12 |
| **Bahasa** | PHP 8.2+ |
| **Frontend** | Blade Templates + Tailwind CSS 4 |
| **Build Tool** | Vite 7 |
| **Database** | MySQL |
| **Autentikasi** | Laravel Auth (role-based: admin & user) |
| **Visualisasi** | Chart.js (dashboard admin) |

---

## 📁 Struktur Proyek

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php      # CRUD buku, dashboard, laporan
│   │   │   ├── AuthController.php       # Login & logout
│   │   │   ├── BukuController.php       # Katalog & detail buku
│   │   │   └── TransaksiController.php  # Peminjaman & riwayat
│   │   └── Middleware/                  # Role-based access control
│   └── Models/
│       ├── Buku.php                     # Model buku + scope filter/sort
│       ├── TransaksiPeminjaman.php      # Model transaksi + cek deadline
│       └── User.php                     # Model user + role check
├── database/
│   ├── migrations/                      # Skema tabel database
│   └── seeders/
│       └── DatabaseSeeder.php           # Data awal (akun + buku contoh)
├── resources/views/
│   ├── admin/                           # Halaman admin (dashboard, CRUD, laporan)
│   ├── auth/                            # Halaman login
│   ├── buku/                            # Halaman detail buku
│   ├── layouts/                         # Layout utama (app & admin)
│   ├── user/                            # Halaman riwayat peminjaman
│   └── home.blade.php                   # Homepage
└── routes/
    └── web.php                          # Definisi semua rute aplikasi
```

---

## 🚀 Instalasi & Setup

### Prasyarat

Pastikan sudah terinstall di komputer Anda:

- **PHP** ≥ 8.2
- **Composer** (package manager PHP)
- **Node.js** ≥ 18 & **NPM**
- **MySQL** (server database)

> 💡 **Tip:** Gunakan [Laragon](https://laragon.org/) untuk Windows — sudah include PHP, MySQL, Composer, dan Node.js.

### Langkah-Langkah

```bash
# 1. Clone repository
git clone https://github.com/USERNAME/perpustakaan-polije.git
cd perpustakaan-polije

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Buat database MySQL
#    Buka phpMyAdmin atau MySQL CLI, lalu buat database:
#    CREATE DATABASE perpustakaan_polije_psdku_sidoarjo;

# 6. Sesuaikan konfigurasi database di file .env
#    DB_DATABASE=perpustakaan_polije_psdku_sidoarjo
#    DB_USERNAME=root
#    DB_PASSWORD=

# 7. Jalankan migrasi database
php artisan migrate

# 8. Jalankan seeder (data awal + akun)
php artisan db:seed

# 9. Install dependensi JavaScript
npm install

# 10. Build aset frontend
npm run build

# 11. Jalankan server
php artisan serve
```

Atau gunakan **shortcut** yang sudah disediakan:

```bash
composer run setup     # Install semua dependensi + migrasi + build
php artisan db:seed    # Buat data awal
composer run dev       # Jalankan server + queue + vite sekaligus
```

Buka browser dan akses: **http://localhost:8000**

---

## 🔐 Akun Default

Setelah menjalankan `php artisan db:seed`, tersedia akun berikut:

| Role | NIM | Password | Akses |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Dashboard, CRUD Buku, Laporan |
| **User** | `12345678` | `user123` | Pinjam Buku, Riwayat |

> ⚠️ **Penting:** Ganti password default ini jika digunakan di lingkungan produksi!

---

## 📸 Screenshot

<!-- Tambahkan screenshot aplikasi di sini -->
<!-- ![Homepage](docs/screenshots/homepage.png) -->
<!-- ![Admin Dashboard](docs/screenshots/dashboard.png) -->

---

## 🤝 Kontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b fitur/nama-fitur`)
3. Commit perubahan (`git commit -m 'Menambahkan fitur baru'`)
4. Push ke branch (`git push origin fitur/nama-fitur`)
5. Buat Pull Request

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik **Politeknik Negeri Jember PSDKU Sidoarjo**.

Framework Laravel menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
