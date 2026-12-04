# Tinkoo — Website Penjualan dan Manajemen Inventaris ATK

Aplikasi web terintegrasi untuk penjualan Alat Tulis Kantor (ATK), pengelolaan inventaris, pencatatan transaksi, dashboard analitik bisnis, serta prediksi penjualan menggunakan metode Linear Trend.

## Tech Stack
* *Backend:* Laravel 12 (PHP 8.2+)
* *Database:* MySQL (InnoDB)
* *Frontend:* Blade Template, Bootstrap 5, Chart.js
* *Arsitektur:* MVC dengan Role-Based Access Control (Middleware)

---

## Peran Pengguna & Fitur Utama

### 1. Customer
* Registrasi akun baru dan login.
* Melihat katalog produk ATK, pencarian produk, dan detail produk.
* Mengelola keranjang belanja, checkout, dan simulasi pembayaran.
* Melihat riwayat serta status pesanan (Menunggu Pembayaran, Dibayar, Diproses, Dikirim, Selesai, Dibatalkan).
* Membatalkan pesanan sebelum status diproses oleh Admin.

### 2. Admin
* Mengelola data kategori dan produk ATK (CRUD beserta foto produk).
* Mengelola pesanan masuk dan memperbarui status pengiriman.
* Mengelola inventaris stok (barang masuk, barang keluar, barang rusak, dan penyesuaian stok).
* Memantau riwayat pergerakan stok dan menerima notifikasi stok rendah.

### 3. Manager
* Memantau *Dashboard Analitik Bisnis* (total pendapatan, jumlah transaksi, rata-rata nilai transaksi, produk terlaris, grafik tren penjualan bulanan, dan grafik kontribusi kategori) dengan filter periode.
* Melihat laporan penjualan, laporan persediaan, dan pemantauan pesanan.
* Melihat *Prediksi Penjualan* periode berikutnya menggunakan rumus Linear Trend ($\hat{Y} = a + bX$) lengkap dengan grafik dan tabel perhitungan.

---

## Struktur Database (11 Tabel)

Menggunakan pendekatan Class Table Inheritance (3NF) dengan tipe data INT UNSIGNED untuk seluruh Primary Key dan Foreign Key:

* *Manajemen Pengguna:* users, customers, managers, admins
* *Katalog & Inventaris:* kategori, produk, riwayat_stok
* *Transaksi:* pesanan, detail_pesanan, pembayaran
* *Analitik:* analitik_prediksi

---

## Panduan Instalasi Lokal

### Prasyarat
* PHP >= 8.2 (XAMPP / Laragon)
* Composer
* Git
* MySQL

### Langkah Setup
1. *Clone repository dan masuk ke folder proyek:*
   bash
   git clone [https://github.com/RazanAfif/tinkoo.git](https://github.com/RazanAfif/tinkoo.git)
   cd tinkoo
   

2. *Install dependensi Laravel:*
   bash
   composer install
   

3. *Salin file konfigurasi environment dan buat application key:*
   bash
   cp .env.example .env
   php artisan key:generate
   

4. *Konfigurasi database:*
   * Nyalakan service *Apache* dan *MySQL* di XAMPP.
   * Buat database baru bernama tinkoo di phpMyAdmin (http://localhost/phpmyadmin).
   * Sesuaikan pengaturan koneksi di file .env:
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tinkoo
DB_USERNAME=root
DB_PASSWORD=


5. *Jalankan migrasi database dan seeder:*
   bash
   php artisan migrate:fresh --seed
   

6. *Jalankan server pengembangan lokal:*
   bash
   php artisan serve
   
   Akses aplikasi melalui browser di *http://127.0.0.1:8000*.

---

## Akun Login Dummy (Seeder)

Semua akun bawaan hasil seeding menggunakan password *password123*:

| Role | Email | Password |
| :--- | :--- | :--- |
| *Admin* | admin@tinkoo.test | password123 |
| *Manager* | manager@tinkoo.test | password123 |
| *Customer* | customer@tinkoo.test | password123 |

---

## Alur Kerja Git (Kolaborasi Tim)

Jangan melakukan push langsung ke branch main. Gunakan alur berikut setiap kali mengerjakan fitur baru:

1. *Ambil pembaruan terbaru dari main:*
   bash
   git checkout main
   git pull origin main
   

2. *Buat branch baru sesuai modul/fitur:*
   bash
   git checkout -b fitur-nama-modul
   

3. *Commit perubahan menggunakan format Conventional Commits:*
   bash
   git add .
   git commit -m "feat: deskripsi singkat perubahan"
   git push -u origin HEAD
   

4. Buka repository di GitHub dan buat *Pull Request* ke branch main.
