<?php
// Karyawan mengonfirmasi pembayaran tunai atau debit yang diterima langsung di kasir
require_once '../config/db.php';
require_once '../config/pembayaran.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id_pesanan = $_POST['id_pesanan'] ?? '';
$nama_metode = $_POST['metode'] ?? '';
if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}
if (!in_array($nama_metode, ['Cash', 'Debit'], true)) {
    die("Metode tidak valid.");
}

$stmt = $conn->prepare("
    SELECT pb.kode_pembayaran,
           (SELECT id_metode FROM metode_pembayaran WHERE nama_metode = ?) AS id_cash
    FROM pembayaran pb
    WHERE pb.id_pesanan = ?
");
$stmt->bind_param("si", $nama_metode, $id_pesanan);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row || $row['id_cash'] === null) {
    die("Data pembayaran atau metode pembayaran tidak ditemukan.");
}

$ok = tandai_lunas($conn, $row['kode_pembayaran'], (int)$row['id_cash']);

header("Location: detail.php?id=" . (int)$id_pesanan . "&pesan=" . ($ok ? 'tunai_berhasil' : 'tunai_gagal'));
exit;
