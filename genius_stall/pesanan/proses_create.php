<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id_pelanggan = $_POST['id_pelanggan'] ?? '';
$id_karyawan  = $_POST['id_karyawan'] ?? '';
$id_metode    = $_POST['id_metode'] ?? '';
$daftar_produk = $_POST['id_produk'] ?? [];
$daftar_jumlah = $_POST['jumlah'] ?? [];
$daftar_susu   = $_POST['jenis_susu'] ?? [];

if (!ctype_digit((string)$id_pelanggan) || !ctype_digit((string)$id_karyawan) || !ctype_digit((string)$id_metode)) {
    die("Pelanggan, karyawan, dan metode pembayaran wajib diisi.");
}
if (!is_array($daftar_produk) || !is_array($daftar_jumlah) || !is_array($daftar_susu)) {
    die("Data item tidak valid.");
}

// Kumpulkan item yang diisi (baris kosong dilewati)
$items = [];
foreach ($daftar_produk as $i => $id_produk) {
    if ($id_produk === '') continue;
    $jumlah = $daftar_jumlah[$i] ?? '';
    $susu   = $daftar_susu[$i] ?? '';

    if (!ctype_digit((string)$id_produk) || !ctype_digit((string)$jumlah) || (int)$jumlah < 1) {
        die("ID produk dan jumlah harus angka, jumlah minimal 1.");
    }
    if ($susu === '') {
        $susu = null;
    } elseif (!in_array($susu, ['Oat Milk', 'Full Cream'])) {
        die("Jenis susu tidak valid.");
    }
    if (isset($items[$id_produk])) {
        die("Produk yang sama tidak boleh dipilih dua kali. Gabungkan jumlahnya.");
    }
    $items[$id_produk] = ['jumlah' => (int)$jumlah, 'susu' => $susu];
}
if (count($items) === 0) {
    die("Pesanan harus berisi minimal satu produk.");
}

$conn->begin_transaction();
try {
    // 1. Buat pesanan (total diisi nanti setelah item dihitung)
    $stmt = $conn->prepare(
        "INSERT INTO Pesanan (id_pelanggan, id_karyawan, status_pesanan) VALUES (?, ?, 'Baru')"
    );
    $stmt->bind_param("ii", $id_pelanggan, $id_karyawan);
    $stmt->execute();
    $id_pesanan = $conn->insert_id;

    // 2. Masukkan tiap item ke Detail_Pesanan
    $cekProduk = $conn->prepare("SELECT harga, status_ketersediaan FROM Produk WHERE id_produk = ?");
    $insDetail = $conn->prepare(
        "INSERT INTO Detail_Pesanan (id_pesanan, id_produk, jenis_susu, jumlah, harga_satuan, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $total = 0;
    foreach ($items as $id_produk => $item) {
        $id_produk = (int)$id_produk;
        $cekProduk->bind_param("i", $id_produk);
        $cekProduk->execute();
        $p = $cekProduk->get_result()->fetch_assoc();

        if (!$p) {
            throw new Exception("Produk dengan ID $id_produk tidak ditemukan.");
        }
        if ($p['status_ketersediaan'] !== 'Tersedia') {
            throw new Exception("Produk dengan ID $id_produk sedang Habis.");
        }

        $jumlah       = $item['jumlah'];
        $susu         = $item['susu'];
        $harga_satuan = (float)$p['harga'];      // harga diambil dari database, bukan dari form
        $subtotal     = $harga_satuan * $jumlah;
        $total       += $subtotal;

        $insDetail->bind_param("iisidd", $id_pesanan, $id_produk, $susu, $jumlah, $harga_satuan, $subtotal);
        $insDetail->execute();
    }

    // 3. Isi total harga pesanan
    $upd = $conn->prepare("UPDATE Pesanan SET total_harga = ? WHERE id_pesanan = ?");
    $upd->bind_param("di", $total, $id_pesanan);
    $upd->execute();

    // 4. Buat data pembayaran (status awal: Belum Bayar)
    $bayar = $conn->prepare(
        "INSERT INTO Pembayaran (id_pesanan, id_metode, jumlah_pembayaran, status_pembayaran)
         VALUES (?, ?, ?, 'Belum Bayar')"
    );
    $bayar->bind_param("iid", $id_pesanan, $id_metode, $total);
    $bayar->execute();

    $conn->commit();
    header("Location: index.php?success=1");
    exit;
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    if ($e->getCode() == 1452) {
        die("Pelanggan, karyawan, atau metode pembayaran tidak ditemukan.");
    }
    die("Gagal menyimpan: " . $e->getMessage());
} catch (Exception $e) {
    $conn->rollback();
    die($e->getMessage());
}