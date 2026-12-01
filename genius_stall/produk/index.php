
<?php
require_once '../config/db.php';

$query = $conn->query(
    "SELECT * FROM produk ORDER BY id_produk ASC"
);

$produk = $query->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk | Genius Stall</title>

    <link rel="stylesheet" href="../assets/style.css">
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
            <a href="../index.php">Dashboard</a>
            <a href="index.php" class="active">Manajemen Produk</a>
            <a href="../pesanan/index.php">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Manajemen Produk</h1>

<?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
    <div class="alert-success">
        Produk berhasil ditambahkan!
    </div>
<?php elseif (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
    <div class="alert-success">
        Produk berhasil diperbarui!
    </div>
<?php elseif (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
    <div class="alert-success">
        Produk berhasil dihapus!
    </div>
<?php endif; ?>

<p>Kelola daftar produk, harga, dan ketersediaan.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>


        <!-- PRODUCT TABLE -->
        <section class="product-section">

            <div class="section-heading">
                <div>
                    <h2>Daftar Produk</h2>
                    <p>Berikut seluruh produk yang terdaftar di Genius Stall.</p>
                </div>

                <a href="create.php" class="btn-primary">
                    + Tambah Produk
                </a>
            </div>

            <div class="table-container">

                <table class="product-table product-list">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Status Ketersediaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produk as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['id_produk']) ?></td>

                                <td>
                                    <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                </td>

                                <td>
                                    Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= $item['status_ketersediaan'] === 'Tersedia' ? 'available' : 'unavailable' ?>">
                                        <?= htmlspecialchars($item['status_ketersediaan']) ?>
                                    </span>
                                </td>

                               <td>
                                         <div class="action-buttons">
                                           <a href="edit.php?id=<?= $item['id_produk'] ?>" class="btn-primary">
                                                  Edit
                                              </a>

                                                       <a href="proses_delete.php?id=<?= $item['id_produk'] ?>"
                                                        class="btn-primary"
                                                         onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                        Hapus
                                                            </a>
                                                    </div>
                                                        </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
