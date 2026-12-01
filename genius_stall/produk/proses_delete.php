<?php
include '../config/db.php';

$id_produk = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_produk)) {
    die("ID produk tidak valid.");
}

try {
    $stmt = $conn->prepare("DELETE FROM Produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        die("Produk dengan ID $id_produk tidak ditemukan.");
    }
    header("Location: index.php?success=deleted");
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1451) {
        die("Produk tidak bisa dihapus karena sudah pernah dipesan.");
    }
    die("Gagal menghapus: " . $e->getMessage());
}