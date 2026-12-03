
# Sistem Inventaris Barang

Sistem Informasi Inventaris Barang berbasis web menggunakan PHP dan MySQL untuk membantu pengelolaan data barang, kategori, stok, pembelian, dan laporan inventaris.

## Fitur

### 🔐 Sistem Autentikasi
- Login menggunakan username dan password
- Pengelolaan sesi pengguna
- Hak akses pengguna sesuai role

### 👨‍💼 Dashboard
- Menampilkan ringkasan informasi inventaris
- Statistik data barang
- Informasi stok barang
- Ringkasan aktivitas inventaris

### 📦 Manajemen Barang
- Menampilkan data barang
- Menambahkan barang baru
- Mengubah data barang
- Menghapus data barang
- Mengelola informasi stok dan harga

### 🗂️ Manajemen Kategori
- Menampilkan kategori barang
- Menambahkan kategori
- Mengubah kategori
- Menghapus kategori

### 🏢 Manajemen Vendor
- Mengelola data vendor
- Menambahkan vendor
- Mengubah data vendor
- Menghapus data vendor

### 📥 Manajemen Pembelian
- Mengelola data pembelian barang
- Mencatat barang masuk
- Melihat riwayat pembelian
- Menampilkan laporan pembelian

### 📊 Laporan
- Laporan penjualan
- Laporan pembelian
- Informasi data inventaris

## Instalasi

### 1. Persyaratan Sistem
- PHP 7.4 atau lebih baru
- MySQL
- Laragon atau web server Apache
- Browser
- Visual Studio Code (opsional)

### 2. Persiapan Proyek
1. Salin folder proyek ke `C:\laragon\www`.
2. Pastikan folder proyek bernama `inventaris_barang`.
3. Jalankan Laragon.
4. Aktifkan Apache dan MySQL.

### 3. Setup Database
1. Buka phpMyAdmin.
2. Buat database dengan nama `inventaris_barang`.
3. Import file SQL dari folder `database`.
4. Pastikan tabel berhasil dibuat.

### 4. Konfigurasi Database
Buka file `config/database.php` atau file konfigurasi database yang digunakan proyek.

Sesuaikan koneksi database dengan pengaturan Laragon:
- Host: localhost
- Username: root
- Password: kosong (default Laragon)

Pastikan nama database sesuai dengan database yang digunakan.

### 5. Akses Sistem
Buka browser dan akses:

`http://localhost/inventaris_barang/`

## Struktur File

```text
inventaris_barang/
├── assets/
│   └── css/
│       ├── dynamic.php
│       └── style.css
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   ├── inventaris_barang.sql
│   └── schema.sql
├── models/
│   ├── Barang.php
│   ├── Customer.php
│   ├── KategoriBarang.php
│   ├── Pembelian.php
│   ├── Pengaturan.php
│   ├── Penjualan.php
│   ├── User.php
│   └── Vendor.php
├── barang.php
├── customer.php
├── dashboard.php
├── index.php
├── install.php
├── kategori.php
├── laporan_pembelian.php
├── laporan_penjualan.php
├── login.php
├── logout.php
├── pembelian.php
├── pengaturan.php
└── penjualan.php
```

## Fitur Teknis

### 🔒 Keamanan
- Autentikasi pengguna
- Pengelolaan session
- Validasi input
- Pembatasan akses halaman

### 💾 Database
- Menggunakan MySQL
- Koneksi database melalui PHP
- Penyimpanan data inventaris
- Pengelolaan data barang dan transaksi

### 🎨 Interface
- Tampilan berbasis web
- Menggunakan HTML dan CSS
- JavaScript untuk interaksi halaman
- Tampilan yang mudah digunakan

## Cara Penggunaan

### 1. Login
- Buka halaman aplikasi.
- Masukkan username dan password.
- Masuk ke dashboard.

### 2. Mengelola Barang
- Buka menu Data Barang.
- Tambahkan data barang.
- Lengkapi informasi barang.
- Simpan data.

### 3. Mengelola Kategori
- Buka menu Kategori.
- Tambahkan atau ubah kategori barang.
- Simpan perubahan.

### 4. Mengelola Pembelian
- Buka menu Pembelian.
- Masukkan data pembelian.
- Simpan transaksi.

### 5. Melihat Laporan
- Buka menu laporan.
- Pilih laporan yang ingin dilihat.
- Periksa informasi transaksi.

## Troubleshooting

### Database Connection Error
- Pastikan MySQL aktif.
- Periksa konfigurasi database.
- Pastikan nama database sudah benar.

### Halaman Tidak Bisa Dibuka
- Pastikan Apache aktif.
- Periksa lokasi folder proyek.
- Pastikan alamat localhost sudah benar.

### CSS Tidak Muncul
- Periksa lokasi file CSS.
- Pastikan pemanggilan file CSS benar.
- Periksa kembali browser.

## Pengembangan

Pengembangan aplikasi dilakukan secara bertahap dengan menyesuaikan kebutuhan sistem inventaris barang.

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan pengembangan aplikasi web.

## Repository

GitHub:
https://github.com/biaaa-12/inventaris_barang
