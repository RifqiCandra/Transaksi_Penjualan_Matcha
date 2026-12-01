<?php
include 'config/db.php';
$r = $conn->query("SELECT COUNT(*) AS jml FROM Pesanan");
echo "Koneksi berhasil! Jumlah pesanan: " . $r->fetch_assoc()['jml'];