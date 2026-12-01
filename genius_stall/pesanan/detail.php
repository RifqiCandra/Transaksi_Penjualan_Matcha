
<?php
require_once '../config/db.php';

// Mengambil ID pesanan dari URL
$id_pesanan = $_GET['id'] ?? '';

if (!ctype_digit((string)$id_pesanan)) {
    die("ID pesanan tidak valid.");
}

// Mengambil informasi utama pesanan
$queryPesanan = $conn->prepare("
    SELECT
        p.id_pesanan,
        p.tanggal_pesanan,
        p.total_harga,
        p.status_pesanan,
        pg.nama_pengguna AS nama_pelanggan,
        COALESCE(mp.nama_metode, '-') AS metode_pembayaran,
        COALESCE(pb.status_pembayaran, 'Belum Bayar') AS status_pembayaran
    FROM pesanan p
    JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pengguna
    JOIN pengguna pg
        ON pl.id_pengguna = pg.id_pengguna
    LEFT JOIN pembayaran pb
        ON p.id_pesanan = pb.id_pesanan
    LEFT JOIN metode_pembayaran mp
        ON pb.id_metode = mp.id_metode
    WHERE p.id_pesanan = ?
");

$queryPesanan->bind_param("i", $id_pesanan);
$queryPesanan->execute();

$pesanan = $queryPesanan->get_result()->fetch_assoc();

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

// Mengambil detail produk pesanan
$queryDetail = $conn->prepare("
    SELECT
        pr.nama_produk,
        dp.jumlah,
        dp.jenis_susu,
        dp.harga_satuan,
        dp.subtotal
    FROM detail_pesanan dp
    JOIN produk pr
        ON dp.id_produk = pr.id_produk
    WHERE dp.id_pesanan = ?
");

$queryDetail->bind_param("i", $id_pesanan);
$queryDetail->execute();

$detail = $queryDetail->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Genius Stall</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <div class="brand">
            <h2>🍵 Genius Stall</h2>
            <p>Management System</p>
        </div>

        <nav>
            <a href="../index.php">Dashboard</a>
            <a href="../produk/index.php">Manajemen Produk</a>
            <a href="index.php" class="active">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Detail Pesanan #<?= htmlspecialchars($pesanan['id_pesanan']) ?></h1>
                <p>Informasi lengkap transaksi Genius Stall.</p>
            </div>

            <div class="admin-label">Administrator</div>
        </header>

        <section class="product-section">

            <h2>Informasi Pesanan</h2>

            <p>Nama Pelanggan:
                <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
            </p>

            <p>Tanggal Pesanan:
                <?= htmlspecialchars($pesanan['tanggal_pesanan']) ?>
            </p>
            <p>Metode Pembayaran:
            <?= htmlspecialchars($pesanan['metode_pembayaran']) ?>
            </p>
            <p>Status:
                <?= htmlspecialchars($pesanan['status_pesanan']) ?>
            </p>

            <hr class="order-divider">

            <h2>Daftar Produk</h2>

            <div class="table-container">
                <table class="product-table">

                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Jenis Susu</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($detail as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>

                            <td><?= htmlspecialchars($item['jumlah']) ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $item['jenis_susu'] ?: 'Tanpa Tambahan'
                                ) ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn-cancel">
                    Kembali
                </a>
            </div>

            <h2 style="text-align: right; margin-top: 25px;">
                Total: Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?>
            </h2>

        </section>

    </main>

</div>

</body>
</html>
