<?php
include '../config/db.php';

$id_pesanan = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}

$conn->begin_transaction();
try {
    // 1. Hapus pembayaran dulu (Bukti_Pembayaran ikut terhapus otomatis)
    $d1 = $conn->prepare("DELETE FROM Pembayaran WHERE id_pesanan = ?");
    $d1->bind_param("i", $id_pesanan);
    $d1->execute();

    // 2. Hapus pesanan (Detail_Pesanan ikut terhapus otomatis)
    $d2 = $conn->prepare("DELETE FROM Pesanan WHERE id_pesanan = ?");
    $d2->bind_param("i", $id_pesanan);
    $d2->execute();

    if ($d2->affected_rows === 0) {
        throw new Exception("Pesanan dengan ID $id_pesanan tidak ditemukan.");
    }

    $conn->commit();
    echo "Pesanan $id_pesanan berhasil dihapus beserta detail dan pembayarannya!";

} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    die("Gagal menghapus: " . $e->getMessage());
} catch (Exception $e) {
    $conn->rollback();
    die($e->getMessage());
}