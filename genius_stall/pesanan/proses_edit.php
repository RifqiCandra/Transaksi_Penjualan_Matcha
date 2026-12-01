
<?php
require_once '../config/db.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
exit;
}

// Mengambil data dari form
$id_pesanan  = $_POST['id_pesanan'] ?? '';
$id_pelanggan = $_POST['id_pelanggan'] ?? '';
$id_karyawan = $_POST['id_karyawan'] ?? '';
$id_metode   = $_POST['id_metode'] ?? '';
$status_pesanan = $_POST['status_pesanan'] ?? '';
$status_pembayaran = $_POST['status_pembayaran'] ?? '';
$id_produk   = $_POST['id_produk'] ?? [];
$jumlah      = $_POST['jumlah'] ?? [];
$jenis_susu  = $_POST['jenis_susu'] ?? [];

// Validasi data utama
if (
    !ctype_digit((string)$id_pesanan) ||
    !ctype_digit((string)$id_pelanggan) ||
    !ctype_digit((string)$id_karyawan) ||
    !ctype_digit((string)$id_metode)
) {
    die("Data pesanan tidak valid.");
    
}
if (!in_array($status_pesanan, [
    'Baru', 'Diproses', 'Selesai', 'Dibatalkan'
], true)) {
    die("Status pesanan tidak valid.");
}

if (!in_array($status_pembayaran, [
    'Belum Bayar', 'Menunggu Verifikasi', 'Lunas', 'Gagal'
], true)) {
    die("Status pembayaran tidak valid.");
}

// Validasi daftar produk
if (
    !is_array($id_produk) ||
    !is_array($jumlah) ||
    !is_array($jenis_susu) ||
    count($id_produk) === 0 ||
    count($id_produk) !== count($jumlah) ||
    count($id_produk) !== count($jenis_susu)
) {
    die("Daftar produk tidak valid.");
}

$conn->begin_transaction();

try {

    // 1. Memastikan pesanan tersedia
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

    // 2. Mengambil harga produk dan menghitung subtotal
    $total_harga = 0;
    $daftarDetail = [];
    $produkTerpilih = [];

    foreach ($id_produk as $i => $id) {

        $id = (string)$id;
        $qty = (string)$jumlah[$i];
        $susu = $jenis_susu[$i];

        if (!ctype_digit($id) || !ctype_digit($qty) || (int)$qty < 1) {
            throw new Exception("ID produk atau jumlah tidak valid.");
        }

        if (!in_array($susu, ['', 'Oat Milk', 'Full Cream'], true)) {
            throw new Exception("Jenis susu tidak valid.");
        }

        // Tabel detail_pesanan memiliki primary key gabungan
        // id_pesanan + id_produk, jadi produk tidak boleh duplikat.
        if (in_array($id, $produkTerpilih, true)) {
            throw new Exception("Produk yang sama tidak boleh dimasukkan dua kali.");
        }

        $produkTerpilih[] = $id;

        // Mengambil harga produk dari database
        $stmtProduk = $conn->prepare("
            SELECT harga
            FROM produk
            WHERE id_produk = ?
        ");

        $stmtProduk->bind_param("i", $id);
        $stmtProduk->execute();

        $produk = $stmtProduk->get_result()->fetch_assoc();

        if (!$produk) {
            throw new Exception("Produk tidak ditemukan.");
        }

        $harga = (float)$produk['harga'];
        $subtotal = $harga * (int)$qty;

        $total_harga += $subtotal;

        $daftarDetail[] = [
            'id_produk' => (int)$id,
            'jumlah' => (int)$qty,
            'jenis_susu' => $susu === '' ? null : $susu,
            'harga_satuan' => $harga,
            'subtotal' => $subtotal
        ];
    }

    // 3. Mengubah data utama pesanan
    $updatePesanan = $conn->prepare("
        UPDATE pesanan
SET id_pelanggan = ?,
    id_karyawan = ?,
    total_harga = ?,
    status_pesanan = ?
        WHERE id_pesanan = ?
    ");

    $updatePesanan->bind_param(
    "iidsi",
    $id_pelanggan,
    $id_karyawan,
    $total_harga,
    $status_pesanan,
    $id_pesanan
);

    $updatePesanan->execute();

    // 4. Menghapus detail produk lama
    $hapusDetail = $conn->prepare("
        DELETE FROM detail_pesanan
        WHERE id_pesanan = ?
    ");

    $hapusDetail->bind_param("i", $id_pesanan);
    $hapusDetail->execute();

    // 5. Memasukkan detail produk yang baru
    $insertDetail = $conn->prepare("
        INSERT INTO detail_pesanan
        (
            id_pesanan,
            id_produk,
            jenis_susu,
            jumlah,
            harga_satuan,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($daftarDetail as $item) {

        $id_produk_baru = $item['id_produk'];
        $jumlah_baru = $item['jumlah'];
        $jenis_susu_baru = $item['jenis_susu'];
        $harga_baru = $item['harga_satuan'];
        $subtotal_baru = $item['subtotal'];

        $insertDetail->bind_param(
            "iisidd",
            $id_pesanan,
            $id_produk_baru,
            $jenis_susu_baru,
            $jumlah_baru,
            $harga_baru,
            $subtotal_baru
        );

        $insertDetail->execute();
    }

    // 6. Memperbarui metode dan jumlah pembayaran
    $updateBayar = $conn->prepare("
    UPDATE pembayaran
    SET id_metode = ?,
        jumlah_pembayaran = ?,
        status_pembayaran = ?,
        tanggal_pembayaran = IF(
            ? IN ('Menunggu Verifikasi', 'Lunas'),
            COALESCE(tanggal_pembayaran, NOW()),
            tanggal_pembayaran
        )
    WHERE id_pesanan = ?
");

$updateBayar->bind_param(
    "idssi",
    $id_metode,
    $total_harga,
    $status_pembayaran,
    $status_pembayaran,
    $id_pesanan
);

$updateBayar->execute();

    if ($updateBayar->affected_rows === 0) {
        // Cek apakah pembayaran memang tidak ada
        $cekBayar = $conn->prepare("
            SELECT id_pembayaran
            FROM pembayaran
            WHERE id_pesanan = ?
        ");

        $cekBayar->bind_param("i", $id_pesanan);
        $cekBayar->execute();

        if ($cekBayar->get_result()->num_rows === 0) {
            throw new Exception("Data pembayaran tidak ditemukan.");
        }
    }

    // 7. Menyimpan seluruh perubahan
    $conn->commit();

    header("Location: index.php?success=2");
    exit;

} catch (Throwable $e) {

    $conn->rollback();

    die("Gagal mengubah pesanan: " . $e->getMessage());
}

