<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id_produk   = $_POST['id_produk'] ?? '';
$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga       = $_POST['harga'] ?? '';
$status      = $_POST['status_ketersediaan'] ?? '';

// Validasi sederhana
if (!ctype_digit((string)$id_produk)) {
    die("ID produk tidak valid.");
}
if ($nama_produk === '' || $harga === '' || !is_numeric($harga) || $harga <= 0) {
    die("Nama produk dan harga wajib diisi. Harga harus lebih dari 0.");
}
if (!in_array($status, ['Tersedia', 'Habis'])) {
    die("Status tidak valid.");
}

try {
    // Pastikan produknya ada
    $cek = $conn->prepare("SELECT 1 FROM produk WHERE id_produk = ?");
    $cek->bind_param("i", $id_produk);
    $cek->execute();
    if ($cek->get_result()->num_rows === 0) {
        die("Produk dengan ID $id_produk tidak ditemukan.");
    }

    $stmt = $conn->prepare(
        "UPDATE produk SET nama_produk = ?, harga = ?, status_ketersediaan = ? WHERE id_produk = ?"
    );
    $stmt->bind_param("sdsi", $nama_produk, $harga, $status, $id_produk);
   $stmt->execute();
header("Location: index.php?success=updated");
exit;

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        die("Nama produk sudah dipakai produk lain.");
    }
    die("Gagal mengubah: " . $e->getMessage());
}