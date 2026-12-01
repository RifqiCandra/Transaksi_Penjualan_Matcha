
<?php
require_once '../config/db.php';
$pesan = $_GET['pesan'] ?? '';

$query = $conn->query("
    SELECT
        p.id_pesanan,
        p.tanggal_pesanan,
        p.total_harga,
        p.status_pesanan,

        pg.nama_pengguna AS nama_pelanggan,
        pgk.nama_pengguna AS nama_karyawan,

        COALESCE(pb.status_pembayaran, 'Belum Bayar') AS status_pembayaran,
        COALESCE(mp.nama_metode, '-') AS metode_pembayaran,
        GROUP_CONCAT(
            CONCAT(
                pr.nama_produk,
                ' (',
                CASE
                    WHEN dp.jenis_susu IS NULL OR dp.jenis_susu = ''
                    THEN 'Tanpa Tambahan'
                    ELSE dp.jenis_susu
                END,
                ')'
            )
            SEPARATOR ', '
        ) AS daftar_produk

    FROM pesanan p

    JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pengguna

    JOIN pengguna pg
        ON pl.id_pengguna = pg.id_pengguna

    JOIN karyawan k
        ON p.id_karyawan = k.id_pengguna

    JOIN pengguna pgk
        ON k.id_pengguna = pgk.id_pengguna

    LEFT JOIN pembayaran pb
    ON p.id_pesanan = pb.id_pesanan

    LEFT JOIN metode_pembayaran mp
    ON pb.id_metode = mp.id_metode

    LEFT JOIN detail_pesanan dp
        ON p.id_pesanan = dp.id_pesanan

    LEFT JOIN produk pr
        ON dp.id_produk = pr.id_produk

    GROUP BY
    p.id_pesanan,
    p.tanggal_pesanan,
    p.total_harga,
    p.status_pesanan,
    pg.nama_pengguna,
    pgk.nama_pengguna,
    pb.status_pembayaran,
    mp.nama_metode

    ORDER BY p.id_pesanan ASC
");

$pesanan = $query->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | Genius Stall</title>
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
            <a href="../produk/index.php">Manajemen Produk</a>
            <a href="index.php" class="active">Manajemen Pesanan</a>
        </nav>

        <div class="sidebar-footer">
            <p>Genius Stall © 2026</p>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Manajemen Pesanan</h1>
                <p>Kelola daftar pesanan Genius Stall.</p>
            </div>

            <div class="admin-label">
                Administrator
            </div>
        </header>

        <!-- ORDER TABLE -->
        <section class="product-section">

            <div class="section-heading">
                 <div>
            <h2>Daftar Pesanan</h2>
           <p>Kelola seluruh transaksi pesanan.</p>
             </div>

          <a href="create.php" class="btn-primary">
           + Tambah Pesanan
            </a>
            </div>

           <?php
$pesan = $_GET['pesan'] ?? '';
$success = $_GET['success'] ?? '';
?>

<?php if ($success === '1'): ?>
    <div class="alert alert-success">
        Pesanan berhasil ditambahkan!
    </div>

<?php elseif ($success === '2'): ?>
    <div class="alert alert-success">
        Pesanan berhasil diperbarui!
    </div>

<?php elseif ($pesan === 'hapus_berhasil'): ?>
    <div class="alert alert-success">
        Pesanan berhasil dihapus!
    </div>
<?php endif; ?>

            <div class="table-container">

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Produk</th>
                            <th>Karyawan</th>
                            <th>Tanggal Pesanan</th>
                            <th>Total Harga</th>
                            <th>Metode Pembayaran</th>
                            <th>Status Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pesanan as $item): ?>
                            <tr>
                               

                                <td>
                                    <?= htmlspecialchars($item['id_pesanan']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($item['nama_pelanggan']) ?>
                                    </strong>
                                </td>

                                <td>
                                     <?= htmlspecialchars($item['daftar_produk'] ?? '-') ?>
                                    </td>
                                     <td><?= htmlspecialchars($item['nama_karyawan']) ?></td>
                                <td>
                                    <?= htmlspecialchars($item['tanggal_pesanan']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($item['total_harga'], 0, ',', '.') ?>
                                    
                                </td>
                                   <td><?= htmlspecialchars($item['metode_pembayaran']) ?></td>
                                    <td><?= htmlspecialchars($item['status_pembayaran']) ?></td>
                                <td>
                                    <?= htmlspecialchars($item['status_pesanan']) ?>
                                </td>
                                <td>
                                    <a href="detail.php?id=<?= $item['id_pesanan'] ?>"
                                      class="btn-primary">
                                       Detail
                                     </a>
                                     <a href="edit.php?id=<?= $item['id_pesanan'] ?>"
                                        class="btn-primary">
                                         Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $item['id_pesanan'] ?>"
                                         class="btn-primary"
                                         onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                          Hapus
                                        </a>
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
