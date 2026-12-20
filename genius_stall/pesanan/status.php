<?php
// Endpoint JSON untuk polling status pembayaran dari halaman detail
require_once '../config/db.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID tidak valid']);
    exit;
}

$stmt = $conn->prepare("SELECT status_bayar AS status_pembayaran FROM pembayaran WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

echo json_encode(['status_pembayaran' => $row['status_pembayaran'] ?? null]);
