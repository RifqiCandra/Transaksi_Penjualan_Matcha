# Transaksi Penjualan Matcha (Genius Stall)

Sistem informasi pengelolaan produk dan pesanan untuk Genius Stall, kedai minuman matcha. Dibangun dengan PHP (mysqli) dan MySQL/MariaDB sebagai tugas mata kuliah Basis Data (Kelompok 2, Paralel 5).

## Proses Bisnis Utama

**Pengelolaan Pesanan Pelanggan.** Admin/kasir mencatat pesanan pelanggan, sistem menghitung total harga dan membuat data pembayarannya, lalu admin memperbarui status pesanan dan status pembayaran sampai pesanan selesai.

Alur: Kelola produk → input pesanan → sistem hitung total dan buat pembayaran "Belum Bayar" → update status pesanan (Baru → Diproses → Selesai/Dibatalkan) dan status pembayaran (Menunggu Verifikasi/Lunas/Gagal) → selesai.

## Fitur CRUD

| Operasi | Modul Produk | Modul Pesanan |
|---|---|---|
| Create | Tambah produk (nama, harga, status ketersediaan) | Buat pesanan dengan satu atau lebih item; total dihitung otomatis dan pembayaran dibuat |
| Read | Daftar produk; dashboard menampilkan jumlah produk, pesanan, dan pelanggan | Daftar pesanan dan halaman detail pesanan |
| Update | Ubah nama, harga, dan status produk | Ubah pelanggan, karyawan, item, status pesanan, metode dan status pembayaran |
| Delete | Hapus produk (ditolak jika sudah pernah dipesan) | Hapus pesanan beserta detail dan pembayarannya |

## Struktur Repository

```
genius_stall/        kode aplikasi (Index.php, config, produk, pesanan, assets, database)
genius_stall.sql     export database
DOKUMENTASI_SINGKAT.pdf
Tampilan Utama + Fungsi CRUD/   screenshot aplikasi
```

## Cara Menjalankan

**Prasyarat:** XAMPP (Apache dan MySQL/MariaDB), PHP 8.x, dan browser.

### 1. Setup Database

1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih tab **Import**, lalu pilih file `genius_stall.sql`.
3. Klik **Go**. Database `genius_stall` beserta tabel dan data contoh akan dibuat otomatis.

### 2. Konfigurasi

1. Salin folder `genius_stall` ke `C:\xampp\htdocs\` sehingga strukturnya menjadi `C:\xampp\htdocs\genius_stall\`.
2. Sesuaikan koneksi database di `config/db.php` (bawaan XAMPP):

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "genius_stall";
```

### 3. Jalankan

Buka `http://localhost/genius_stall/Index.php` di browser.

- Manajemen Produk: `http://localhost/genius_stall/produk/index.php`
- Manajemen Pesanan: `http://localhost/genius_stall/pesanan/index.php`
