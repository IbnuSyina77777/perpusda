# Perpustakaan Digital SMK Dharma Agung

Perpustakaan Digital SMK Dharma Agung adalah sistem informasi manajemen perpustakaan modern berbasis web yang dibangun menggunakan **Laravel 11**. Aplikasi ini dirancang khusus untuk memenuhi kebutuhan sirkulasi buku di lingkungan sekolah (SMP & SMK), dengan antarmuka pengguna yang sangat elegan, responsif, dan mudah digunakan (Glassmorphism UI).

Aplikasi ini memfasilitasi tiga jenis pengguna utama: **Admin**, **Guru**, dan **Siswa**, dengan masing-masing hak akses dan tampilan dashboard yang telah disesuaikan.

## ✨ Fitur Utama

### 1. Manajemen Anggota (Siswa & Guru)
* Mendukung pembedaan jurusan untuk **SMP** (Rombel A-J) dan **SMK** (TKJ, TBSM, Akuntansi).
* **Import & Export Excel**: Tambah ratusan anggota sekaligus menggunakan *Template Excel* yang sudah dilengkapi fitur cerdas *Data Validation (Dropdown)* dan *Auto-Generate Email & Password*.
* Pencarian dan filter anggota yang sangat cepat.

### 2. Katalog & Manajemen Buku
* Pengkategorian buku yang dinamis.
* Manajemen stok otomatis (Kalkulasi jumlah total vs jumlah tersedia).
* **Import & Export Excel**: Tambah data buku masal menggunakan Excel. Sistem dapat membuatkan **Kode Buku** secara otomatis jika dikosongkan pada template.
* Halaman Katalog interaktif bagi Siswa & Guru untuk melihat ketersediaan buku secara *real-time*.

### 3. Sirkulasi Peminjaman (Borrowing)
* Validasi cerdas: Siswa tidak bisa meminjam jika stok buku kosong atau buku sedang dipinjam oleh siswa yang sama.
* Batas maksimal peminjaman (contoh: 3 buku maksimal per orang).
* Admin dapat merubah status pengembalian dengan satu klik.

### 4. Laporan & Statistik
* Dashboard analitik yang menampilkan ringkasan data (Total Buku, Total Anggota, Peminjaman Aktif).
* **Export PDF**: Cetak laporan peminjaman berdasarkan filter tanggal, status, atau rentang waktu tertentu dengan format PDF (menggunakan DomPDF) yang rapi.

### 5. Pengaturan Aplikasi (Settings)
* **Kustomisasi Tema**: Admin dapat mengubah Warna Tema Utama (Primary Color) hanya dengan memilih warna pada *Color Picker*.
* **Ubah Logo**: Ganti logo aplikasi secara instan.
* **Background Login Dinamis**: Admin dapat mengunggah foto bebas (sekolah/perpustakaan) untuk dijadikan latar belakang halaman login. Sistem otomatis mengaplikasikan efek kaca (*Frosted Glass/Backdrop Blur*) agar terlihat estetik.

---

## 🚀 Teknologi yang Digunakan

* **Framework:** Laravel 11 (PHP 8.2+)
* **Database:** MySQL / MariaDB
* **Styling:** Vanilla CSS 3 (Custom Glassmorphism, CSS Variables)
* **Pustaka Utama:**
  * `dompdf/dompdf`: Untuk ekspor laporan PDF.
  * `phpoffice/phpspreadsheet`: Untuk Export & Import Excel tingkat lanjut (Dropdown Validation & Formulasi).
  * `rap2hpoutre/fast-excel`: (Opsional) Untuk parsing data Excel ekstra cepat.

---

## 🛠️ Cara Instalasi & Pemakaian Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal (di komputer Anda):

### Persyaratan Sistem
Pastikan komputer Anda sudah terinstal:
* PHP versi 8.2 atau yang lebih baru
* Composer
* MySQL atau aplikasi seperti XAMPP / Laragon

### Langkah Instalasi

1. **Clone Repositori**
   Buka terminal / command prompt, lalu ketik:
   ```bash
   git clone https://github.com/IbnuSyina77777/perpusda.git
   cd perpusda
   ```

2. **Install Dependensi Composer**
   ```bash
   composer install
   ```

3. **Pengaturan Konfigurasi (.env)**
   Salin file konfigurasi bawaan dan hasilkan kunci aplikasi (App Key):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Buka file `.env` di text editor Anda, lalu sesuaikan konfigurasi database Anda. Contoh jika menggunakan XAMPP (default):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=perpusda
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Penting: Pastikan Anda telah membuat database kosong bernama `perpusda` di phpMyAdmin sebelum lanjut ke langkah berikutnya.*

5. **Migrasi dan Seeding Database**
   Jalankan perintah ini untuk membuat struktur tabel dan mengisi data awal (akun default, contoh buku, dll):
   ```bash
   php artisan migrate --seed
   ```

6. **Buat Symlink Storage (Penting untuk Gambar)**
   Agar gambar sampul buku dan background login bisa tampil, jalankan:
   ```bash
   php artisan storage:link
   ```

7. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Buka browser Anda dan akses: `http://localhost:8000`

---

## 🔐 Akun Default (Login)

Setelah melakukan `migrate --seed` pada langkah ke-5, sistem telah membuatkan akun bawaan untuk Anda mencoba aplikasi:

### 1. Akun Admin
* **Email:** `admin@smkdharmaagung.sch.id`
* **Password:** `password`

### 2. Akun Guru (Contoh)
* **Email:** `guru1@dharmaagung.sch.id`
* **Password:** `password`

### 3. Akun Siswa (Contoh)
* **Email:** `siswa1@dharmaagung.sch.id`
* **Password:** `password`

---
*Dibuat khusus untuk SMK Dharma Agung © 2026*
