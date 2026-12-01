
<?php
require_once __DIR__ . '/config/db.php';

// Menghitung jumlah produk
$query_produk = $conn->query(
    "SELECT COUNT(*) AS total FROM produk"
);
$total_produk = $query_produk->fetch_assoc()['total'];

// Menghitung jumlah pesanan
$query_pesanan = $conn->query(
    "SELECT COUNT(*) AS total FROM pesanan"
);
$total_pesanan = $query_pesanan->fetch_assoc()['total'];

// Menghitung jumlah pelanggan
$query_pelanggan = $conn->query(
    "SELECT COUNT(*) AS total FROM pelanggan"
);
$total_pelanggan = $query_pelanggan->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genius Stall | Dashboard</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>🍵 Genius Stall</h2>
            <p>Management System</p>
        </div>

        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="produk/index.php">Manajemen Produk</a>
            <a href="pesanan/index.php">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di Genius Stall Management System.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>


        <!-- SUMMARY CARDS -->
        <section class="summary">

            <div class="card">
                <div class="card-icon">🍵</div>
                <p>Total Produk</p>
                <h2><?= $total_produk ?></h2>
                <span>Produk terdaftar</span>
            </div>

            <div class="card">
                <div class="card-icon">🛍️</div>
                <p>Total Pesanan</p>
                <h2><?= $total_pesanan ?></h2>
                <span>Pesanan tercatat</span>
            </div>

            <div class="card">
                <div class="card-icon">👥</div>
                <p>Total Pelanggan</p>
                <h2><?= $total_pelanggan ?></h2>
                <span>Pelanggan terdaftar</span>
            </div>

        </section>


        <!-- QUICK MENU -->
        <section class="quick-menu">

            <h2>Menu Pengelolaan</h2>
            <p>Pilih menu untuk mengelola data Genius Stall.</p>

            <div class="menu-container">

                <a href="produk/index.php" class="menu-card">
                    <h3>🍵 Manajemen Produk</h3>
                    <p>Kelola daftar produk, harga, dan ketersediaan.</p>
                    <span>Buka Menu →</span>
                </a>

                <a href="pesanan/index.php" class="menu-card">
                    <h3>🛍️ Manajemen Pesanan</h3>
                    <p>Lihat dan kelola transaksi pesanan pelanggan.</p>
                    <span>Buka Menu →</span>
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
