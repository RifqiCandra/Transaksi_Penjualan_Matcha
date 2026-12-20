<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga       = $_POST['harga'] ?? '';
$status      = $_POST['status_ketersediaan'] ?? 'Tersedia';

// Validasi sederhana
if ($nama_produk === '' || $harga === '' || !is_numeric($harga) || $harga <= 0) {
    die("Nama produk dan harga wajib diisi. Harga harus lebih dari 0.");
}
if (!in_array($status, ['Tersedia', 'Habis'])) {
    die("Status tidak valid.");
}

try {
    $stmt = $conn->prepare(
        "INSERT INTO produk (nama_produk, harga, status_ketersediaan) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sds", $nama_produk, $harga, $status);
    $stmt->execute();
    header("Location: index.php?success=created");
exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        die("Nama produk sudah ada.");
    }
    die("Gagal menyimpan: " . $e->getMessage());
}