<?php
require_once '../config/db.php';

// Memastikan ID pesanan tersedia
$id_pesanan = $_GET['id'] ?? '';

if (!ctype_digit((string) $id_pesanan) || $id_pesanan === '0') {
    die("ID pesanan tidak valid.");
}

try {
    // Memulai transaction
    $conn->begin_transaction();

    // Memastikan pesanan tersedia
    $cek = $conn->prepare("
        SELECT id_pesanan
        FROM pesanan
        WHERE id_pesanan = ?
    ");

    $cek->bind_param("i", $id_pesanan);
    $cek->execute();

    if ($cek->get_result()->num_rows === 0) {
        throw new Exception("Pesanan tidak ditemukan.");
    }

    // Menghapus detail pesanan
    $hapusDetail = $conn->prepare("
        DELETE FROM detail_pesanan
        WHERE id_pesanan = ?
    ");

    $hapusDetail->bind_param("i", $id_pesanan);
    $hapusDetail->execute();

    // Menghapus pembayaran
    $hapusPembayaran = $conn->prepare("
        DELETE FROM pembayaran
        WHERE id_pesanan = ?
    ");

    $hapusPembayaran->bind_param("i", $id_pesanan);
    $hapusPembayaran->execute();

    // Menghapus pesanan
    $hapusPesanan = $conn->prepare("
        DELETE FROM pesanan
        WHERE id_pesanan = ?
    ");

    $hapusPesanan->bind_param("i", $id_pesanan);
    $hapusPesanan->execute();

    // Menyimpan perubahan
    $conn->commit();

    header("Location: index.php?pesan=hapus_berhasil");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    die("Gagal menghapus pesanan: " . $e->getMessage());
}