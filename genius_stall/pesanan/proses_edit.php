<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id_pesanan     = $_POST['id_pesanan'] ?? '';
$id_pelanggan   = $_POST['id_pelanggan'] ?? '';
$id_pengguna    = $_POST['id_pengguna'] ?? '';
$status_pesanan = $_POST['status_pesanan'] ?? '';
$id_produk      = $_POST['id_produk'] ?? [];
$jumlah         = $_POST['jumlah'] ?? [];
$jenis_susu     = $_POST['jenis_susu'] ?? [];

if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}
if (!in_array($status_pesanan, ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'], true)) {
    die("Status pesanan tidak valid.");
}

$conn->begin_transaction();

try {
    // 1. Ambil status pembayaran (dikunci agar tidak bentrok dengan proses bayar)
    $cek = $conn->prepare("SELECT status_bayar AS status_pembayaran FROM pembayaran WHERE id_pesanan = ? FOR UPDATE");
    $cek->bind_param("i", $id_pesanan);
    $cek->execute();
    $bayar = $cek->get_result()->fetch_assoc();

    if (!$bayar) {
        throw new Exception("Data pembayaran tidak ditemukan.");
    }
    $lunas = $bayar['status_pembayaran'] === 'Lunas';

    if ($lunas) {
        // Pesanan sudah dibayar: isi pesanan dikunci, hanya status yang boleh berubah
        if ($status_pesanan === 'Dibatalkan') {
            throw new Exception("Pesanan yang sudah lunas tidak dapat dibatalkan.");
        }
        $up = $conn->prepare("UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?");
        $up->bind_param("si", $status_pesanan, $id_pesanan);
        $up->execute();

    } else {
        if (!ctype_digit((string)$id_pelanggan) || !ctype_digit((string)$id_pengguna)) {
            throw new Exception("Data pesanan tidak valid.");
        }

        if (
            !is_array($id_produk) || !is_array($jumlah) || !is_array($jenis_susu) ||
            count($id_produk) === 0 ||
            count($id_produk) !== count($jumlah) ||
            count($id_produk) !== count($jenis_susu)
        ) {
            throw new Exception("Daftar produk tidak valid.");
        }

        // 2. Hitung subtotal dari harga di database
        $total_harga = 0;
        $daftarDetail = [];
        $produkTerpilih = [];
        $stmtProduk = $conn->prepare("SELECT harga FROM produk WHERE id_produk = ?");

        foreach ($id_produk as $i => $id) {
            $id   = (string)$id;
            $qty  = (string)$jumlah[$i];
            $susu = $jenis_susu[$i];

            if (!ctype_digit($id) || !ctype_digit($qty) || (int)$qty < 1) {
                throw new Exception("ID produk atau jumlah tidak valid.");
            }
            if (!in_array($susu, ['', 'Oat Milk', 'Full Cream'], true)) {
                throw new Exception("Jenis susu tidak valid.");
            }
            if (in_array($id, $produkTerpilih, true)) {
                throw new Exception("Produk yang sama tidak boleh dimasukkan dua kali.");
            }
            $produkTerpilih[] = $id;

            $stmtProduk->bind_param("i", $id);
            $stmtProduk->execute();
            $produk = $stmtProduk->get_result()->fetch_assoc();
            if (!$produk) {
                throw new Exception("Produk tidak ditemukan.");
            }

            $harga    = (float)$produk['harga'];
            $subtotal = $harga * (int)$qty;
            $total_harga += $subtotal;

            $daftarDetail[] = [
                'id_produk'    => (int)$id,
                'jumlah'       => (int)$qty,
                'jenis_susu'   => $susu === '' ? null : $susu,
                'harga_satuan' => $harga,
                'subtotal'     => $subtotal,
            ];
        }

        // 3. Ubah data utama pesanan
        $updatePesanan = $conn->prepare("
            UPDATE pesanan
            SET id_pelanggan = ?, id_pengguna = ?, total_harga = ?, status_pesanan = ?
            WHERE id_pesanan = ?
        ");
        $updatePesanan->bind_param("iidsi", $id_pelanggan, $id_pengguna, $total_harga, $status_pesanan, $id_pesanan);
        $updatePesanan->execute();

        // 4. Ganti detail produk
        $hapusDetail = $conn->prepare("DELETE FROM detail_pesanan WHERE id_pesanan = ?");
        $hapusDetail->bind_param("i", $id_pesanan);
        $hapusDetail->execute();

        $insertDetail = $conn->prepare("
            INSERT INTO detail_pesanan (id_pesanan, id_produk, jenis_susu, jumlah, harga_satuan, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        foreach ($daftarDetail as $d) {
            $insertDetail->bind_param(
                "iisidd",
                $id_pesanan, $d['id_produk'], $d['jenis_susu'],
                $d['jumlah'], $d['harga_satuan'], $d['subtotal']
            );
            $insertDetail->execute();
        }

        // 5. Sinkronkan nominal tagihan, dan status tagihan mengikuti status pesanan
        if ($status_pesanan === 'Dibatalkan') {
            $sp = $conn->prepare("
                UPDATE pembayaran SET jumlah_bayar = ?, status_bayar = 'Gagal'
                WHERE id_pesanan = ?
            ");
        } else {
            // Pesanan dibuka kembali: tagihan yang tadinya Gagal bisa dibayar lagi
            $sp = $conn->prepare("
                UPDATE pembayaran
                SET jumlah_bayar = ?,
                    status_bayar = 'Belum Bayar',
                    tanggal_bayar = NULL
                WHERE id_pesanan = ?
            ");
        }
        $sp->bind_param("di", $total_harga, $id_pesanan);
        $sp->execute();
    }

    $conn->commit();
    header("Location: index.php?success=2");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    die("Gagal mengubah pesanan: " . $e->getMessage());
}
