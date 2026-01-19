# 📚 Bookshelf Apps - Personal Reading Tracker

![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Filament 3](https://img.shields.io/badge/Filament-3.x-F28C3C?style=for-the-badge&logo=filament&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![PHP 8.2](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)

**Bookshelf Apps** adalah aplikasi manajemen koleksi buku pribadi yang dirancang untuk membantu pengguna melacak aktivitas membaca, menetapkan target tahunan, dan menganalisis kebiasaan membaca melalui statistik yang mendalam.

Dibangun dengan **Laravel 12** dan **FilamentPHP**, aplikasi ini menawarkan antarmuka admin yang modern, cepat, dan mudah digunakan.

---

## ✨ Fitur Utama

### 📖 Manajemen Buku
- **Pencatatan Detail:** Simpan informasi lengkap buku (Judul, Penulis, ISBN, Total Halaman, Tahun Terbit).
- **Pelacakan Status:** Kelola status bacaan (*Want to Read*, *Reading*, *Completed*).
- **Rating & Ulasan:** Berikan penilaian bintang (1-5) untuk setiap buku.
- **Timeline:** Catat tanggal mulai dan selesai membaca.
- **Kategorisasi:** Kelompokkan buku berdasarkan kategori/genre.

### 🎯 Target Bacaan (Reading Goals)
- **Target Tahunan:** Tetapkan target jumlah buku yang ingin dibaca per tahun.
- **Visualisasi Progres:** Pantau ketercapaian target dengan *progress bar* interaktif.
- **Sinkronisasi Otomatis:** Hitung otomatis jumlah buku yang sudah selesai dibaca.

### 📊 Statistik & Analitik
- **Dashboard Statistik:** Ringkasan total buku, total halaman, dan rata-rata rating.
- **Tren Bulanan:** Grafik penyelesaian buku per bulan.
- **Distribusi Status:** Lihat berapa banyak buku yang sedang dibaca atau belum dibaca.
- **Kategori Terpopuler:** Analisis genre buku yang paling sering dibaca.

---

## 🛠️ Teknologi yang Digunakan

- **Backend Framework:** Laravel 12.x
- **Admin Panel:** FilamentPHP 3.3
- **Frontend Assets:** Tailwind CSS 4.0 & Vite 7.0
- **Database:** MySQL
- **Additional Packages:**
  - `cviebrock/eloquent-sluggable`: Untuk pembuatan slug otomatis.
  - `pxlrbt/filament-excel`: Untuk fitur ekspor data.

---

## 🚀 Instalasi & Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal:

### 1. Clone Repositori
```bash
git clone [https://github.com/username/bookshelf-apps.git](https://github.com/username/bookshelf-apps.git)
cd bookshelf-apps

```

### 2. Jalankan Perintah Setup Otomatis

Proyek ini memiliki skrip setup di `composer.json` yang akan menginstall dependencies, menyalin file `.env`, generate key, migrasi database, dan build assets:

```bash
composer run setup

```

*Catatan: Pastikan database MySQL sudah dibuat dan dikonfigurasi di file `.env` sebelum menjalankan perintah ini, atau sesuaikan file `.env` setelahnya lalu migrate manual.*

### **Atau** Lakukan Cara Manual:

**A. Install Dependencies**

```bash
composer install
npm install

```

**B. Konfigurasi Environment**

```bash
cp .env.example .env

```

Buka file `.env` dan sesuaikan koneksi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookshelf_db
DB_USERNAME=root
DB_PASSWORD=

```

**C. Generate Key & Migrasi**

```bash
php artisan key:generate
php artisan migrate --seed

```

**D. Link Storage**
Agar gambar sampul buku muncul:

```bash
php artisan storage:link

```

**E. Build Assets**

```bash
npm run build

```

### 3. Buat Akun Admin

Karena menggunakan Filament, buat akun admin pertama Anda melalui terminal:

```bash
php artisan make:filament-user

```

Ikuti instruksi di layar untuk memasukkan Nama, Email, dan Password.

### 4. Jalankan Server

```bash
php artisan serve

```

Akses panel admin di: `http://localhost:8000/admin`

---

## 📂 Struktur Proyek Penting

* `app/Filament/Resources/BookResource.php` - Logika CRUD Buku.
* `app/Filament/Resources/ReadingGoalResource.php` - Logika Target Tahunan.
* `app/Filament/Pages/ReadingStats.php` - Halaman Statistik Bacaan.
* `app/Enums/BookStatus.php` - Enumerasi status buku (*Want to Read*, dll).

---

## 🤝 Kontribusi

Kontribusi selalu diterima! Silakan buat *Pull Request* atau laporkan masalah di halaman *Issues*.

---

## 📄 Lisensi

Proyek ini bersifat open-source di bawah lisensi [MIT License](https://opensource.org/licenses/MIT).
